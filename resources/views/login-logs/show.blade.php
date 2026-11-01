@extends('layouts.larkon')

@section('title', 'Detail Login Logs')

@section('content')

    <div class="container-fluid">

        {{-- Page Title --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-1">Detail Login Logs</h4>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('login-logs.index') }}">Login Logs</a>
                            </li>
                            <li class="breadcrumb-item active">Detail</li>
                        </ol>
                    </div>

                    <a href="{{ route('login-logs.index') }}" class="btn btn-light">
                        <i class="bx bx-arrow-back me-1"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        {{-- Status --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">

                            <div>
                                <h5 class="mb-1">Informasi Login</h5>
                                <p class="text-muted mb-0">
                                    Detail riwayat aktivitas login user.
                                </p>
                            </div>

                            <div>
                                @if($loginLog->status == 'success')
                                    <span class="badge bg-success-subtle text-success fs-6">
                                        <i class="bx bx-check-circle me-1"></i>
                                        Login Berhasil
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger fs-6">
                                        <i class="bx bx-x-circle me-1"></i>
                                        Login Gagal
                                    </span>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            {{-- User Information --}}
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-user me-1"></i>
                            Informasi User
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label class="text-muted">Nama User</label>
                            <h6 class="mb-0">
                                {{ $loginLog->user?->name ?? 'User Tidak Dikenal' }}
                            </h6>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="text-muted">Email</label>
                            <h6 class="mb-0">
                                {{ $loginLog->email ?? '-' }}
                            </h6>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="text-muted">User ID</label>
                            <h6 class="mb-0">
                                {{ $loginLog->user_id ?? '-' }}
                            </h6>
                        </div>

                        <hr>

                        <div>
                            <label class="text-muted">Status Login</label>
                            <div>
                                @if($loginLog->status == 'success')
                                    <span class="badge bg-success-subtle text-success">
                                        Success
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">
                                        Failed
                                    </span>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Login Information --}}
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-time me-1"></i>
                            Informasi Waktu
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label class="text-muted">Waktu Login</label>
                            <h6 class="mb-0">
                                {{ $loginLog->login_at?->format('d F Y, H:i:s') ?? '-' }}
                            </h6>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="text-muted">Waktu Logout</label>
                            <h6 class="mb-0">
                                {{ $loginLog->logout_at?->format('d F Y, H:i:s') ?? 'Belum Logout' }}
                            </h6>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="text-muted">Durasi Login</label>
                            <h6 class="mb-0">
                                @if($loginLog->status == 'success' && $loginLog->login_at && $loginLog->logout_at)
                                    {{ $loginLog->login_at->diffForHumans($loginLog->logout_at, true) }}
                                @elseif($loginLog->status == 'success')
                                    Masih dalam sesi login
                                @else
                                    -
                                @endif
                            </h6>
                        </div>

                        <hr>

                        <div>
                            <label class="text-muted">Tanggal Pencatatan</label>
                            <h6 class="mb-0">
                                {{ $loginLog->created_at?->format('d F Y, H:i:s') ?? '-' }}
                            </h6>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Device Information --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-desktop me-1"></i>
                            Informasi Perangkat
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-4 mb-3">
                                <label class="text-muted">IP Address</label>
                                <h6 class="mb-0">
                                    {{ $loginLog->ip_address ?? '-' }}
                                </h6>
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="text-muted">Browser / User Agent</label>
                                <div class="bg-light rounded p-3">
                                    <small class="text-break">
                                        {{ $loginLog->user_agent ?? 'Informasi tidak tersedia' }}
                                    </small>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>

@endsection