@extends('layouts.larkon')

@section('title', 'Tambah PIC')

@section('content')
    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Tambah PIC</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('pics.index') }}">PIC</a>
                    </li>
                    <li class="breadcrumb-item active">Tambah PIC</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Form PIC --}}
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title mb-1">Form Tambah PIC</h4>
                    <p class="text-muted mb-0">
                        Silakan lengkapi informasi PIC berikut.
                    </p>
                </div>

                <div class="card-body">

                    <form action="{{ route('pics.store') }}" method="POST">
                        @csrf

                        <div class="row">

                            {{-- Kode PIC --}}
                            <div class="col-md-6 mb-3">
                                <label for="pic_code" class="form-label">
                                    Kode PIC
                                </label>

                                <input type="text" class="form-control bg-light" id="pic_code" value="Otomatis oleh sistem"
                                    readonly>

                                <small class="text-muted">
                                    Kode PIC dibuat otomatis saat data disimpan.
                                </small>
                            </div>

                            {{-- Nama PIC --}}
                            <div class="col-md-6 mb-3">
                                <label for="pic_name" class="form-label">
                                    Nama PIC <span class="text-danger">*</span>
                                </label>

                                <input type="text" class="form-control @error('pic_name') is-invalid @enderror"
                                    id="pic_name" name="pic_name" value="{{ old('pic_name') }}"
                                    placeholder="Masukkan nama PIC" maxlength="150" required>

                                @error('pic_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Telepon --}}
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    Nomor Telepon / WhatsApp
                                </label>

                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                    name="phone" value="{{ old('phone') }}" placeholder="Masukkan nomor telepon"
                                    maxlength="30">

                                @error('phone')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    Email
                                </label>

                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                    name="email" value="{{ old('email') }}" placeholder="Masukkan alamat email"
                                    maxlength="150">

                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">
                                    Status
                                </label>

                                <input type="text" class="form-control bg-light" id="status" value="Aktif" readonly>

                                <small class="text-muted">
                                    PIC baru otomatis berstatus aktif.
                                </small>
                            </div>

                            {{-- Alamat --}}
                            <div class="col-12 mb-3">
                                <label for="address" class="form-label">
                                    Alamat
                                </label>

                                <textarea name="address" id="address" rows="3"
                                    class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Masukkan alamat PIC">{{ old('address') }}</textarea>

                                @error('address')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-end gap-2 mt-3">

                            <a href="{{ route('pics.index') }}" class="btn btn-light">

                                <iconify-icon icon="solar:arrow-left-bold" class="align-middle me-1">
                                </iconify-icon>

                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">

                                <iconify-icon icon="solar:diskette-bold" class="align-middle me-1">
                                </iconify-icon>

                                Simpan PIC
                            </button>

                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection