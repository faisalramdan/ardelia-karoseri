@extends('layouts.larkon')

@section('title', 'Master Satuan')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Master Satuan</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="javascript:void(0);">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Satuan</li>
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

    {{-- Pesan Validasi --}}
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

    {{-- Tabel Satuan --}}
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="card-title mb-1">Daftar Satuan</h4>
                <p class="text-muted mb-0">
                    Kelola data satuan yang digunakan pada Master Barang.
                </p>
            </div>

            @can('units.create')
                <a href="{{ route('units.create') }}" class="btn btn-primary">
                    <iconify-icon icon="solar:add-circle-bold" class="fs-18 align-middle me-1"></iconify-icon>
                    Tambah Satuan
                </a>
            @endcan
        </div>

        <div class="card-body">

            {{-- Pencarian --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

                <form method="GET" action="{{ route('units.index') }}" class="d-flex flex-wrap align-items-center gap-2">

                    <div>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Cari nama satuan...">
                    </div>

                    <button type="submit" class="btn btn-dark">
                        <iconify-icon icon="solar:magnifer-bold" class="fs-18 align-middle me-1"></iconify-icon>
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('units.index') }}" class="btn btn-light">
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
                            <th>Nama Satuan</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($units as $unit)
                            <tr>
                                <td>
                                    {{ $units->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-medium text-dark">
                                        {{ $unit->name }}
                                    </span>
                                </td>
                                {{-- Created By --}}
                                <td>
                                    @if ($unit->creator)
                                        <div class="fw-medium text-dark">
                                            {{ $unit->creator->name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $unit->created_at?->format('d/m/Y') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Updated By --}}
                                <td>
                                    @if ($unit->updater)
                                        <div class="fw-medium text-dark">
                                            {{ $unit->updater->name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $unit->updated_at?->format('d/m/Y') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2 justify-content-center">

                                        {{-- Edit --}}
                                        @can('units.edit')
                                            <a href="{{ route('units.edit', $unit->id) }}" class="btn btn-soft-primary btn-sm"
                                                title="Edit Satuan">
                                                <iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon>
                                            </a>
                                        @endcan

                                        {{-- Hapus --}}
                                        @can('units.delete')
                                            <form action="{{ route('units.destroy', $unit->id) }}" method="POST"
                                                class="d-inline delete-unit-form" data-name="{{ $unit->name }}">

                                                @csrf
                                                @method('DELETE')

                                                <button type="button" class="btn btn-soft-danger btn-sm delete-unit"
                                                    title="Hapus Satuan">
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
                                <td colspan="3" class="text-center py-5">
                                    <iconify-icon icon="solar:ruler-angular-linear" class="fs-40 text-muted"></iconify-icon>

                                    <h5 class="mt-2">Belum Ada Data Satuan</h5>

                                    <p class="text-muted mb-0">
                                        @if (request('search'))
                                            Tidak ditemukan satuan yang cocok dengan pencarian Anda.
                                        @else
                                            Silakan tambahkan data satuan terlebih dahulu.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            {{ $units->links() }}

        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            document.addEventListener("click", function (event) {

                const button = event.target.closest(".delete-unit");

                if (!button) return;

                const form = button.closest(".delete-unit-form");

                if (!form) return;

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Satuan "' + form.dataset.name + '" akan dihapus!',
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