
@extends('layouts.larkon')

@section('title', 'Edit Supplier')

@section('content')
    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Edit Supplier</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('suppliers.index') }}">Supplier</a>
                    </li>
                    <li class="breadcrumb-item active">Edit Supplier</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Form Edit Supplier --}}
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title mb-1">Form Edit Supplier</h4>
                    <p class="text-muted mb-0">
                        Perbarui informasi supplier berikut.
                    </p>
                </div>

                <div class="card-body">

                    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            {{-- Kode Supplier --}}
                            <div class="col-md-6 mb-3">
                                <label for="supplier_code" class="form-label">
                                    Kode Supplier <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                    class="form-control @error('supplier_code') is-invalid @enderror"
                                    id="supplier_code"
                                    name="supplier_code"
                                    value="{{ old('supplier_code', $supplier->supplier_code) }}"
                                    placeholder="Masukkan kode supplier"
                                    required>

                                @error('supplier_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Nama Supplier --}}
                            <div class="col-md-6 mb-3">
                                <label for="supplier_name" class="form-label">
                                    Nama Supplier <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                    class="form-control @error('supplier_name') is-invalid @enderror"
                                    id="supplier_name"
                                    name="supplier_name"
                                    value="{{ old('supplier_name', $supplier->supplier_name) }}"
                                    placeholder="Masukkan nama supplier"
                                    required>

                                @error('supplier_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Telepon --}}
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    Nomor Telepon
                                </label>

                                <input type="text"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone', $supplier->phone) }}"
                                    placeholder="Masukkan nomor telepon">

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">
                                    Status
                                </label>

                                <select name="status" id="status"
                                    class="form-select @error('status') is-invalid @enderror">

                                    <option value="1"
                                        {{ (string) old('status', (int) $supplier->status) === '1' ? 'selected' : '' }}>
                                        Aktif
                                    </option>

                                    <option value="0"
                                        {{ (string) old('status', (int) $supplier->status) === '0' ? 'selected' : '' }}>
                                        Tidak Aktif
                                    </option>

                                </select>

                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Alamat --}}
                            <div class="col-12 mb-3">
                                <label for="address" class="form-label">
                                    Alamat
                                </label>

                                <textarea name="address" id="address" rows="3"
                                    class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Masukkan alamat supplier">{{ old('address', $supplier->address) }}</textarea>

                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Catatan --}}
                            <div class="col-12 mb-3">
                                <label for="notes" class="form-label">
                                    Catatan
                                </label>

                                <textarea name="notes" id="notes" rows="3"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    placeholder="Masukkan catatan tambahan">{{ old('notes', $supplier->notes) }}</textarea>

                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-end gap-2 mt-3">

                            <a href="{{ route('suppliers.index') }}" class="btn btn-light">
                                <iconify-icon icon="solar:arrow-left-bold"
                                    class="align-middle me-1"></iconify-icon>
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <iconify-icon icon="solar:diskette-bold"
                                    class="align-middle me-1"></iconify-icon>
                                Update Supplier
                            </button>

                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
