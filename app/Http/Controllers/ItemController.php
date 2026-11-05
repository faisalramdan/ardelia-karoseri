<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Criteria;
use App\Models\Unit;
use Illuminate\Http\Request;
use App\Exports\ItemsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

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

    public function store(Request $request)
    {
        $request->validate([
            'sku' => 'required|string|max:255|unique:items,sku',
            'name' => 'required|string|max:255',
            'criteria_id' => 'nullable|exists:criterias,id',
            'unit_id' => 'required|exists:units,id',
            'stock' => 'nullable|integer|min:0',
        ]);

        Item::create($request->all());

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit(Item $item)
    {
        $criterias = Criteria::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('items.edit', compact('item', 'criterias', 'units'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'sku' => 'required|string|max:255|unique:items,sku,' . $item->id,
            'name' => 'required|string|max:255',
            'criteria_id' => 'nullable|exists:criterias,id',
            'unit_id' => 'required|exists:units,id',
            'stock' => 'nullable|integer|min:0',
        ]);

        $item->update($request->all());

        return redirect()->route('items.index')->with('success', 'Data barang berhasil diperbarui!');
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
}