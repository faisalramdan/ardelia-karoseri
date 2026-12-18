@extends('layouts.larkon')

@section('title', 'Master Project')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-1">Master Project</h4>

                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Master Project
                    </li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Alert Success --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Alert Error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">

            <div class="card">

                {{-- Card Header --}}
                <div class="card-header d-flex justify-content-between align-items-center">

                    <div>
                        <h4 class="card-title mb-1">
                            Daftar Project
                        </h4>

                        <p class="text-muted mb-0">
                            Mengelola referensi jenis proyek atau pekerjaan
                            karoseri yang digunakan dalam transaksi Job Order.
                        </p>
                    </div>

                    @can('projects.create')
                        <a href="{{ route('projects.create') }}"
                            class="btn btn-primary">

                            <iconify-icon
                                icon="solar:add-circle-bold"
                                class="align-middle me-1">
                            </iconify-icon>

                            Tambah Project
                        </a>
                    @endcan

                </div>

                {{-- Card Body --}}
                <div class="card-body">

                    {{-- Filter dan Search --}}
                    <form action="{{ route('projects.index') }}"
                        method="GET"
                        class="mb-3">

                        <div class="d-flex flex-wrap align-items-center gap-2">

                            {{-- Filter Jenis Project --}}
                            <select name="project_type"
                                class="form-select"
                                style="width: 200px;">

                                <option value="">
                                    Semua Jenis Project
                                </option>

                                @foreach ($projectTypes as $value => $label)

                                    <option value="{{ $value }}"
                                        @selected(request('project_type') === $value)>

                                        {{ $label }}

                                    </option>

                                @endforeach

                            </select>

                            {{-- Filter Status --}}
                            <select name="status"
                                class="form-select"
                                style="width: 180px;">

                                <option value="">
                                    Semua Status
                                </option>

                                <option value="1"
                                    {{ request('status') === '1' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="0"
                                    {{ request('status') === '0' ? 'selected' : '' }}>
                                    Tidak Aktif
                                </option>

                            </select>

                            {{-- Search --}}
                            <input type="text"
                                name="search"
                                class="form-control"
                                style="width: 300px; max-width: 100%;"
                                placeholder="Cari kode atau nama Project..."
                                value="{{ request('search') }}">

                            {{-- Tombol Cari --}}
                            <button type="submit"
                                class="btn btn-dark">

                                <iconify-icon
                                    icon="solar:magnifer-bold"
                                    class="align-middle me-1">
                                </iconify-icon>

                                Cari
                            </button>

                            {{-- Tombol Reset --}}
                                @if (
                                    request()->filled('search') ||
                                    request()->filled('status') ||
                                    request()->filled('project_type')
                                )

                                <a href="{{ route('projects.index') }}"
                                    class="btn btn-light">

                                    <iconify-icon
                                        icon="solar:restart-bold"
                                        class="align-middle me-1">
                                    </iconify-icon>

                                    Reset
                                </a>

                            @endif

                        </div>

                    </form>

                    {{-- Table --}}
                    <div class="table-responsive">

                        <table class="table table-hover table-centered align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">No.</th>
                                    <th>Kode Project</th>
                                    <th>Jenis Project</th>
                                    <th>Nama Project</th>
                                    <th>Status</th>
                                    <th>Created By</th>
                                    <th>Updated By</th>
                                    <th class="text-center" style="width: 130px;">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($projects as $project)

                                    <tr>

                                        {{-- Nomor --}}
                                        <td>
                                            {{ $projects->firstItem() + $loop->index }}
                                        </td>

                                        {{-- Kode Project --}}
                                        <td>
                                            <span class="fw-medium text-dark">
                                                {{ $project->project_code }}
                                            </span>
                                        </td>
                                        {{-- Jenis Project --}}
                                        <td>

                                            @php
                                                $typeClass = match ($project->project_type) {
                                                    'production' => 'bg-success-subtle text-success',
                                                    'service' => 'bg-info-subtle text-info',
                                                    'internal_service' => 'bg-warning-subtle text-warning',
                                                    default => 'bg-secondary-subtle text-secondary',
                                                };
                                            @endphp

                                            <span class="badge {{ $typeClass }}">
                                                {{ $project->project_type_label }}
                                            </span>

                                        </td>

                                        {{-- Nama Project --}}
                                        <td>
                                            <span class="fw-medium text-dark">
                                                {{ $project->project_name }}
                                            </span>
                                        </td>

                                        {{-- Status --}}
                                        <td>

                                            @if ($project->status)

                                                <span class="badge bg-success-subtle text-success">
                                                    Aktif
                                                </span>

                                            @else

                                                <span class="badge bg-danger-subtle text-danger">
                                                    Tidak Aktif
                                                </span>

                                            @endif

                                        </td>

                                        {{-- Created By --}}
                                        <td>
                                            <div class="fw-medium">
                                                {{ $project->creator?->name ?? '-' }}
                                            </div>

                                            <small class="text-muted">
                                                {{ $project->created_at?->format('d/m/Y') ?? '-' }}
                                            </small>
                                        </td>

                                        {{-- Updated By --}}
                                        <td>
                                            <div class="fw-medium">
                                                {{ $project->updater?->name ?? '-' }}
                                            </div>

                                            <small class="text-muted">
                                                {{ $project->updated_at?->format('d/m/Y') ?? '-' }}
                                            </small>
                                        </td>

                                        {{-- Action --}}
                                        <td>

                                            <div class="d-flex justify-content-center gap-1">

                                                {{-- Detail --}}
                                                @can('projects.detail')

                                                    <a href="{{ route('projects.show', $project) }}"
                                                        class="btn btn-soft-info btn-sm"
                                                        title="Detail Project">

                                                        <iconify-icon
                                                            icon="solar:eye-broken"
                                                            class="align-middle fs-18">
                                                        </iconify-icon>

                                                    </a>

                                                @endcan

                                                {{-- Edit --}}
                                                @can('projects.edit')

                                                    <a href="{{ route('projects.edit', $project) }}"
                                                        class="btn btn-soft-primary btn-sm"
                                                        title="Edit Project">

                                                        <iconify-icon
                                                            icon="solar:pen-2-broken"
                                                            class="align-middle fs-18">
                                                        </iconify-icon>

                                                    </a>

                                                @endcan

                                                @if ($project->status)

                                                    {{-- Nonaktifkan --}}
                                                    @can('projects.delete')

                                                        <form action="{{ route('projects.destroy', $project) }}"
                                                            method="POST"
                                                            class="project-status-form d-inline">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="button"
                                                                class="btn btn-soft-danger btn-sm project-status-button"
                                                                data-action="deactivate"
                                                                title="Nonaktifkan Project">

                                                                <iconify-icon
                                                                    icon="solar:close-circle-bold"
                                                                    class="align-middle fs-18">
                                                                </iconify-icon>

                                                            </button>

                                                        </form>

                                                    @endcan

                                                @else

                                                    {{-- Aktifkan --}}
                                                    @can('projects.edit')

                                                        <form action="{{ route('projects.activate', $project) }}"
                                                            method="POST"
                                                            class="project-status-form d-inline">

                                                            @csrf
                                                            @method('PATCH')

                                                            <button type="button"
                                                                class="btn btn-soft-success btn-sm project-status-button"
                                                                data-action="activate"
                                                                title="Aktifkan Project">

                                                                <iconify-icon
                                                                    icon="solar:check-circle-bold"
                                                                    class="align-middle fs-18">
                                                                </iconify-icon>

                                                            </button>

                                                        </form>

                                                    @endcan

                                                @endif

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8"
                                            class="text-center text-muted py-4">

                                            <iconify-icon
                                                icon="solar:folder-open-bold-duotone"
                                                class="fs-32 mb-2">
                                            </iconify-icon>

                                            <div>
                                                Data Project tidak ditemukan.
                                            </div>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- Pagination --}}
                    <div class="mt-3">
                        {{ $projects->links() }}
                    </div>

                </div>

            </div>

        </div>
    </div>

@endsection

@push('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            document.addEventListener('click', function (event) {

                const button = event.target.closest(
                    '.project-status-button'
                );

                if (!button) return;

                const form = button.closest(
                    '.project-status-form'
                );

                if (!form) return;

                const isActivate = button.dataset.action === 'activate';

                const title = isActivate
                    ? 'Aktifkan Project?'
                    : 'Nonaktifkan Project?';

                const text = isActivate
                    ? 'Project ini dapat digunakan kembali dalam transaksi Job Order.'
                    : 'Project ini tidak dapat digunakan untuk transaksi Job Order baru.';

                const confirmText = isActivate
                    ? 'Ya, Aktifkan'
                    : 'Ya, Nonaktifkan';

                // Fallback apabila SweetAlert belum tersedia
                if (typeof Swal === 'undefined') {

                    if (window.confirm(title + '\n\n' + text)) {
                        form.submit();
                    }

                    return;
                }

                Swal.fire({
                    title: title,
                    text: text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: confirmText,
                    cancelButtonText: 'Batal',
                    confirmButtonColor: isActivate
                        ? '#198754'
                        : '#d33',
                }).then((result) => {

                    if (result.isConfirmed) {
                        form.submit();
                    }

                });

            });

        });
    </script>

@endpush