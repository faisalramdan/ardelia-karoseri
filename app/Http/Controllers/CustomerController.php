<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{

    public function index(Request $request)
    {
        $customers = Customer::with(['creator', 'updater'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customer_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($request->status, ['aktif', 'tidak_aktif']),
                function ($query) use ($request) {
                    $query->where('status', $request->status);
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact('customers'));
    }


    public function create()
    {
        return view('customers.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_code' => 'required|string|max:50|unique:customers,customer_code',
            'customer_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['status'] = 'aktif';
        $validated['created_by'] = auth()->id();
        $validated['updated_by'] = auth()->id();

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil ditambahkan.');
    }


    public function show(Customer $customer)
    {
        $customer->load(['creator', 'updater']);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'customer_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('customers', 'customer_code')->ignore($customer->id),
            ],
            'customer_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        $validated['updated_by'] = auth()->id();

        $customer->update($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer berhasil diperbarui.');
    }


    public function destroy(Customer $customer)
    {
        $customer->update([
            'status' => 'tidak_aktif',
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil dinonaktifkan.');
    }

}