<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use Illuminate\Http\Request;
use App\Models\Item;

class CriteriaController extends Controller
{
    public function index(Request $request)
    {
        $criterias = Criteria::with([
            'creator',
            'updater',
        ])
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('criterias.index', compact('criterias'));
    }

    public function create()
    {
        return view('criterias.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:criterias,name',
        ], [
            'name.required' => 'Nama kriteria wajib diisi.',
            'name.unique' => 'Nama kriteria sudah terdaftar.',
        ]);

        Criteria::create($validated);

        return redirect()
            ->route('criterias.index')
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Criteria $criteria)
    {
        return view('criterias.edit', compact('criteria'));
    }

    public function update(Request $request, Criteria $criteria)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:criterias,name,' . $criteria->id,
        ], [
            'name.required' => 'Nama kriteria wajib diisi.',
            'name.unique' => 'Nama kriteria sudah terdaftar.',
        ]);

        $criteria->update($validated);

        return redirect()
            ->route('criterias.index')
            ->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Criteria $criteria)
    {
        // Cek apakah kriteria sudah digunakan oleh barang
        if ($criteria->items()->exists()) {
            return redirect()
                ->route('criterias.index')
                ->with('error', 'Kriteria "' . $criteria->name . '" tidak dapat dihapus karena sudah digunakan pada Master Barang.');
        }

        $criteria->delete();

        return redirect()
            ->route('criterias.index')
            ->with('success', 'Kriteria berhasil dihapus.');
    }
}