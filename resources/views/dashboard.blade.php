@extends('layouts.larkon')

@section('title', 'Dashboard Utama')

@section('content')

    {{-- Judul Halaman --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Dashboard</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Konten Dashboard --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md bg-primary-subtle rounded">
                            <iconify-icon icon="solar:home-2-bold" class="fs-2 text-primary avatar-title">
                            </iconify-icon>
                        </div>

                        <div>
                            <h4 class="mb-1">Selamat Datang!</h4>
                            <p class="text-muted mb-0">
                                Anda berhasil login ke sistem.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection