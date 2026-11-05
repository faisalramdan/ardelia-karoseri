@extends('layouts.larkon')

@section('title', 'Master Barang')
 
@section('content')
    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Master Barang</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="javascript:void(0);">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Barang</li>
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

    {{-- Tabel Barang --}}
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="card-title mb-1">Daftar Barang</h4>
                <p class="text-muted mb-0">
                    Kelola data Barang, SKU, kriteria, dan satuan.
                </p>
            </div>

            @can('items.create')
                <a href="{{ route('items.create') }}" class="btn btn-primary">
                    <iconify-icon icon="solar:add-circle-bold" class="fs-18 align-middle me-1"></iconify-icon>
                    Tambah Barang
                </a>
            @endcan
        </div>

        <div class="card-body">
            {{-- Pencarian, Filter dan Export --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

                {{-- Form Pencarian dan Filter --}}
                <form method="GET" action="{{ route('items.index') }}" class="d-flex flex-wrap align-items-center gap-2">

                    {{-- Pencarian Nama / SKU --}}
                    <div>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Cari nama barang atau SKU...">
                    </div>

                    {{-- Filter Kriteria --}}
                    <div>
                        <select name="criteria_id" class="form-select">
                            <option value="">Semua Kriteria</option>

                            @foreach ($criterias as $criteria)
                                <option value="{{ $criteria->id }}" {{ request('criteria_id') == $criteria->id ? 'selected' : '' }}>
                                    {{ $criteria->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Filter --}}
                    <button type="submit" class="btn btn-dark">
                        <iconify-icon icon="solar:filter-bold" class="fs-18 align-middle me-1">
                        </iconify-icon>
                        Filter
                    </button>

                    {{-- Tombol Reset --}}
                    @if (request('search') || request('criteria_id'))
                        <a href="{{ route('items.index') }}" class="btn btn-light">
                            Reset
                        </a>
                    @endif

                </form>

                {{-- Dropdown Export --}}
                <div class="dropdown">

                    <button type="button" class="btn btn-sm btn-outline-light dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false">

                        <iconify-icon icon="solar:download-minimalistic-bold" class="align-middle fs-18 me-1">
                        </iconify-icon>
                        Export

                    </button>

                    <div class="dropdown-menu dropdown-menu-end">

                        {{-- Download Excel --}}
                        <a href="{{ route('items.export.excel', request()->query()) }}" class="dropdown-item">

                            <iconify-icon icon="solar:file-excel-bold" class="align-middle fs-16 me-2 text-success">
                            </iconify-icon>

                            Export Excel
                        </a>

                        {{-- Download PDF --}}
                        <a href="{{ route('items.export.pdf', request()->query()) }}" class="dropdown-item">

                            <iconify-icon icon="solar:file-pdf-bold" class="align-middle fs-16 me-2 text-danger">
                            </iconify-icon>

                            Export PDF
                        </a>

                    </div>
                </div>

            </div>


            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-hover table-centered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No.</th>
                            <th>SKU</th>
                            <th>Nama Barang</th>
                            <th>Kriteria</th>

                            <th>Satuan</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>
                                    {{ $items->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-semibold text-primary">
                                        {{ $item->sku }}
                                    </span>
                                </td>

                                <td>
                                    <span class="fw-medium text-dark">
                                        {{ $item->name }}
                                    </span>
                                </td>

                                <td>
                                    @if ($item->criteria)
                                        <span class="badge bg-light text-dark border">
                                            {{ $item->criteria->name }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>



                                <td>
                                    {{ $item->unit?->name ?? '-' }}
                                </td>
                                {{-- Created By --}}
                                <td>
                                    @if ($item->creator)
                                        <div class="fw-medium text-dark">
                                            {{ $item->creator->name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Updated By --}}
                                <td>
                                    @if ($item->updater)
                                        <div class="fw-medium text-dark">
                                            {{ $item->updater->name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $item->updated_at?->format('d/m/Y') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        {{-- Edit --}}
                                        @can('items.edit')
                                            <a href="{{ route('items.edit', $item->id) }}"
                                                class="btn btn-soft-primary btn-sm"
                                                title="Edit Barang">
                                                <iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon>
                                            </a>
                                        @endcan

                                        {{-- Hapus --}}
                                        @can('items.delete')
                                            <form action="{{ route('items.destroy', $item->id) }}"
                                                method="POST"
                                                class="d-inline delete-item-form"
                                                data-name="{{ $item->name }}">

                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                    class="btn btn-soft-danger btn-sm delete-item"
                                                    title="Hapus Barang">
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
                                <td colspan="8" class="text-center py-5">
                                    <iconify-icon icon="solar:box-minimalistic-linear" class="fs-40 text-muted"></iconify-icon>

                                    <h5 class="mt-2">Belum Ada Data Barang</h5>
                                    <p class="text-muted mb-0">
                                        @if (request('search'))
                                            Tidak ditemukan barang yang cocok dengan pencarian Anda.
                                        @else
                                            Silakan tambahkan data barang terlebih dahulu.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            {{ $items->links() }}
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            document.addEventListener("click", function (event) {

                const button = event.target.closest(".delete-item");

                if (!button) return;

                const form = button.closest(".delete-item-form");

                if (!form) return;

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Barang "' + form.dataset.name + '" akan dihapus!',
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