@extends('layouts.larkon')

@section('title', 'Detail User')

@section('content')

    <div class="row">
        <div class="col-xl-8 col-lg-10 mx-auto">

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-1">Detail User</h4>
                        <p class="text-muted mb-0">
                            Informasi lengkap pengguna sistem.
                        </p>
                    </div>

                    <a href="{{ route('users.index') }}" class="btn btn-light">
                        <iconify-icon icon="solar:arrow-left-linear" class="me-1"></iconify-icon>
                        Kembali
                    </a>
                </div>

                <div class="card-body">

                    <div class="text-center mb-4">
                        @if($user->profile_photo)
                            <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}"
                                class="rounded-circle avatar-xl" style="width: 100px; height: 100px; object-fit: cover;">
                        @else
                            <div class="avatar-xl mx-auto">
                                <span class="avatar-title bg-primary-subtle text-primary rounded-circle"
                                    style="width: 100px; height: 100px; font-size: 36px;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </span>
                            </div>
                        @endif

                        <h4 class="mt-3 mb-1">{{ $user->name }}</h4>
                        <p class="text-muted">{{ $user->email }}</p>

                        @forelse($user->roles as $role)
                            <span class="badge bg-primary-subtle text-primary">
                                {{ $role->name }}
                            </span>
                        @empty
                            <span class="badge bg-secondary-subtle text-secondary">
                                Belum ada Role
                            </span>
                        @endforelse
                    </div>

                    <hr>

                    <h5 class="mb-3">Informasi Pengguna</h5>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Nama Lengkap</div>
                        <div class="col-md-8 fw-medium">{{ $user->name }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Email</div>
                        <div class="col-md-8 fw-medium">{{ $user->email }}</div>
                    </div>



                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Tanggal Terdaftar</div>
                        <div class="col-md-8 fw-medium">
                            {{ $user->created_at?->format('d M Y H:i') }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Terakhir Diperbarui</div>
                        <div class="col-md-8 fw-medium">
                            {{ $user->updated_at?->format('d M Y H:i') }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Created By</div>
                        <div class="col-md-8 fw-medium">
                            @if ($user->creator)
                                {{ $user->creator->name }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Updated By</div>
                        <div class="col-md-8 fw-medium">
                            @if ($user->updater)
                                {{ $user->updater->name }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-end">
                        @can('users.edit')
                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary">
                                <iconify-icon icon="solar:pen-2-broken" class="me-1"></iconify-icon>
                                Edit User
                            </a>
                        @endcan
                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection