@extends('layouts.larkon')

@section('title', 'Edit Kriteria')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Edit Kriteria</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="javascript:void(0);">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('criterias.index') }}">Kriteria</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Pesan Error --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan.</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Form Edit Kriteria --}}
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-1">Form Edit Kriteria</h4>
            <p class="text-muted mb-0">
                Perbarui informasi kriteria.
            </p>
        </div>

        <div class="card-body">

            <form action="{{ route('criterias.update', $criteria->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-lg-6">

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Kriteria <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $criteria->name) }}" placeholder="Masukkan nama kriteria" autofocus>

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="{{ route('criterias.index') }}" class="btn btn-light">
                        <iconify-icon icon="solar:arrow-left-linear" class="align-middle fs-18 me-1"></iconify-icon>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <iconify-icon icon="solar:diskette-bold" class="align-middle fs-18 me-1"></iconify-icon>
                        Update Kriteria
                    </button>

                </div>

            </form>

        </div>
    </div>

@endsection