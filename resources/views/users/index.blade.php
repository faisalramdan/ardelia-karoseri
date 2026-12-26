@extends('layouts.larkon')

@section('title', 'User Management')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">User Management</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="javascript:void(0);">Pengaturan</a>
                    </li>
                    <li class="breadcrumb-item active">Users</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Pesan Sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <iconify-icon icon="solar:check-circle-bold" class="fs-20 align-middle me-1"></iconify-icon>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Pesan Error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <iconify-icon icon="solar:danger-circle-bold" class="fs-20 align-middle me-1"></iconify-icon>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Tabel User --}}
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="card-title mb-1">Daftar User</h4>
                <p class="text-muted mb-0">
                    Kelola pengguna dan hak akses sistem.
                </p>
            </div>

            @can('users.create')
                <a href="{{ route('users.create') }}" class="btn btn-primary">
                    <iconify-icon icon="solar:user-plus-bold" class="fs-18 align-middle me-1"></iconify-icon>
                    Tambah User
                </a>
            @endcan
        </div>

        <div class="card-body">
            {{-- Filter dan Pencarian --}}
            <form action="{{ route('users.index') }}" method="GET" class="mb-4">
                <div class="row g-2 align-items-end">

                    {{-- Pencarian --}}
                    <div class="col-md-5">
                        <label class="form-label">Pencarian User</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <iconify-icon icon="solar:magnifer-linear"></iconify-icon>
                            </span>
                            <input type="text" name="search" class="form-control" placeholder="Cari nama atau email..."
                                value="{{ request('search') }}">
                        </div>
                    </div>

                    {{-- Filter Role --}}
                    <div class="col-md-4">
                        <label class="form-label">Filter Role</label>
                        <select name="role" class="form-select">
                            <option value="">Semua Role</option>

                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ request('role') == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol --}}
                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <iconify-icon icon="solar:filter-bold" class="me-1"></iconify-icon>
                                Filter
                            </button>

                            <a href="{{ route('users.index') }}" class="btn btn-light">
                                <iconify-icon icon="solar:refresh-linear" class="me-1"></iconify-icon>
                                Reset
                            </a>
                        </div>
                    </div>

                </div>
            </form>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-hover table-centered align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No.</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th style="width: 170px;">Last Login</th>
                            <th style="width: 150px;">Terdaftar</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    {{ $users->firstItem() + $loop->index }}
                                </td>

                                {{-- User --}}
                                <td>
                                    <div class="d-flex align-items-center">

                                        <div class="avatar-sm me-2">
                                            @if ($user->profile_photo)
                                                <button type="button" class="btn p-0 border-0 rounded-circle" data-bs-toggle="modal"
                                                    data-bs-target="#photoModal"
                                                    data-photo="{{ asset('storage/' . $user->profile_photo) }}"
                                                    data-name="{{ $user->name }}" title="Lihat foto">
                                                    <img src="{{ asset('storage/' . $user->profile_photo) }}"
                                                        alt="{{ $user->name }}" class="rounded-circle avatar-sm"
                                                        style="object-fit: cover; cursor: zoom-in;">
                                                </button>
                                            @else
                                                <span class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </span>
                                            @endif
                                        </div>

                                        <div>
                                            <span class="fw-medium text-dark">
                                                {{ $user->name }}
                                            </span>
                                        </div>

                                    </div>
                                </td>

                                {{-- Email --}}
                                <td>
                                    {{ $user->email }}
                                </td>

                                {{-- Role --}}
                                <td>
                                    @forelse ($user->roles as $role)
                                        <span class="badge bg-light text-dark border">
                                            {{ $role->name }}
                                        </span>
                                    @empty
                                        <span class="text-muted">Belum ada Role</span>
                                    @endforelse
                                </td>
                                {{-- Last Login --}}
                                <td>
                                    @if ($user->lastLogin && $user->lastLogin->login_at)
                                        <div class="d-flex flex-column">
                                            <span class="fw-medium text-dark">
                                                {{ $user->lastLogin->login_at->format('d M Y') }}
                                            </span>
                                            <small class="text-muted">
                                                <iconify-icon icon="solar:clock-circle-linear"
                                                    class="align-middle me-1"></iconify-icon>
                                                {{ $user->lastLogin->login_at->format('H:i') }}
                                            </small>
                                        </div>
                                    @else
                                        <span class="badge bg-light text-muted border">
                                            Belum Pernah Login
                                        </span>
                                    @endif
                                </td>

                                {{-- Tanggal Terdaftar --}}
                                <td>
                                    {{ $user->created_at?->format('d M Y') ?? '-' }}
                                </td>
                                {{-- Created By --}}
                                <td>
                                    @if ($user->creator)
                                        <div class="fw-medium text-dark">
                                            {{ $user->creator->name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $user->created_at?->format('d/m/Y') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Updated By --}}
                                <td>
                                    @if ($user->updater)
                                        <div class="fw-medium text-dark">
                                            {{ $user->updater->name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $user->updated_at?->format('d/m/Y') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Action --}}
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">

                                        {{-- Detail --}}
                                        @can('users.detail')
                                            <a href="{{ route('users.show', $user->id) }}" class="btn btn-soft-info btn-sm"
                                                title="Detail User">
                                                <iconify-icon icon="solar:eye-broken" class="align-middle fs-18">
                                                </iconify-icon>
                                            </a>
                                        @endcan

                                        {{-- Edit --}}
                                        @can('users.edit')
                                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-soft-primary btn-sm"
                                                title="Edit User">
                                                <iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18">
                                                </iconify-icon>
                                            </a>
                                        @endcan

                                        {{-- Hapus --}}
                                        @can('users.delete')
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                                class="d-inline delete-user-form" data-name="{{ $user->name }}">

                                                @csrf
                                                @method('DELETE')

                                                <button type="button" class="btn btn-soft-danger btn-sm delete-user"
                                                    title="Hapus User">
                                                    <iconify-icon icon="solar:trash-bin-minimalistic-2-broken"
                                                        class="align-middle fs-18">
                                                    </iconify-icon>
                                                </button>

                                            </form>
                                        @endcan

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <iconify-icon icon="solar:users-group-rounded-linear" class="fs-40 text-muted">
                                    </iconify-icon>

                                    <h5 class="mt-2">Belum Ada Data User</h5>

                                    <p class="text-muted mb-0">
                                        Silakan tambahkan user terlebih dahulu.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $users->links() }}
            </div>

        </div>
    </div>
    {{-- Modal Foto Profil --}}
    <div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="photoModalLabel">Foto Profil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" alt="" id="photoModalImage" class="img-fluid rounded" style="max-height: 75vh;">
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('photoModal').addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            const image = document.getElementById('photoModalImage');

            image.src = trigger.dataset.photo;
            image.alt = trigger.dataset.name;
            document.getElementById('photoModalLabel').textContent = trigger.dataset.name;
        });
        document.addEventListener("DOMContentLoaded", function () {

            document.addEventListener("click", function (event) {

                const button = event.target.closest(".delete-user");

                if (!button) return;

                const form = button.closest(".delete-user-form");

                if (!form) return;

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'User "' + form.dataset.name + '" akan dihapus!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                        cancelButton: 'btn btn-danger w-xs mt-2'
                    },
                    showCloseButton: false
                }).then(function (result) {

                    if (result.isConfirmed) {
                        form.submit();
                    }

                });

            });

        });
    </script>
@endpush