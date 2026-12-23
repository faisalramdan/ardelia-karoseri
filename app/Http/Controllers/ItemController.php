<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Criteria;
use App\Models\Unit;
use Illuminate\Http\Request;
use App\Exports\ItemsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\ItemSkuService;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with([
            'criteria',
            'unit',
            'creator',
            'updater',
        ]);

        // Fitur Pencarian Nama / SKU
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan Kriteria Barang
        if ($request->filled('criteria_id')) {
            $query->where('criteria_id', $request->criteria_id);
        }

        // Ambil data barang
        $items = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Ambil daftar kriteria untuk dropdown
        $criterias = Criteria::orderBy('name')->get();

        return view('items.index', compact('items', 'criterias'));
    }

    public function create()
    {
        $criterias = Criteria::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('items.create', compact('criterias', 'units'));
    }

    public function store(
        Request $request,
        ItemSkuService $skuService
    ) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'criteria_id' => 'nullable|exists:criterias,id',
            'unit_id' => 'required|exists:units,id',
            'stock' => 'nullable|integer|min:0',
        ]);

        // Generate SKU langsung dari backend.
        $sku = $skuService->generate($validated['name']);

        // Pastikan SKU berhasil dibuat.
        if ($sku === '') {
            throw ValidationException::withMessages([
                'sku' => 'Kode barang tidak dapat dibuat berdasarkan nama barang.',
            ]);
        }

        // Validasi panjang SKU.
        if (strlen($sku) > 255) {
            throw ValidationException::withMessages([
                'sku' => 'Kode barang tidak boleh melebihi 255 karakter.',
            ]);
        }

        // Periksa apakah SKU sudah digunakan.
        $existingItem = Item::query()
            ->where('sku', $sku)
            ->first(['id', 'name', 'sku']);

        if ($existingItem) {
            throw ValidationException::withMessages([
                'sku' => 'Kode barang ' . $sku
                    . ' sudah digunakan oleh '
                    . $existingItem->name . '.',
            ]);
        }

        // Gunakan SKU hasil generate backend.
        $validated['sku'] = $sku;

        // Default stok awal.
        $validated['stock'] = $validated['stock'] ?? 0;

        // Simpan data barang.
        try {
            Item::create($validated);
        } catch (UniqueConstraintViolationException $e) {
            // Antisipasi dua pengguna menyimpan SKU
            // yang sama secara bersamaan.
            if (Item::where('sku', $sku)->exists()) {
                throw ValidationException::withMessages([
                    'sku' => 'Kode barang ' . $sku
                        . ' sudah digunakan oleh barang lain.',
                ]);
            }

            throw $e;
        }

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit(Item $item)
    {
        $criterias = Criteria::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('items.edit', compact('item', 'criterias', 'units'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'criteria_id' => 'nullable|exists:criterias,id',
            'unit_id' => 'required|exists:units,id',
            'stock' => 'nullable|integer|min:0',
        ]);

        // SKU existing tidak diperbarui.
        // Hanya menyimpan field yang telah divalidasi.
        $item->update($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus!');
    }

    private function filteredItems(Request $request)
    {
        $query = Item::with([
            'criteria',
            'unit',
            'creator',
            'updater',
        ]);

        // Pencarian Nama / SKU
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Filter Kriteria
        if ($request->filled('criteria_id')) {
            $query->where('criteria_id', $request->criteria_id);
        }

        // Urutkan berdasarkan nama barang A-Z
        return $query->orderBy('name', 'asc');
    }

    // Export Excel
    public function exportExcel(Request $request)
    {
        $items = $this->filteredItems($request)->get();

        return Excel::download(
            new ItemsExport($items),
            'master-barang.xlsx'
        );
    }

    // Export PDF
    public function exportPdf(Request $request)
    {
        $items = $this->filteredItems($request)->get();

        $pdf = Pdf::loadView('items.export-pdf', compact('items'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('master-barang.pdf');
    }

    public function generateSku(
        Request $request,
        ItemSkuService $skuService
    ) {
        abort_unless(
            auth()->user()->can('items.create'),
            403
        );

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Generate kode barang berdasarkan nama.
        $sku = $skuService->generate($validated['name']);

        // Validasi hasil generate.
        if (empty($sku)) {
            return response()->json([
                'sku' => '',
                'available' => false,
                'message' => 'Kode barang tidak dapat dibuat.',
            ]);
        }
        // Validasi panjang kode barang.
        if (strlen($sku) > 255) {
            return response()->json([
                'sku' => $sku,
                'available' => false,
                'message' => 'Kode barang melebihi 255 karakter.',
            ]);
        }

        // Cek apakah kode barang sudah digunakan.
        $existingItem = Item::query()
            ->where('sku', $sku)
            ->first(['id', 'name', 'sku']);

        if ($existingItem) {
            return response()->json([
                'sku' => $sku,
                'available' => false,
                'message' => 'Kode barang sudah digunakan oleh '
                    . $existingItem->name . '.',
                'existing_item' => [
                    'id' => $existingItem->id,
                    'name' => $existingItem->name,
                    'sku' => $existingItem->sku,
                ],
            ]);
        }

        return response()->json([
            'sku' => $sku,
            'available' => true,
            'message' => 'Kode barang tersedia.',
        ]);
    }
}