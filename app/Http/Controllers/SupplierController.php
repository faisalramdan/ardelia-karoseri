<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    private const CODE_PREFIX = 'SUP-';

    public function index(Request $request)
    {
        $suppliers = Supplier::with(['creator', 'updater'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('supplier_code', 'like', "%{$search}%")
                        ->orWhere('supplier_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status === '1');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        // Hanya pratinjau; kode final dibuat saat disimpan
        $nextCode = $this->generateCode();

        return view('suppliers.create', compact('nextCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $validated['status'] = $request->boolean('status', true);
        $validated['created_by'] = auth()->id();
        $validated['updated_by'] = auth()->id();

        // Diulang bila dua user menyimpan bersamaan dan kodenya bentrok
        $supplier = retry(
            5,
            fn() => Supplier::create($validated + ['supplier_code' => $this->generateCode()]),
            100,
            fn($e) => $e instanceof UniqueConstraintViolationException
        );

        return redirect()
            ->route('suppliers.index')
            ->with('success', "Supplier {$supplier->supplier_code} berhasil ditambahkan.");
    }

    public function show(Supplier $supplier)
    {
        $supplier->load(['creator', 'updater']);

        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        // supplier_code tidak divalidasi, jadi tidak bisa diubah
        $validated = $request->validate($this->rules());

        if ($request->has('status')) {
            $validated['status'] = $request->boolean('status');
        }

        $validated['updated_by'] = auth()->id();

        $supplier->update($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->update([
            'status' => false,
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil dinonaktifkan.');
    }

    private function rules(): array
    {
        return [
            'supplier_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'sometimes|boolean',
        ];
    }

    private function generateCode(): string
    {
        // Kode manual lama yang formatnya lain diabaikan
        $last = Supplier::where('supplier_code', 'like', self::CODE_PREFIX . '%')
            ->pluck('supplier_code')
            ->map(fn($code) => (int) substr($code, strlen(self::CODE_PREFIX)))
            ->max() ?? 0;

        return self::CODE_PREFIX . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }
}