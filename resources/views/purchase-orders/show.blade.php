
@extends('layouts.larkon')

@section('title', 'Detail Purchase Order')

@section('content')
    @php
        [$statusLabel, $statusColor] = \App\Models\PurchaseOrder::STATUS[$purchaseOrder->status]
            ?? [ucfirst($purchaseOrder->status), 'secondary'];

        $pending = $purchaseOrder->status === 'pending';
        $canEdit = in_array($purchaseOrder->status, ['pending', 'rejected'])
            && auth()->user()->can('purchase-orders.edit');

        $canApprove = $pending
            && auth()->user()->can('purchase-orders.approval');

        $canPrint = auth()->user()->can('purchase-orders.print');

        $aksi = [
            'approved' => ['Approve', 'success', 'bx-check-circle'],
            'rejected' => ['Reject', 'danger', 'bx-x-circle'],
            'cancelled' => ['Cancel PO', 'secondary', 'bx-block'],
        ];

        $subtotal = (float) $purchaseOrder->subtotal;
        $diskon = (float) $purchaseOrder->diskon;
        $ongkir = (float) $purchaseOrder->ongkir;
        $total = (float) $purchaseOrder->total;
    @endphp

    {{-- BREADCRUMB --}}
    <div class="page-title-box">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('purchase-orders.index') }}">Purchase Order</a>
            </li>
            <li class="breadcrumb-item active">Detail Purchase Order</li>
        </ol>
    </div>

    {{-- NOTIFIKASI --}}
    @foreach (['success' => 'success', 'error' => 'danger'] as $key => $type)
        @if (session($key))
            <div class="alert alert-{{ $type }} alert-dismissible fade show">
                {{ session($key) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- HEADER PO --}}
    <div class="card">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h4 class="mb-0">{{ $purchaseOrder->nomor }}</h4>
                    <span class="badge bg-{{ $statusColor }}-subtle text-{{ $statusColor }}">
                        {{ $statusLabel }}
                    </span>
                </div>
                <p class="text-muted mb-0">
                    Detail informasi Purchase Order.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('purchase-orders.index') }}" class="btn btn-light">
                    <i class="bx bx-arrow-back me-1"></i> Kembali
                </a>

                @if ($canEdit)
                    <a href="{{ route('purchase-orders.edit', $purchaseOrder) }}" class="btn btn-warning">
                        <i class="bx bx-edit me-1"></i> Edit
                    </a>
                @endif

                @if ($canPrint)
                    <a href="{{ route('purchase-orders.print', $purchaseOrder) }}"
                        class="btn btn-outline-primary" target="_blank" rel="noopener">
                        <i class="bx bx-printer me-1"></i> Cetak
                    </a>
                @endif

                @if ($canApprove)
                    @foreach ($aksi as $status => [$teks, $warna, $ikon])
                        <button type="button"
                            class="btn btn-{{ $status === 'approved' ? '' : 'outline-' }}{{ $warna }}"
                            data-bs-toggle="modal"
                            data-bs-target="#{{ $status }}Modal">
                            <i class="bx {{ $ikon }} me-1"></i> {{ $teks }}
                        </button>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    {{-- INFORMASI PURCHASE ORDER --}}
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">Informasi Pesanan Pembelian</h4>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="text-muted mb-1">Nomor PO</label>
                    <div class="fw-semibold">{{ $purchaseOrder->nomor }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted mb-1">Tanggal Pesanan</label>
                    <div class="fw-semibold">
                        {{ $purchaseOrder->tanggal?->format('d/m/Y') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted mb-1">Nomor Permintaan</label>
                    <div class="fw-semibold">
                        {{ $purchaseOrder->permintaan?->nomor ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted mb-1">Pemohon</label>
                    <div class="fw-semibold">
                        {{ $purchaseOrder->permintaan?->pemohon?->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted mb-1">Keperluan</label>
                    <div class="fw-semibold">
                        {{ $purchaseOrder->permintaan?->keperluan ?? '-' }}
                    </div>
                </div>

                <div class="col-12">
                    <label class="text-muted mb-2">Keterangan PO</label>
                    <div class="border rounded bg-light-subtle p-3"
                        style="white-space: pre-wrap; overflow-wrap: anywhere;">
                        {{ $purchaseOrder->keterangan ?: '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI SUPPLIER --}}
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">Informasi Supplier</h4>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="text-muted mb-1">Nama Supplier</label>
                    <div class="fw-semibold">
                        {{ $purchaseOrder->supplier?->supplier_name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted mb-1">No. Telepon</label>
                    <div class="fw-semibold">
                        {{ $purchaseOrder->supplier?->phone ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted mb-1">No. Referensi / Penawaran</label>
                    <div class="fw-semibold">
                        {{ $purchaseOrder->referensi ?: '-' }}
                    </div>
                </div>

                <div class="col-12">
                    <label class="text-muted mb-2">Alamat Supplier</label>
                    <div class="border rounded bg-light-subtle p-3"
                        style="white-space: pre-wrap; overflow-wrap: anywhere;">
                        {{ $purchaseOrder->supplier?->address ?: '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- DETAIL BARANG --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Detail Barang</h4>
            <span class="badge bg-primary-subtle text-primary">
                {{ $purchaseOrder->details->count() }} Barang
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-nowrap align-middle mb-0">
                <thead class="bg-light-subtle">
                    <tr>
                        <th width="50">No.</th>
                        <th>Nama Barang</th>
                        <th>QTY Permintaan</th>
                        <th>QTY Pesanan</th>
                        <th>Satuan</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($purchaseOrder->details as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $d->item?->name ?? '-' }}
                            </td>

                            <td>
                                {{ number_format((float) $d->qty_permintaan, 2, ',', '.') }}
                            </td>

                            <td class="fw-semibold">
                                {{ number_format((float) $d->qty, 2, ',', '.') }}
                            </td>

                            <td>{{ $d->satuan }}</td>

                            <td class="text-end text-nowrap">
                                Rp {{ number_format((float) $d->harga, 0, ',', '.') }}
                            </td>

                            <td class="text-end text-nowrap">
                                Rp {{ number_format((float) $d->jumlah, 0, ',', '.') }}
                            </td>

                            <td class="text-wrap">
                                {{ $d->keterangan ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Tidak ada barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RINGKASAN PEMBELIAN --}}
    <div class="row">
        <div class="col-lg-5 ms-auto">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Ringkasan Pembelian</h4>
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Sub Total</span>
                        <span class="fw-semibold">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Diskon</span>
                        <span>
                            Rp {{ number_format($diskon, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Ongkir</span>
                        <span>
                            Rp {{ number_format($ongkir, 0, ',', '.') }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <span class="fw-bold fs-16">Total</span>
                        <span class="fw-bold fs-16 text-primary">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI APPROVAL / REJECT / CANCEL --}}
    @if ($purchaseOrder->diproses_pada)
        @php
            $warnaProses = match ($purchaseOrder->status) {
                'rejected' => 'danger',
                'cancelled' => 'secondary',
                'approved' => 'success',
                'completed' => 'primary',
                default => 'secondary',
            };

            $judulProses = match ($purchaseOrder->status) {
                'rejected' => 'Informasi Reject',
                'cancelled' => 'Informasi Cancel',
                'approved' => 'Informasi Approval',
                'completed' => 'Informasi Penyelesaian',
                default => 'Informasi Proses',
            };
        @endphp

        <div class="card border border-{{ $warnaProses }}">
            <div class="card-header bg-{{ $warnaProses }}-subtle">
                <h4 class="card-title text-{{ $warnaProses }} mb-0">
                    {{ $judulProses }}
                </h4>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-muted mb-1">Diproses Oleh</label>
                        <div class="fw-semibold">
                            {{ $purchaseOrder->pemroses?->name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted mb-1">Diproses Pada</label>
                        <div class="fw-semibold">
                            {{ $purchaseOrder->diproses_pada->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="text-muted mb-2">Alasan / Keterangan</label>
                        <div class="border rounded p-3"
                            style="white-space: pre-wrap; overflow-wrap: anywhere;">
                            {{ $purchaseOrder->alasan ?: '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- INFORMASI AUDIT --}}
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">Informasi Audit</h4>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="text-muted mb-1">Created By</label>
                    <div class="fw-semibold">
                        {{ $purchaseOrder->creator?->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted mb-1">Created At</label>
                    <div>
                        {{ $purchaseOrder->created_at?->format('d/m/Y H:i') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted mb-1">Updated At</label>
                    <div>
                        {{ $purchaseOrder->updated_at?->format('d/m/Y H:i') ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL APPROVAL / REJECT / CANCEL --}}
    @if ($canApprove)
        @foreach ($aksi as $status => [$teks, $warna, $ikon])
            <div class="modal fade" id="{{ $status }}Modal" tabindex="-1"
                aria-labelledby="{{ $status }}Title" aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('purchase-orders.proses', $purchaseOrder) }}" method="POST">
                            @csrf

                            <input type="hidden" name="status" value="{{ $status }}">

                            <div class="modal-header">
                                <h5 class="modal-title" id="{{ $status }}Title">
                                    {{ $teks }} Purchase Order
                                </h5>

                                <button type="button" class="btn-close"
                                    data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body">
                                <p>
                                    Purchase Order:
                                    <strong>{{ $purchaseOrder->nomor }}</strong>
                                </p>

                                @if ($status === 'approved')
                                    <div class="alert alert-success">
                                        PO akan disetujui dan dapat digunakan pada proses Terima Barang.
                                    </div>
                                @elseif ($status === 'rejected')
                                    <div class="alert alert-danger">
                                        PO akan ditolak. Data PO tetap tersimpan dan dapat diedit kembali.
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        PO akan dibatalkan. Nomor Permintaan Pembelian dapat digunakan kembali untuk membuat PO baru.
                                    </div>
                                @endif

                                <label for="alasan-{{ $status }}" class="form-label">
                                    Alasan / Keterangan
                                    @if ($status !== 'approved')
                                        <span class="text-danger">*</span>
                                    @endif
                                </label>

                                <textarea id="alasan-{{ $status }}"
                                    name="alasan"
                                    class="form-control"
                                    rows="4"
                                    maxlength="1000"
                                    {{ $status !== 'approved' ? 'required' : '' }}></textarea>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                    Kembali
                                </button>

                                <button type="submit" class="btn btn-{{ $warna }}">
                                    Ya, {{ $teks }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endsection
