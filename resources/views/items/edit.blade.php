
@extends('layouts.larkon')

@section('title', 'Edit Data Barang')

@section('content')

    {{-- Judul Halaman --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Edit Data Barang</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('items.index') }}">Master Barang</a>
                    </li>
                    <li class="breadcrumb-item active">Edit Barang</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Pesan Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Periksa kembali data yang diisi.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-1">Informasi Barang</h4>
                    <p class="text-muted mb-0">
                        Perbarui informasi barang sesuai data terbaru.
                    </p>
                </div>

                <div class="card-body">
                    <form action="{{ route('items.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            {{-- SKU --}}
                            <div class="col-md-6 mb-3">
                                <label for="sku" class="form-label">
                                    SKU
                                    <iconify-icon icon="solar:lock-keyhole-bold"
                                        class="text-muted ms-1">
                                    </iconify-icon>
                                </label>

                                <input
                                    type="text"
                                    id="sku"
                                    value="{{ $item->sku }}"
                                    class="form-control bg-light"
                                    readonly
                                >

                                <small class="text-muted">
                                    Kode barang dibuat secara otomatis dan tidak dapat diubah.
                                </small>
                            </div>

                            {{-- Nama Barang --}}
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    Nama Barang <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $item->name) }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Masukkan nama barang"
                                    required
                                >
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Kriteria --}}
                            <div class="col-md-6 mb-3">
                                <label for="criteria_id" class="form-label">
                                    Kriteria / Kategori <span class="text-danger">*</span>
                                </label>
                                <select
                                    id="criteria_id"
                                    name="criteria_id"
                                    class="form-select @error('criteria_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kriteria --</option>
                                    @foreach ($criterias as $criteria)
                                        <option
                                            value="{{ $criteria->id }}"
                                            {{ old('criteria_id', $item->criteria_id) == $criteria->id ? 'selected' : '' }}
                                        >
                                            {{ $criteria->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('criteria_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Satuan --}}
                            <div class="col-md-6 mb-3">
                                <label for="unit_id" class="form-label">
                                    Satuan <span class="text-danger">*</span>
                                </label>
                                <select
                                    id="unit_id"
                                    name="unit_id"
                                    class="form-select @error('unit_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">-- Pilih Satuan --</option>
                                    @foreach ($units as $unit)
                                        <option
                                            value="{{ $unit->id }}"
                                            {{ old('unit_id', $item->unit_id) == $unit->id ? 'selected' : '' }}
                                        >
                                            {{ $unit->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('unit_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            

                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('items.index') }}" class="btn btn-light">
                                <iconify-icon icon="solar:arrow-left-linear"
                                    class="me-1"></iconify-icon>
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <iconify-icon icon="solar:diskette-bold"
                                    class="me-1"></iconify-icon>
                                Perbarui Barang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Panel Informasi --}}
        <div class="col-12 col-xl-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="avatar-sm bg-primary-subtle rounded">
                            <iconify-icon
                                icon="solar:info-circle-bold"
                                class="fs-3 text-primary avatar-title">
                            </iconify-icon>
                        </div>
                        <h4 class="card-title mb-0">Informasi</h4>
                    </div>

                    <p class="text-muted">
                        Pastikan perubahan data barang sudah benar sebelum
                        menekan tombol Perbarui Barang.
                    </p>
                    <div class="alert alert-warning d-flex align-items-start gap-2 mb-3">
                        <iconify-icon
                            icon="solar:lock-keyhole-bold"
                            class="fs-4 flex-shrink-0">
                        </iconify-icon>

                        <div>
                            <strong>SKU Terkunci</strong>
                            <div class="small mt-1">
                                Perubahan nama barang tidak akan mengubah kode SKU
                                yang sudah terdaftar.
                            </div>
                        </div>
                    </div>

                    <ul class="text-muted ps-3 mb-0">
                        <li class="mb-2">
                            <strong>SKU:</strong> kode unik barang yang dibuat secara
                            otomatis dan tidak dapat diubah setelah barang disimpan.
                        </li>
                        <li class="mb-2">
                            <strong>Kriteria:</strong> kelompok atau kategori barang.
                        </li>
                        <li class="mb-2">
                            <strong>Satuan:</strong> satuan pengukuran barang.
                        </li>
                        <li>
                            <strong>Stok:</strong> jumlah barang yang tercatat saat ini.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

@endsection
