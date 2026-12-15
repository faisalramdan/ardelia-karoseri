@extends('layouts.larkon')

@section('title', 'Master PIC')

@section('content')
    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Master PIC</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">PIC</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Pesan Sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <iconify-icon icon="solar:check-circle-bold" class="fs-20 align-middle me-1"></iconify-icon>

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pesan Error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validation Error --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan.</strong>

            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tabel PIC --}}
    <div class="card">

        {{-- Card Header --}}
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="card-title mb-1">Daftar PIC</h4>
                <p class="text-muted mb-0">
                    Kelola data Person in Charge (PIC), kontak, dan informasi alamat.
                </p>
            </div>

            @can('pics.create')
                <a href="{{ route('pics.create') }}" class="btn btn-primary">
                    <iconify-icon icon="solar:add-circle-bold" class="fs-18 align-middle me-1"></iconify-icon>
                    Tambah PIC
                </a>
            @endcan
        </div>

        <div class="card-body">

            {{-- Pencarian --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

                <form method="GET" action="{{ route('pics.index') }}" class="d-flex flex-wrap align-items-center gap-2">

                    {{-- Filter Status --}}
                    <select name="status" class="form-select" style="width: 180px;">
                        <option value="">Semua Status</option>

                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>

                    {{-- Search --}}
                    <div>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Cari kode, nama, atau telepon PIC...">
                    </div>

                    {{-- Tombol Cari --}}
                    <button type="submit" class="btn btn-dark">
                        <iconify-icon icon="solar:magnifer-bold" class="fs-18 align-middle me-1"></iconify-icon>
                        Cari
                    </button>

                    {{-- Tombol Reset --}}
                    @if (request()->hasAny(['search', 'status']))
                        <a href="{{ route('pics.index') }}" class="btn btn-light">
                            Reset
                        </a>
                    @endif

                </form>
            </div>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-hover table-centered align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No.</th>
                            <th>Kode PIC</th>
                            <th>Nama PIC</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($pics as $pic)

                            <tr>

                                {{-- Nomor --}}
                                <td>
                                    {{ $pics->firstItem() + $loop->index }}
                                </td>

                                {{-- Kode PIC --}}
                                <td>
                                    <span class="fw-semibold text-primary">
                                        {{ $pic->pic_code }}
                                    </span>
                                </td>

                                {{-- Nama PIC --}}
                                <td>
                                    <span class="fw-medium text-dark">
                                        {{ $pic->pic_name }}
                                    </span>
                                </td>

                                {{-- Telepon --}}
                                <td>
                                    {{ $pic->phone ?? '-' }}
                                </td>

                                {{-- Email --}}
                                <td>
                                    {{ $pic->email ?? '-' }}
                                </td>

                                {{-- Status --}}
                                <td>
                                    @if ($pic->status)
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
                                    @if ($pic->creator)
                                        <div class="fw-medium text-dark">
                                            {{ $pic->creator->name }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $pic->created_at?->format('d/m/Y') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Updated By --}}
                                <td>
                                    @if ($pic->updater)
                                        <div class="fw-medium text-dark">
                                            {{ $pic->updater->name }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $pic->updated_at?->format('d/m/Y') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">

                                        {{-- Detail --}}
                                        @can('pics.detail')
                                            <a href="{{ route('pics.show', $pic->id) }}" class="btn btn-soft-info btn-sm"
                                                title="Detail PIC">

                                                <iconify-icon icon="solar:eye-broken" class="align-middle fs-18"></iconify-icon>
                                            </a>
                                        @endcan

                                        {{-- Edit --}}
                                        @can('pics.edit')
                                            <a href="{{ route('pics.edit', $pic->id) }}" class="btn btn-soft-primary btn-sm"
                                                title="Edit PIC">

                                                <iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon>
                                            </a>
                                        @endcan

                                        {{-- Nonaktifkan --}}
                                        @can('pics.delete')
                                            @if ($pic->status)
                                                <form action="{{ route('pics.destroy', $pic->id) }}" method="POST"
                                                    class="d-inline pic-status-form">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="button" class="btn btn-sm btn-soft-danger pic-status-button"
                                                        data-action="deactivate" title="Nonaktifkan PIC">

                                                        <iconify-icon icon="solar:user-cross-bold">
                                                        </iconify-icon>

                                                    </button>
                                                </form>
                                            @endif
                                        @endcan

                                        {{-- Aktifkan Kembali --}}
                                        @can('pics.edit')
                                            @if (!$pic->status)
                                                <form action="{{ route('pics.activate', $pic->id) }}" method="POST"
                                                    class="d-inline pic-status-form">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="button" class="btn btn-sm btn-soft-success pic-status-button"
                                                        data-action="activate" title="Aktifkan PIC">

                                                        <iconify-icon icon="solar:user-check-bold">
                                                        </iconify-icon>

                                                    </button>
                                                </form>
                                            @endif
                                        @endcan

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-5">

                                    <iconify-icon icon="solar:users-group-rounded-linear"
                                        class="fs-40 text-muted"></iconify-icon>

                                    <h5 class="mt-2">Belum Ada Data PIC</h5>

                                    <p class="text-muted mb-0">
                                        @if (request('search') || (request('status') !== null && request('status') !== ''))
                                            Tidak ditemukan PIC yang cocok dengan pencarian Anda.
                                        @else
                                            Silakan tambahkan data PIC terlebih dahulu.
                                        @endif
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            {{ $pics->links() }}

        </div>
    </div>
@endsection


@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            document.addEventListener("click", function (event) {

                const button = event.target.closest(".pic-status-button");

                if (!button) return;

                event.preventDefault();

                const form = button.closest(".pic-status-form");

                if (!form) return;

                const isDeactivate = button.dataset.action === 'deactivate';

                const title = isDeactivate
                    ? 'Nonaktifkan PIC?'
                    : 'Aktifkan PIC?';

                const message = isDeactivate
                    ? 'PIC ini tidak akan bisa digunakan untuk transaksi baru.'
                    : 'PIC ini dapat digunakan kembali untuk transaksi baru.';

                if (typeof Swal === 'undefined') {
                    if (window.confirm(title + '\n' + message)) {
                        form.submit();
                    }

                    return;
                }

                Swal.fire({
                    title: title,
                    text: message,
                    icon: isDeactivate ? 'warning' : 'question',
                    showCancelButton: true,
                    confirmButtonText: isDeactivate
                        ? 'Ya, Nonaktifkan'
                        : 'Ya, Aktifkan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: isDeactivate
                        ? '#d33'
                        : '#198754',
                }).then((result) => {

                    if (result.isConfirmed) {
                        form.submit();
                    }

                });

            });

        });
    </script>
@endpush