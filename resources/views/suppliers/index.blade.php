@extends('layouts.larkon')

@section('title', 'Master Supplier')

@section('content')
    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Master Supplier</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="javascript:void(0);">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Supplier</li>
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

    {{-- Tabel Supplier --}}
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="card-title mb-1">Daftar Supplier</h4>
                <p class="text-muted mb-0">
                    Kelola data supplier, kontak, dan alamat pemasok.
                </p>
            </div>

            @can('suppliers.create')
                <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
                    <iconify-icon icon="solar:add-circle-bold" class="fs-18 align-middle me-1"></iconify-icon>
                    Tambah Supplier
                </a>
            @endcan
        </div>

        <div class="card-body">

            {{-- Pencarian --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

                <form method="GET" action="{{ route('suppliers.index') }}"
                    class="d-flex flex-wrap align-items-center gap-2">

                    <select name="status" class="form-select" style="width: 180px;">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>

                    <div>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Cari kode, nama, atau telepon supplier...">
                    </div>

                    <button type="submit" class="btn btn-dark">
                        <iconify-icon icon="solar:magnifer-bold" class="fs-18 align-middle me-1"></iconify-icon>
                        Cari
                    </button>

                    @if (request()->hasAny(['search', 'status']))
                        <a href="{{ route('suppliers.index') }}" class="btn btn-light">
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
                            <th>Kode Supplier</th>
                            <th>Nama Supplier</th>
                            <th>Telepon</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($suppliers as $supplier)
                            <tr>
                                <td>
                                    {{ $suppliers->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-semibold text-primary">
                                        {{ $supplier->supplier_code }}
                                    </span>
                                </td>

                                <td>
                                    <span class="fw-medium text-dark">
                                        {{ $supplier->supplier_name }}
                                    </span>
                                </td>

                                <td>
                                    {{ $supplier->phone ?? '-' }}
                                </td>

                                {{-- Status --}}
                                <td>
                                    @if ($supplier->status)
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
                                    @if ($supplier->creator)
                                        <div class="fw-medium text-dark">
                                            {{ $supplier->creator->name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $supplier->created_at?->format('d/m/Y') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Updated By --}}
                                <td>
                                    @if ($supplier->updater)
                                        <div class="fw-medium text-dark">
                                            {{ $supplier->updater->name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $supplier->updated_at?->format('d/m/Y') ?? '-' }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">

                                        {{-- Detail --}}
                                        @can('suppliers.detail')
                                            <a href="{{ route('suppliers.show', $supplier->id) }}" class="btn btn-soft-info btn-sm"
                                                title="Detail Supplier">
                                                <iconify-icon icon="solar:eye-broken" class="align-middle fs-18"></iconify-icon>
                                            </a>
                                        @endcan

                                        {{-- Edit --}}
                                        @can('suppliers.edit')
                                            <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                                class="btn btn-soft-primary btn-sm" title="Edit Supplier">
                                                <iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon>
                                            </a>
                                        @endcan

                                        {{-- Nonaktifkan --}}
                                        @can('suppliers.delete')
                                            @if ($supplier->status)
                                                <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST"
                                                    class="d-inline delete-supplier-form">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="button" class="btn btn-sm btn-soft-danger delete-supplier"
                                                        title="Nonaktifkan Supplier">
                                                        <iconify-icon icon="solar:user-cross-bold"></iconify-icon>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <iconify-icon icon="solar:buildings-2-linear" class="fs-40 text-muted"></iconify-icon>

                                    <h5 class="mt-2">Belum Ada Data Supplier</h5>
                                    <p class="text-muted mb-0">
                                        @if (request('search') || request('status') !== null && request('status') !== '')
                                            Tidak ditemukan supplier yang cocok dengan pencarian Anda.
                                        @else
                                            Silakan tambahkan data supplier terlebih dahulu.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            {{ $suppliers->links() }}

        </div>
    </div>
@endsection


@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            document.addEventListener("click", function (event) {

                const button = event.target.closest(".delete-supplier");

                if (!button) return;

                event.preventDefault();

                const form = button.closest(".delete-supplier-form");

                if (!form) return;

                Swal.fire({
                    title: 'Nonaktifkan Supplier?',
                    text: 'Supplier ini tidak akan bisa digunakan untuk transaksi baru.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Nonaktifkan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#d33',
                }).then((result) => {

                    if (result.isConfirmed) {
                        form.submit();
                    }

                });

            });

        });
    </script>
@endpush