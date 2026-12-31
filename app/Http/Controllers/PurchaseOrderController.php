<?php

namespace App\Http\Controllers;

use App\Models\PermintaanPembelian;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\PurchaseOrderDetail;
use App\Models\WebsiteSetting;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
            'status' => 'nullable|string',
            'search' => 'nullable|string|max:150',
        ]);

        $query = PurchaseOrder::query()
            ->when($request->date_from, fn($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->date_to, fn($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->when($request->search, fn($q, $v) => $q->where(fn($w) => $w
                ->where('nomor', 'like', "%{$v}%")
                ->orWhereHas('permintaan', fn($p) => $p->where('nomor', 'like', "%{$v}%"))
                ->orWhereHas('supplier', fn($s) => $s->where('supplier_name', 'like', "%{$v}%"))));

        // Ringkasan dihitung sebelum filter status
        $jumlah = (clone $query)->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        $data = $query->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->with('permintaan.pemohon', 'supplier')
            ->withSum('details', 'qty')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('purchase-orders.index', compact('data', 'jumlah'));
    }

    public function create()
    {
        $permintaan = PermintaanPembelian::bisaDitarikPO()
            ->with('pemohon', 'detail.item')
            ->latest('id')
            ->get()
            ->map(fn($pp) => [
                'id' => $pp->id,
                'label' => $pp->nomor . ' (' . ($pp->pemohon?->name ?? '-') . ')',
                'keperluan' => $pp->keperluan,
                'detail' => $pp->detail->map(fn($d) => [
                    'id' => $d->id,
                    'nama' => $d->item?->name ?? '-',
                    'satuan' => $d->satuan,
                    'qty' => (float) $d->qty,
                    'keterangan' => $d->keterangan,
                ])->values(),
            ]);

        $suppliers = Supplier::where('status', true)->orderBy('supplier_name')->get();

        return view('purchase-orders.create', compact('permintaan', 'suppliers'));
    }

    public function edit(PurchaseOrder $purchaseOrder)
    {
        abort_unless(
            in_array($purchaseOrder->status, ['pending', 'rejected']),
            403,
            'Purchase Order ini tidak dapat diedit.'
        );

        $purchaseOrder->load([
            'permintaan.pemohon',
            'permintaan.detail.item',
            'supplier',
            'details.item',
        ]);

        $suppliers = Supplier::where('status', true)
            ->orderBy('supplier_name')
            ->get();

        return view('purchase-orders.edit', compact(
            'purchaseOrder',
            'suppliers'
        ));
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'supplier_id' => 'required|exists:suppliers,id',
            'referensi' => 'nullable|string|max:255',
            'keterangan' => 'required|string|max:2000',
            'diskon' => 'nullable|numeric|min:0',
            'ongkir' => 'nullable|numeric|min:0',

            'items' => 'required|array|min:1',
            'items.*.qty' => 'required|numeric|min:0|max:9999999',
            'items.*.harga' => 'required|numeric|min:0|max:999999999999',
        ]);

        DB::transaction(function () use ($data, $purchaseOrder) {

            $po = PurchaseOrder::lockForUpdate()
                ->with('details')
                ->findOrFail($purchaseOrder->id);

            if (!in_array($po->status, ['pending', 'rejected'])) {
                $this->gagal('status', 'Purchase Order ini tidak dapat diedit karena statusnya bukan Pending atau Rejected.');
            }

            $subtotal = 0;
            $jumlahBarang = 0;

            foreach ($po->details as $detail) {

                $input = $data['items'][$detail->id] ?? null;

                if (!$input) {
                    continue;
                }

                $qty = (float) $input['qty'];
                $harga = (float) $input['harga'];

                // QTY 0 berarti barang tidak jadi dipesan.
                if ($qty <= 0) {
                    $detail->delete();
                    continue;
                }

                if ($harga <= 0) {
                    $this->gagal('items', 'Harga wajib lebih dari 0 untuk barang yang dipesan.');
                }

                $jumlah = round($qty * $harga, 2);

                $detail->update([
                    'qty' => $qty,
                    'harga' => $harga,
                    'jumlah' => $jumlah,
                ]);

                $subtotal += $jumlah;
                $jumlahBarang++;
            }

            if ($jumlahBarang === 0) {
                $this->gagal('items', 'Minimal satu barang harus dipesan.');
            }

            $diskon = (float) ($data['diskon'] ?? 0);
            $ongkir = (float) ($data['ongkir'] ?? 0);

            if ($diskon > $subtotal) {
                $this->gagal('diskon', 'Diskon tidak boleh melebihi subtotal.');
            }

            $po->update([
                'tanggal' => $data['tanggal'],
                'supplier_id' => $data['supplier_id'],
                'referensi' => $data['referensi'] ?? null,
                'keterangan' => $data['keterangan'],
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'ongkir' => $ongkir,
                'total' => $subtotal - $diskon + $ongkir,
                'updated_by' => auth()->id(),
                'status' => 'pending',
                'diproses_oleh' => null,
                'diproses_pada' => null,
                'alasan' => null,
            ]);

        }, 3);

        return redirect()
            ->route('purchase-orders.index')
            ->with('success', "Purchase Order {$purchaseOrder->nomor} berhasil diperbarui.");
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'permintaan_pembelian_id' => 'required|integer|exists:permintaan_pembelian,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'referensi' => 'nullable|string|max:255',
            'keterangan' => 'required|string|max:2000',
            'diskon' => 'nullable|numeric|min:0',
            'ongkir' => 'nullable|numeric|min:0',
            'items' => 'required|array',
            'items.*.qty' => 'required|numeric|min:0|max:9999999',
            'items.*.harga' => 'required|numeric|min:0|max:999999999999',
        ]);

        $po = DB::transaction(function () use ($data) {
            $pp = PermintaanPembelian::lockForUpdate()->findOrFail($data['permintaan_pembelian_id']);

            if ($pp->status !== 'approved') {
                $this->gagal('permintaan_pembelian_id', 'Permintaan ini tidak bisa ditarik ke PO.');
            }

            // Daftar barang diambil dari permintaan, bukan dari kiriman form
            $baris = [];
            foreach ($pp->detail as $d) {
                $input = $data['items'][$d->id] ?? null;

                if (!$input || $input['qty'] <= 0) {
                    continue; // QTY 0 = tidak dipesan
                }

                if ($input['harga'] <= 0) {
                    $this->gagal('items', 'Harga wajib diisi untuk barang yang dipesan.');
                }

                $baris[] = [
                    'item_id' => $d->item_id,
                    'satuan' => $d->satuan,
                    'qty_permintaan' => $d->qty,
                    'qty' => $input['qty'],
                    'harga' => $input['harga'],
                    'jumlah' => round($input['qty'] * $input['harga'], 2),
                    'keterangan' => $d->keterangan,
                ];
            }

            if (!$baris) {
                $this->gagal('items', 'Minimal satu barang harus dipesan.');
            }

            $subtotal = array_sum(array_column($baris, 'jumlah'));
            $diskon = (float) ($data['diskon'] ?? 0);
            $ongkir = (float) ($data['ongkir'] ?? 0);

            if ($diskon > $subtotal) {
                $this->gagal('diskon', 'Diskon tidak boleh melebihi sub total.');
            }

            $tanggal = Carbon::parse($data['tanggal']);

            $po = PurchaseOrder::create(PurchaseOrder::nomorBaru($tanggal->year, $tanggal->month) + [
                'tanggal' => $tanggal,
                'permintaan_pembelian_id' => $pp->id,
                'pp_aktif' => $pp->id,
                'supplier_id' => $data['supplier_id'],
                'referensi' => $data['referensi'] ?? null,
                'keterangan' => $data['keterangan'],
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'ongkir' => $ongkir,
                'total' => $subtotal - $diskon + $ongkir,
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            $po->details()->createMany($baris);
            $pp->update(['status' => 'selesai']);

            return $po;
        }, 3);

        return redirect()->route('purchase-orders.index')
            ->with('success', "Purchase Order {$po->nomor} berhasil dibuat.");
    }

    private function gagal(string $field, string $pesan): never
    {
        throw ValidationException::withMessages([$field => $pesan]);
    }


    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load([
            'permintaan.pemohon',
            'permintaan',
            'supplier',
            'details.item',
            'creator',
            'pemroses',
        ]);

        return view('purchase-orders.show', compact('purchaseOrder'));
    }


    public function print(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load([
            'permintaan.pemohon',
            'supplier',
            'details.item',
            'creator',
            'pemroses',
        ]);

        $setting = WebsiteSetting::first();

        return view('purchase-orders.print', compact(
            'purchaseOrder',
            'setting'
        ));
    }


    public function proses(Request $request, PurchaseOrder $purchaseOrder)
    {
        abort_unless(
            auth()->user()->can('purchase-orders.approval'),
            403,
            'Anda tidak memiliki akses untuk memproses Purchase Order.'
        );

        $data = $request->validate([
            'status' => 'required|in:approved,rejected,cancelled',
            'alasan' => 'nullable|required_if:status,rejected,cancelled|string|max:2000',
        ], [
            'status.required' => 'Status proses wajib dipilih.',
            'status.in' => 'Status proses tidak valid.',
            'alasan.required_if' => 'Alasan wajib diisi untuk Reject atau Cancel PO.',
            'alasan.max' => 'Alasan maksimal 2.000 karakter.',
        ]);

        DB::transaction(function () use ($data, $purchaseOrder) {

            $po = PurchaseOrder::lockForUpdate()
                ->findOrFail($purchaseOrder->id);

            // Hanya PO Pending yang dapat diproses.
            if ($po->status !== 'pending') {
                $this->gagal(
                    'status',
                    'Purchase Order ini sudah diproses dan tidak dapat diproses kembali.'
                );
            }

            // Kunci Permintaan Pembelian agar tidak diproses bersamaan.
            $pp = PermintaanPembelian::lockForUpdate()
                ->findOrFail($po->permintaan_pembelian_id);

            $status = $data['status'];

            // Jika Cancel, kembalikan PP agar dapat dibuatkan PO baru.
            if ($status === 'cancelled') {
                $pp->update([
                    'status' => 'approved',
                ]);

                $po->update([
                    'status' => 'cancelled',
                    'pp_aktif' => null,
                    'diproses_oleh' => auth()->id(),
                    'diproses_pada' => now(),
                    'alasan' => $data['alasan'],
                    'updated_by' => auth()->id(),
                ]);
            } else {
                // Approve atau Reject tidak melepaskan PP.
                $po->update([
                    'status' => $status,
                    'diproses_oleh' => auth()->id(),
                    'diproses_pada' => now(),
                    'alasan' => $data['alasan'] ?? null,
                    'updated_by' => auth()->id(),
                ]);
            }

        }, 3);

        $pesan = match ($data['status']) {
            'approved' => "Purchase Order {$purchaseOrder->nomor} berhasil di-Approve.",
            'rejected' => "Purchase Order {$purchaseOrder->nomor} berhasil di-Reject.",
            'cancelled' => "Purchase Order {$purchaseOrder->nomor} berhasil dibatalkan. Permintaan Pembelian dapat digunakan kembali.",
        };

        return redirect()
            ->route('purchase-orders.index')
            ->with('success', $pesan);
    }



}