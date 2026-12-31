<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\PermintaanPembelian as PP;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\WebsiteSetting;

class PermintaanPembelianController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
            'status' => 'nullable|string',
            'search' => 'nullable|string|max:150',
        ]);

        $query = PP::query()
            ->when($request->date_from, fn($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->date_to, fn($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->when($request->search, fn($q, $v) => $q->where(fn($w) => $w
                ->where('nomor', 'like', "%{$v}%")
                ->orWhereHas('pemohon', fn($u) => $u->where('name', 'like', "%{$v}%"))));

        // Ringkasan dihitung sebelum filter status
        $jumlah = (clone $query)->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        $data = $query->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->with('pemohon')->withSum('detail', 'qty')
            ->latest('id')->paginate(10)->withQueryString();

        return view('permintaan-pembelian.index', compact('data', 'jumlah'));
    }

    public function create()
    {
        return view('permintaan-pembelian.create', ['barang' => $this->daftarBarang()]);
    }

    public function edit(PP $pp)
    {
        abort_unless($pp->bisaDiedit(), 403);
        $pp->load('detail');

        return view('permintaan-pembelian.edit', ['pp' => $pp, 'barang' => $this->daftarBarang()]);
    }

    public function print(PP $pp)
    {
        $pp->load('detail.item', 'pemohon', 'pemroses');

        // Ambil identitas perusahaan dari Website Setting
        $setting = WebsiteSetting::first();

        return view('permintaan-pembelian.print', compact(
            'pp',
            'setting'
        ));
    }

    private function daftarBarang()
    {
        return Item::with('unit')->orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $pp = DB::transaction(function () use ($data) {
            $tgl = Carbon::parse($data['tanggal']);
            $pp = PP::create(PP::nomorBaru($tgl->year, $tgl->month) + [
                'tanggal' => $tgl,
                'keperluan' => $data['keperluan'],
                'catatan' => $data['catatan'],
                'pemohon_id' => auth()->id(),
            ]);
            $this->simpanDetail($pp, $data['items']);
            return $pp;
        }, 3);

        return redirect()->route('permintaan-pembelian.index')->with('success', 'Permintaan disimpan.');
    }

    public function update(Request $request, PP $pp)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($pp, $data) {
            $pp = PP::lockForUpdate()->findOrFail($pp->id);
            abort_unless($pp->bisaDiedit(), 403);

            $pp->update([
                'tanggal' => $data['tanggal'],
                'keperluan' => $data['keperluan'],
                'catatan' => $data['catatan'],
                'status' => 'pending',
                'alasan' => null,
                'diproses_oleh' => null,
                'diproses_pada' => null,
            ]);

            $pp->detail()->delete();
            $this->simpanDetail($pp, $data['items']);
        });

        return redirect()->route('permintaan-pembelian.index')->with('success', 'Permintaan diperbarui.');
    }

    public function show(PP $pp)
    {
        $pp->load('detail.item', 'pemohon', 'pemroses');
        return view('permintaan-pembelian.show', compact('pp'));
    }

    public function proses(Request $request, PP $pp)
    {
        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
            'alasan' => 'required|string|max:1000',
        ]);

        // where status=pending mencegah diproses dua kali
        $berhasil = PP::whereKey($pp->id)->where('status', 'pending')->update($data + [
            'diproses_oleh' => auth()->id(),
            'diproses_pada' => now(),
        ]);

        if ($berhasil) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'log_name' => 'Permintaan Pembelian',
                'description' => $data['status'] === 'approved' ? 'Approved' : 'Rejected',
                'subject_type' => PP::class,
                'subject_id' => $pp->id,
                'properties' => ['nomor' => $pp->nomor, 'alasan' => $data['alasan']],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        // Tanpa izin detail, back() tetap kembali ke halaman asal
        return back()->with(
            $berhasil ? 'success' : 'error',
            $berhasil ? 'Status permintaan diperbarui.' : 'Permintaan sudah diproses sebelumnya.'
        );
    }
    public function batal(Request $request, PP $pp)
    {
        $data = $request->validate(['alasan' => 'required|string|max:1000']);

        $berhasil = PP::whereKey($pp->id)->whereIn('status', ['pending', 'rejected'])->update([
            'status' => 'canceled',
            'alasan' => $data['alasan'],
            'diproses_oleh' => auth()->id(),
            'diproses_pada' => now(),
        ]);

        if ($berhasil) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'log_name' => 'Permintaan Pembelian',
                'description' => 'Canceled',
                'subject_type' => PP::class,
                'subject_id' => $pp->id,
                'properties' => ['nomor' => $pp->nomor, 'alasan' => $data['alasan']],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        return back()->with(
            $berhasil ? 'success' : 'error',
            $berhasil ? 'Permintaan dibatalkan.' : 'Permintaan tidak bisa dibatalkan.'
        );
    }
    private function validasi(Request $request): array
    {
        return $request->validate([
            'tanggal' => 'required|date',
            'keperluan' => 'required|string',
            'catatan' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|distinct|exists:items,id',
            'items.*.qty' => 'required|numeric|gt:0',
            'items.*.keterangan' => 'nullable|string|max:255',
        ]);
    }

    private function simpanDetail(PP $pp, array $items): void
    {
        foreach ($items as $i) {
            $b = Item::with('unit')->findOrFail($i['item_id']);
            $pp->detail()->create([
                'item_id' => $b->id,
                'stok_saat_ini' => $b->stock ?? 0,
                'satuan' => $b->unit?->name ?? '-',
                'qty' => $i['qty'],
                'keterangan' => $i['keterangan'] ?? null,
            ]);
        }
    }
}
