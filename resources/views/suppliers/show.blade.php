@extends('layouts.larkon')

@section('title', 'Detail Supplier')

@section('content')
    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Detail Supplier</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('suppliers.index') }}">Supplier</a>
                    </li>
                    <li class="breadcrumb-item active">Detail Supplier</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Detail Supplier --}}
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-1">Informasi Supplier</h4>
                        <p class="text-muted mb-0">
                            Detail informasi supplier.
                        </p>
                    </div>

                    @if ($supplier->status)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-danger">Tidak Aktif</span>
                    @endif
                </div>

                <div class="card-body">

                    <div class="row">

                        {{-- Kode Supplier --}}
                        <div class="col-md-6 mb-3">
                            <label class="text-muted mb-1">Kode Supplier</label>
                            <h5>{{ $supplier->supplier_code }}</h5>
                        </div>

                        {{-- Nama Supplier --}}
                        <div class="col-md-6 mb-3">
                            <label class="text-muted mb-1">Nama Supplier</label>
                            <h5>{{ $supplier->supplier_name }}</h5>
                        </div>

                        {{-- Telepon --}}
                        <div class="col-md-6 mb-3">
                            <label class="text-muted mb-1">Nomor Telepon</label>
                            <h5>{{ $supplier->phone ?: '-' }}</h5>
                        </div>

                        {{-- Alamat --}}
                        <div class="col-md-6 mb-3">
                            <label class="text-muted mb-1">Alamat</label>
                            <h5>{{ $supplier->address ?: '-' }}</h5>
                        </div>

                        {{-- Catatan --}}
                        <div class="col-12 mb-3">
                            <label class="text-muted mb-1">Catatan</label>
                            <p class="mb-0">{{ $supplier->notes ?: '-' }}</p>
                        </div>

                    </div>

                    <hr>

                    {{-- Informasi Audit --}}
                    <h5 class="mb-3">Informasi Pencatatan</h5>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="text-muted mb-1">Created By</label>
                            <h6>{{ $supplier->creator->name ?? '-' }}</h6>
                            <small class="text-muted">
                                {{ $supplier->created_at?->format('d-m-Y H:i') ?? '-' }}
                            </small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted mb-1">Updated By</label>
                            <h6>{{ $supplier->updater->name ?? '-' }}</h6>
                            <small class="text-muted">
                                {{ $supplier->updated_at?->format('d-m-Y H:i') ?? '-' }}
                            </small>
                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-end gap-2 mt-3">

                        <a href="{{ route('suppliers.index') }}" class="btn btn-light">
                            <iconify-icon icon="solar:arrow-left-bold" class="align-middle me-1"></iconify-icon>
                            Kembali
                        </a>

                        @can('suppliers.edit')
                            <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-primary">
                                <iconify-icon icon="solar:pen-bold" class="align-middle me-1"></iconify-icon>
                                Edit Supplier
                            </a>
                        @endcan

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection