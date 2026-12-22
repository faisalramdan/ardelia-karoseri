@extends('layouts.larkon')

@section('title', 'Role Management')

@section('content')
    @php
        $actor = auth()->user();
        $actorIsSuper = $actor->hasRole('Super Admin', 'web');
        $actorPermissions = $actor->getAllPermissions()->where('guard_name', 'web')->pluck('name')->all();
    @endphp
    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-1">Role Management</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">Pengaturan</li>
                    <li class="breadcrumb-item active">Roles</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Alert --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <iconify-icon icon="solar:check-circle-bold" class="me-1"></iconify-icon>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <iconify-icon icon="solar:danger-triangle-bold" class="me-1"></iconify-icon>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    {{-- Role Table --}}

    <div class="card">

        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="card-title mb-1">Daftar Role</h4>
                <p class="text-muted mb-0">
                    Kelola Role dan hak akses pengguna.
                </p>
            </div>

            @can('roles.create')
                <a href="{{ route('roles.create') }}" class="btn btn-primary">
                    <iconify-icon icon="solar:add-circle-bold" class="me-1"></iconify-icon>
                    Tambah Role
                </a>
            @endcan
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover table-centered align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th>Nama Role</th>
                            <th width="150">Jumlah User</th>
                            <th width="160">Permission</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($roles as $index => $role)
                            @php
                            $protectedRole = $role->name === 'Super Admin';
                            $canManageRole = $role->guard_name === 'web' && ($actorIsSuper || (!$protectedRole && empty(array_diff($role->permissions->where('guard_name', 'web')->pluck('name')->all(), $actorPermissions))));
                            @endphp
                            <tr>
                                <td>
                                    {{ $roles->firstItem() + $index }}
                                </td>

                                <td>
                                    <h5 class="mb-0 fs-14">
                                        {{ $role->name }}
                                    </h5>

                                    @if ($role->name === 'Super Admin')
                                        <span class="badge bg-success-subtle text-success mt-1">
                                            Protected Role
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-info-subtle text-info">
                                        {{ $role->users_count }} User
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-primary-subtle text-primary">
                                        {{ $role->permissions_count ?? $role->permissions->count() }}
                                        Permission
                                    </span>
                                </td>
                                {{-- Created By --}}
                                <td>
                                    @if ($role->creator)
                                        <div class="fw-medium text-dark">
                                            {{ $role->creator->name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $role->created_at?->format('d/m/Y H:i:s') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Updated By --}}
                                <td>
                                    @if ($role->updater)
                                        <div class="fw-medium text-dark">
                                            {{ $role->updater->name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $role->updated_at?->format('d/m/Y H:i:s') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2 justify-content-center">

                                        @if ($actor->can('roles.detail') && (!$protectedRole || $actorIsSuper))
                                            <a href="{{ route('roles.show', $role->id) }}" class="btn btn-soft-info btn-sm"
                                                title="Detail">
                                                <iconify-icon icon="solar:eye-broken" class="align-middle fs-18">
                                                </iconify-icon>
                                            </a>
                                        @endif

                                        @if ($actor->can('roles.edit') && $canManageRole)
                                            <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-soft-primary btn-sm"
                                                title="Edit">
                                                <iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18">
                                                </iconify-icon>
                                            </a>
                                        @endif

                                        @if ($actor->can('roles.delete') && $canManageRole && !$protectedRole && !$role->users_count)
                                            <form action="{{ route('roles.destroy', $role->id) }}" method="POST"
                                                class="delete-role-form" data-name="{{ $role->name }}">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button" class="btn btn-soft-danger btn-sm delete-role" title="Hapus">
                                                    <iconify-icon icon="solar:trash-bin-minimalistic-2-broken"
                                                        class="align-middle fs-18">
                                                    </iconify-icon>
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    Belum ada Role.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $roles->links() }}
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            document.querySelectorAll('.delete-role').forEach(function (button) {

                button.addEventListener('click', function () {

                    const form = this.closest('.delete-role-form');
                    const roleName = form.dataset.name;

                    if (typeof Swal === 'undefined') {
                        if (window.confirm('Hapus Role "' + roleName + '"?')) form.submit();
                        return;
                    }

                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: 'Role "' + roleName + '" akan dihapus.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });

                });

            });

        });
    </script>
@endpush