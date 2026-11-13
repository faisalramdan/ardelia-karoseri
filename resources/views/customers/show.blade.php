@extends('layouts.larkon')

@section('title', 'Detail Customer')

@section('content')
    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Detail Customer</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('customers.index') }}">Customer</a>
                    </li>
                    <li class="breadcrumb-item active">Detail Customer</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Detail Customer --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-1">Informasi Customer</h4>
                        <p class="text-muted mb-0">
                            Detail informasi customer.
                        </p>
                    </div>

                    @can('customers.edit')
                        <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-primary btn-sm">
                            <iconify-icon icon="solar:pen-2-broken" class="align-middle me-1"></iconify-icon>
                            Edit Customer
                        </a>
                    @endcan
                </div>

                <div class="card-body">

                    {{-- Kode Customer --}}
                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">
                            Kode Customer
                        </div>
                        <div class="col-md-8 fw-semibold text-primary">
                            {{ $customer->customer_code }}
                        </div>
                    </div>

                    <hr>

                    {{-- Nama Customer --}}
                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">
                            Nama Customer
                        </div>
                        <div class="col-md-8 fw-medium text-dark">
                            {{ $customer->customer_name }}
                        </div>
                    </div>

                    <hr>

                    {{-- Nomor Telepon --}}
                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">
                            Nomor Telepon
                        </div>
                        <div class="col-md-8">
                            {{ $customer->phone ?? '-' }}
                        </div>
                    </div>

                    <hr>

                    {{-- Status Customer --}}
                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">
                            Status Customer
                        </div>
                        <div class="col-md-8">
                            @if ($customer->status === 'aktif')
                                <span class="badge bg-success-subtle text-success">
                                    Aktif
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">
                                    Tidak Aktif
                                </span>
                            @endif
                        </div>
                    </div>

                    <hr>

                    {{-- Alamat --}}
                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">
                            Alamat
                        </div>
                        <div class="col-md-8">
                            {!! $customer->address
        ? nl2br(e($customer->address))
        : '-' !!}
                        </div>
                    </div>

                    <hr>

                    {{-- Notes --}}
                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">
                            Notes / Catatan
                        </div>
                        <div class="col-md-8">
                            {!! $customer->notes
        ? nl2br(e($customer->notes))
        : '-' !!}
                        </div>
                    </div>

                    <hr>

                    {{-- Tombol Kembali --}}
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('customers.index') }}" class="btn btn-light">
                            <iconify-icon icon="solar:arrow-left-bold" class="align-middle me-1"></iconify-icon>
                            Kembali
                        </a>
                    </div>

                </div>
            </div>
        </div>

        {{-- Informasi Audit --}}
        <div class="col-lg-4">

            {{-- Created By --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Informasi Pembuatan</h4>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">
                            Created By
                        </small>

                        <span class="fw-medium text-dark">
                            {{ $customer->creator?->name ?? '-' }}
                        </span>
                    </div>

                    <div>
                        <small class="text-muted d-block mb-1">
                            Created At
                        </small>

                        <span class="text-dark">
                            {{ $customer->created_at?->format('d/m/Y H:i') ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Updated By --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Informasi Perubahan</h4>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">
                            Updated By
                        </small>

                        <span class="fw-medium text-dark">
                            {{ $customer->updater?->name ?? '-' }}
                        </span>
                    </div>

                    <div>
                        <small class="text-muted d-block mb-1">
                            Updated At
                        </small>

                        <span class="text-dark">
                            {{ $customer->updated_at?->format('d/m/Y H:i') ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection