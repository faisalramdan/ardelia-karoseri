@extends('layouts.larkon')

@section('title', 'Edit Customer')

@section('content')
    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Edit Customer</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('customers.index') }}">Customer</a>
                    </li>
                    <li class="breadcrumb-item active">Edit Customer</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Form Customer --}}
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title mb-1">Informasi Customer</h4>
                    <p class="text-muted mb-0">
                        Perbarui informasi customer berikut.
                    </p>
                </div>

                <div class="card-body">

                    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            {{-- Kode Customer --}}
                            <div class="col-md-6 mb-3">
                                <label for="customer_code" class="form-label">
                                    Kode Customer <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="customer_code" id="customer_code"
                                    class="form-control @error('customer_code') is-invalid @enderror"
                                    value="{{ old('customer_code', $customer->customer_code) }}"
                                    placeholder="Masukkan kode customer" maxlength="50" required>

                                @error('customer_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Nama Customer --}}
                            <div class="col-md-6 mb-3">
                                <label for="customer_name" class="form-label">
                                    Nama Customer <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="customer_name" id="customer_name"
                                    class="form-control @error('customer_name') is-invalid @enderror"
                                    value="{{ old('customer_name', $customer->customer_name) }}"
                                    placeholder="Masukkan nama customer" maxlength="255" required>

                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Nomor Telepon --}}
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    Nomor Telepon
                                </label>

                                <input type="text" name="phone" id="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', $customer->phone) }}" placeholder="Contoh: 081234567890"
                                    maxlength="30">

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Alamat --}}
                            <div class="col-md-6 mb-3">
                                <label for="address" class="form-label">
                                    Alamat
                                </label>

                                <textarea name="address" id="address" rows="3"
                                    class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Masukkan alamat customer">{{ old('address', $customer->address) }}</textarea>

                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Notes --}}
                            <div class="col-12 mb-3">
                                <label for="notes" class="form-label">
                                    Notes / Catatan
                                </label>

                                <textarea name="notes" id="notes" rows="3"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    placeholder="Tambahkan catatan jika diperlukan">{{ old('notes', $customer->notes) }}</textarea>

                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            {{-- Status Customer --}}
                            <div class="mb-3">
                                <label for="status" class="form-label">
                                    Status <span class="text-danger">*</span>
                                </label>

                                <select name="status" id="status" class="form-select" required>
                                    <option value="aktif" {{ old('status', $customer->status) == 'aktif' ? 'selected' : '' }}>
                                        Aktif
                                    </option>

                                    <option value="tidak_aktif" {{ old('status', $customer->status) == 'tidak_aktif' ? 'selected' : '' }}>
                                        Tidak Aktif
                                    </option>
                                </select>

                                @error('status')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>


                        </div>

                        <hr>

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('customers.index') }}" class="btn btn-light">
                                <iconify-icon icon="solar:arrow-left-bold" class="align-middle me-1"></iconify-icon>
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <iconify-icon icon="solar:diskette-bold" class="align-middle me-1"></iconify-icon>
                                Update Customer
                            </button>

                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection