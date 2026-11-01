@extends('layouts.larkon')

@section('title', 'My Profile')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">My Profile</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Profile</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Success Message --}}
    @if (session('photo-updated'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('photo-updated') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('status') === 'password-updated')
        <div class="alert alert-success alert-dismissible fade show">
            Password berhasil diperbarui.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">

        {{-- Profile Information --}}
        <div class="col-xl-4 col-lg-5">
            <div class="card">
                <div class="card-body text-center">

                    <h4 class="card-title mb-4">Foto Profil</h4>


                    @php
                        $hasPhoto = !empty($user->profile_photo);

                        // Membuat inisial maksimal 2 huruf
                        $nameParts = explode(' ', trim($user->name ?? 'User'));
                        $initials = '';

                        foreach ($nameParts as $part) {
                            if (!empty($part)) {
                                $initials .= strtoupper(substr($part, 0, 1));
                            }
                        }

                        $initials = substr($initials, 0, 2);
                    @endphp

                    {{-- Foto Profil atau Inisial --}}
                    @if ($hasPhoto)
                        <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}"
                            class="rounded-circle object-fit-cover shadow-sm mb-3" style="width: 120px; height: 120px;">
                    @else
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm mx-auto mb-3"
                            style="width: 120px; height: 120px; font-size: 36px; font-weight: 600;">
                            {{ $initials }}
                        </div>
                    @endif


                    <h5 class="mb-1">{{ $user->name }}</h5>
                    <p class="text-muted mb-3">{{ $user->email }}</p>

                    {{-- Role User --}}
                    <div class="mb-3">
                        <label class="form-label text-muted mb-2">
                            Role / Jabatan
                        </label>

                        <div class="d-flex flex-wrap justify-content-center gap-2">

                            @forelse($user->roles as $role)
                                <span class="badge bg-primary-subtle text-primary px-3 py-2">
                                    <i class="ti ti-shield-check me-1"></i>
                                    {{ $role->name }}
                                </span>
                            @empty
                                <span class="badge bg-light text-muted px-3 py-2">
                                    Belum memiliki Role
                                </span>
                            @endforelse

                        </div>
                    </div>

                    <hr>

                    <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3 text-start">
                            <label for="profile_photo" class="form-label">
                                Pilih Foto Baru
                            </label>

                            <input type="file" id="profile_photo" name="profile_photo" class="form-control"
                                accept="image/jpeg,image/png,image/webp" required>

                            <small class="text-muted">
                                Format JPG, PNG, WEBP. Maksimal 2 MB.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <iconify-icon icon="solar:camera-bold" class="me-1"></iconify-icon>
                            Upload Foto
                        </button>
                    </form>

                    <hr>

                    <div class="text-start">
                        <label class="form-label text-muted">Email</label>
                        <div class="form-control bg-light">
                            {{ $user->email }}
                        </div>
                    </div>

                    <div class="text-start mt-3">
                        <label class="form-label text-muted">Role yang Digunakan</label>

                        <div class="form-control bg-light" style="height: auto; min-height: 42px;">
                            @forelse($user->roles as $role)
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <i class="ti ti-shield-check text-primary"></i>
                                    <span>{{ $role->name }}</span>
                                </div>
                            @empty
                                <span class="text-muted">Belum memiliki Role</span>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Change Password --}}
        <div class="col-xl-8 col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-1">Ganti Password</h4>
                    <p class="text-muted mb-0">
                        Gunakan password lama untuk mengatur password baru.
                    </p>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">
                                Password Lama
                            </label>

                            <input type="password" id="current_password" name="current_password"
                                class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                placeholder="Masukkan password lama" autocomplete="current-password" required>

                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Password Baru
                            </label>

                            <input type="password" id="password" name="password"
                                class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                placeholder="Masukkan password baru" autocomplete="new-password" required>

                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                Konfirmasi Password Baru
                            </label>

                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control" placeholder="Ulangi password baru" autocomplete="new-password"
                                required>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <iconify-icon icon="solar:lock-password-bold" class="me-1"></iconify-icon>
                                Perbarui Password
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>

@endsection