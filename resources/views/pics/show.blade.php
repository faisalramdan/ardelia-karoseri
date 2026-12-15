@extends('layouts.larkon')

@section('title', 'Detail PIC')

@section('content')
    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Detail PIC</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('pics.index') }}">PIC</a>
                    </li>
                    <li class="breadcrumb-item active">Detail PIC</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Detail PIC --}}
    <div class="row">
        <div class="col-12">
            <div class="card">

                {{-- Card Header --}}
                <div class="card-header">
                    <h4 class="card-title mb-1">Informasi Detail PIC</h4>
                    <p class="text-muted mb-0">
                        Informasi lengkap data Person in Charge (PIC).
                    </p>
                </div>

                <div class="card-body">

                    {{-- Informasi PIC --}}
                    <h5 class="mb-3">Informasi PIC</h5>

                    <div class="row">

                        {{-- Kode PIC --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">
                                Kode PIC
                            </label>

                            <div class="fw-semibold text-primary">
                                {{ $pic->pic_code }}
                            </div>
                        </div>

                        {{-- Nama PIC --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">
                                Nama PIC
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $pic->pic_name }}
                            </div>
                        </div>

                        {{-- Telepon --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">
                                Nomor Telepon / WhatsApp
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $pic->phone ?: '-' }}
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">
                                Email
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $pic->email ?: '-' }}
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">
                                Status
                            </label>

                            <div>
                                @if ($pic->status)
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

                        {{-- Alamat --}}
                        <div class="col-12 mb-3">
                            <label class="form-label text-muted">
                                Alamat
                            </label>

                            <div class="fw-medium text-dark" style="white-space: pre-line;">{{ $pic->address ?: '-' }}</div>
                        </div>

                    </div>

                    <hr class="my-4">

                    {{-- Informasi Sistem --}}
                    <h5 class="mb-3">Informasi Sistem</h5>

                    <div class="row">

                        {{-- Created By --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">
                                Created By
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $pic->creator?->name ?? '-' }}
                            </div>
                        </div>

                        {{-- Created At --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">
                                Created At
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $pic->created_at?->format('d/m/Y H:i:s') ?? '-' }}
                            </div>
                        </div>

                        {{-- Updated By --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">
                                Updated By
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $pic->updater?->name ?? '-' }}
                            </div>
                        </div>

                        {{-- Updated At --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">
                                Updated At
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $pic->updated_at?->format('d/m/Y H:i:s') ?? '-' }}
                            </div>
                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-end gap-2 mt-3">

                        <a href="{{ route('pics.index') }}" class="btn btn-light">
                            <iconify-icon icon="solar:arrow-left-bold" class="align-middle me-1"></iconify-icon>
                            Kembali
                        </a>

                        @can('pics.edit')
                            <a href="{{ route('pics.edit', $pic->id) }}" class="btn btn-primary">

                                <iconify-icon icon="solar:pen-2-bold" class="align-middle me-1"></iconify-icon>

                                Edit PIC
                            </a>
                        @endcan

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection