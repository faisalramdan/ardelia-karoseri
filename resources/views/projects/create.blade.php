@extends('layouts.larkon')

@section('title', 'Tambah Project')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">

                <h4 class="mb-0">Tambah Project</h4>

                <ol class="breadcrumb mb-0">

                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('projects.index') }}">
                            Master Project
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Tambah Project
                    </li>

                </ol>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            <div class="card">

                {{-- Card Header --}}
                <div class="card-header">

                    <h4 class="card-title mb-1">
                        Form Tambah Project
                    </h4>

                    <p class="text-muted mb-0">
                        Tambahkan referensi jenis proyek atau
                        pekerjaan karoseri baru.
                    </p>

                </div>

                {{-- Card Body --}}
                <div class="card-body">

                    <form action="{{ route('projects.store') }}"
                        method="POST">

                        @csrf

                        <div class="row">

                            {{-- Jenis Project --}}
                            <div class="col-md-6 mb-3">

                                <label for="project_type"
                                    class="form-label">

                                    Jenis Project
                                    <span class="text-danger">*</span>

                                </label>

                                <select
                                    id="project_type"
                                    name="project_type"
                                    class="form-select @error('project_type') is-invalid @enderror"
                                    required>

                                    <option value="">
                                        Pilih Jenis Project
                                    </option>

                                    @foreach ($projectTypes as $value => $label)

                                        <option value="{{ $value }}"
                                            @selected(old('project_type') === $value)>

                                            {{ $label }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('project_type')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Kode Project --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Kode Project
                                </label>

                                <input type="text"
                                    class="form-control bg-light"
                                    value="Otomatis oleh sistem"
                                    readonly>

                                <small class="text-muted">
                                    Kode Project dibuat otomatis
                                    setelah disimpan.
                                </small>

                            </div>

                            {{-- Nama Project --}}
                            <div class="col-md-6 mb-3">

                                <label for="project_name"
                                    class="form-label">

                                    Nama Project
                                    <span class="text-danger">*</span>

                                </label>

                                <input type="text"
                                    id="project_name"
                                    name="project_name"
                                    class="form-control @error('project_name') is-invalid @enderror"
                                    placeholder="Masukkan nama Project"
                                    value="{{ old('project_name') }}"
                                    maxlength="150"
                                    required>

                                @error('project_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Status --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Status
                                </label>

                                <input type="text"
                                    class="form-control bg-light text-success"
                                    value="Aktif"
                                    readonly>

                                <small class="text-muted">
                                    Project baru otomatis berstatus aktif.
                                </small>

                            </div>

                            {{-- Keterangan --}}
                            <div class="col-12 mb-3">

                                <label for="description"
                                    class="form-label">

                                    Keterangan

                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    class="form-control @error('description') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Masukkan keterangan Project (opsional)">{{ old('description') }}</textarea>

                                @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        {{-- Tombol Action --}}
                        <div class="d-flex justify-content-end gap-2 mt-3">

                            <a href="{{ route('projects.index') }}"
                                class="btn btn-light">

                                <iconify-icon
                                    icon="solar:arrow-left-bold"
                                    class="align-middle me-1">
                                </iconify-icon>

                                Kembali

                            </a>

                            <button type="submit"
                                class="btn btn-primary">

                                <iconify-icon
                                    icon="solar:diskette-bold"
                                    class="align-middle me-1">
                                </iconify-icon>

                                Simpan Project

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

@endsection