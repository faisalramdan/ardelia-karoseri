@extends('layouts.larkon')

@section('title', 'Master Kriteria')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Master Kriteria</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="javascript:void(0);">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Kriteria</li>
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
    {{-- Pesan Error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <iconify-icon icon="solar:danger-circle-bold" class="fs-20 align-middle me-1"></iconify-icon>
            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Tabel Kriteria --}}
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="card-title mb-1">Daftar Kriteria</h4>
                <p class="text-muted mb-0">
                    Kelola data kriteria yang digunakan dalam Master Barang.
                </p>
            </div>

            @can('criterias.create')
                <a href="{{ route('criterias.create') }}" class="btn btn-primary">
                    <iconify-icon icon="solar:add-circle-bold" class="fs-18 align-middle me-1"></iconify-icon>
                    Tambah Kriteria
                </a>
            @endcan
        </div>

        <div class="card-body">

            {{-- Pencarian --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

                <form method="GET" action="{{ route('criterias.index') }}"
                    class="d-flex flex-wrap align-items-center gap-2">

                    <div>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Cari nama kriteria...">
                    </div>

                    <button type="submit" class="btn btn-dark">
                        <iconify-icon icon="solar:magnifer-bold" class="fs-18 align-middle me-1"></iconify-icon>
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('criterias.index') }}" class="btn btn-light">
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
                            <th>Nama Kriteria</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($criterias as $criteria)
                            <tr>
                                <td>
                                    {{ $criterias->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-medium text-dark">
                                        {{ $criteria->name }}
                                    </span>
                                </td>
                                {{-- Created By --}}
                                <td>
                                    @if ($criteria->creator)
                                        <div class="fw-medium text-dark">
                                            {{ $criteria->creator->name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $criteria->created_at?->format('d/m/Y') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Updated By --}}
                                <td>
                                    @if ($criteria->updater)
                                        <div class="fw-medium text-dark">
                                            {{ $criteria->updater->name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $criteria->updated_at?->format('d/m/Y') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2 justify-content-center">

                                        {{-- Edit --}}
                                        @can('criterias.edit')
                                            <a href="{{ route('criterias.edit', $criteria->id) }}"
                                                class="btn btn-soft-primary btn-sm" title="Edit Kriteria">
                                                <iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon>
                                            </a>
                                        @endcan

                                        {{-- Hapus --}}
                                        @can('criterias.delete')
                                            <form action="{{ route('criterias.destroy', $criteria->id) }}" method="POST"
                                                class="d-inline delete-criteria-form" data-name="{{ $criteria->name }}">

                                                @csrf
                                                @method('DELETE')

                                                <button type="button" class="btn btn-soft-danger btn-sm delete-criteria"
                                                    title="Hapus Kriteria">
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
                                <td colspan="5" class="text-center py-5">
                                    <iconify-icon icon="solar:clipboard-list-linear" class="fs-40 text-muted"></iconify-icon>

                                    <h5 class="mt-2">Belum Ada Data Kriteria</h5>

                                    <p class="text-muted mb-0">
                                        @if (request('search'))
                                            Tidak ditemukan kriteria yang cocok dengan pencarian Anda.
                                        @else
                                            Silakan tambahkan data kriteria terlebih dahulu.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            {{ $criterias->links() }}

        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            document.addEventListener("click", function (event) {

                const button = event.target.closest(".delete-criteria");

                if (!button) return;

                const form = button.closest(".delete-criteria-form");

                if (!form) return;

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Kriteria "' + form.dataset.name + '" akan dihapus!',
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