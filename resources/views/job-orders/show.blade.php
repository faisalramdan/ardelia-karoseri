@extends('layouts.larkon')

@section('title', 'Detail Job Order')

@section('content')

    @php
        $statusColors = [
            'active' => 'primary',
            'completed' => 'success',
            'cancelled' => 'danger',
        ];

        $statusLabels = [
            'active' => 'Active',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ];

        $statusColor = $statusColors[$jobOrder->status] ?? 'secondary';
        $statusLabel = $statusLabels[$jobOrder->status] ?? ucfirst($jobOrder->status);

        $formatDate = fn($date) => $date
            ? \Carbon\Carbon::parse($date)->format('d/m/Y')
            : '-';

        $formatDateTime = fn($date) => $date
            ? \Carbon\Carbon::parse($date)->format('d/m/Y H:i')
            : '-';
    @endphp

    {{-- ================================================== --}}
    {{-- BREADCRUMB --}}
    {{-- ================================================== --}}

    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('job-orders.index') }}">Job Order</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Detail Job Order
                    </li>
                </ol>
            </div>
        </div>
    </div>

    {{-- ================================================== --}}
    {{-- ALERT --}}
    {{-- ================================================== --}}

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ================================================== --}}
    {{-- HEADER JOB ORDER --}}
    {{-- ================================================== --}}

    <div class="card">
        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between
                                            align-items-center gap-3">

                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">

                        <h4 class="mb-0">
                            {{ $jobOrder->job_order_number }}
                        </h4>

                        <span class="badge bg-{{ $statusColor }}-subtle
                                                        text-{{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>

                    </div>

                    <p class="text-muted mb-0">
                        Detail informasi dan transaksi Job Order.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">

                    {{-- Kembali --}}
                    <a href="{{ route('job-orders.index') }}" class="btn btn-light">
                        <i class="bx bx-arrow-back me-1"></i>
                        Kembali
                    </a>

                    {{-- Edit --}}
                    @if ($canEdit)
                        <a href="{{ route('job-orders.edit', $jobOrder) }}" class="btn btn-warning">
                            <i class="bx bx-edit me-1"></i>
                            Edit
                        </a>
                    @endif

                    {{-- Cetak --}}
                    @if ($canPrint)
                        <a href="{{ route('job-orders.print', $jobOrder) }}" class="btn btn-outline-primary" target="_blank"
                            rel="noopener">
                            <i class="bx bx-printer me-1"></i>
                            Cetak
                        </a>
                    @endif

                    {{-- Complete --}}
                    @if ($canComplete)
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#completeModal">
                            <i class="bx bx-check-circle me-1"></i>
                            Complete
                        </button>
                    @endif

                    {{-- Cancel --}}
                    @if ($canCancel)
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                            data-bs-target="#cancelModal">
                            <i class="bx bx-x-circle me-1"></i>
                            Cancel
                        </button>
                    @endif

                </div>
            </div>

        </div>
    </div>

    {{-- ================================================== --}}
    {{-- PROTEKSI TRANSAKSI --}}
    {{-- ================================================== --}}

    @if ($transactionLocks['has_transactions'] ?? false)
        <div class="alert alert-warning d-flex gap-2 align-items-start">

            <i class="bx bx-lock-alt fs-20"></i>

            <div>
                <strong>Job Order memiliki transaksi terkait.</strong>

                <div class="mt-1">
                    Beberapa informasi tidak dapat diubah dan Job Order
                    tidak dapat dibatalkan selama masih memiliki
                    transaksi terkait.
                </div>

                @if ($transactionLocks['has_stock_out'] ?? false)
                    <div class="mt-1">
                        &bull; Memiliki transaksi Barang Keluar.
                    </div>
                @endif

                @if ($transactionLocks['has_invoice'] ?? false)
                    <div>
                        &bull; Memiliki transaksi Faktur Penjualan.
                    </div>
                @endif

            </div>

        </div>
    @endif

    <div class="row">

        {{-- ================================================== --}}
        {{-- INFORMASI JOB ORDER --}}
        {{-- ================================================== --}}

        <div class="col-xl-6">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title mb-0">
                        Informasi Job Order
                    </h4>
                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="text-muted mb-1">
                                Nomor
                            </label>
                            <div class="fw-semibold">
                                {{ $jobOrder->job_order_number }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted mb-1">
                                Tanggal
                            </label>
                            <div class="fw-semibold">
                                {{ $formatDate($jobOrder->job_order_date) }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted mb-1">
                                Jenis Project
                            </label>
                            <div class="fw-semibold">
                                {{ $jobOrder->project_type_label }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted mb-1">
                                Nomor Pemesanan
                            </label>
                            <div class="fw-semibold">
                                {{ $jobOrder->order_number ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted mb-1">
                                Nama SPV/Sales
                            </label>
                            <div class="fw-semibold">
                                {{ $jobOrder->sales_name ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted mb-1">
                                Request Date
                            </label>
                            <div class="fw-semibold">
                                {{ $formatDate($jobOrder->request_date) }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted mb-1">Nama Konsumen</label>
                            <div class="fw-semibold">{{ $jobOrder->consumer_name ?: '-' }}</div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- ================================================== --}}
        {{-- INFORMASI CUSTOMER --}}
        {{-- ================================================== --}}

        <div class="col-xl-6">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title mb-0">
                        Informasi Customer
                    </h4>
                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="text-muted mb-1">
                                Customer
                            </label>

                            <div class="fw-semibold">
                                {{ $jobOrder->customer?->customer_name ?? '-' }}
                            </div>


                            @if ($jobOrder->customer)
                                <small class="text-muted">
                                    {{ $jobOrder->customer->customer_code }}
                                </small>
                            @endif

                        </div>
                        <div class="col-md-6">
                            <label class="text-muted mb-1">Jenis Customer</label>
                            <div class="fw-medium">
                                {{ $jobOrder->customer?->customer_type_label ?? '-' }}
                            </div>
                        </div>


                        <div class="col-md-6">
                            <label class="text-muted mb-1">
                                Telepon Customer
                            </label>
                            <div>
                                {{ $jobOrder->customer?->phone ?? '-' }}
                            </div>
                        </div>


                        <div class="col-md-6">
                            <label class="text-muted mb-1">
                                Alamat Customer
                            </label>
                            <div>
                                {{ $jobOrder->customer?->address ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted mb-1">Status Pajak</label>
                            <div class="fw-semibold">{{ $jobOrder->ppn_status_label }}</div>
                        </div>


                    </div>

                </div>

            </div>

        </div>

        {{-- ================================================== --}}
        {{-- INFORMASI KENDARAAN --}}
        {{-- ================================================== --}}

        <div class="col-xl-6">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title mb-0">
                        Informasi Kendaraan
                    </h4>
                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="text-muted mb-1">
                                Merk Kendaraan
                            </label>
                            <div class="fw-semibold">
                                {{ $jobOrder->vehicle_brand ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="text-muted mb-1">
                                Tipe Kendaraan
                            </label>
                            <div class="fw-semibold">
                                {{ $jobOrder->vehicle_type ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="text-muted mb-1">
                                Tahun Kendaraan
                            </label>
                            <div class="fw-semibold">
                                {{ $jobOrder->vehicle_year ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="text-muted mb-1">
                                Nomor Polisi
                            </label>
                            <div class="fw-semibold">
                                {{ $jobOrder->plate_number ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="text-muted mb-1">
                                Nomor Rangka
                            </label>
                            <div class="fw-semibold text-break">
                                {{ $jobOrder->chassis_number ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="text-muted mb-1">
                                Nomor Mesin
                            </label>
                            <div class="fw-semibold text-break">
                                {{ $jobOrder->engine_number ?? '-' }}
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- ================================================== --}}
        {{-- JADWAL PENGERJAAN --}}
        {{-- ================================================== --}}

        <div class="col-xl-6">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title mb-0">
                        Jadwal Pengerjaan
                    </h4>
                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="text-muted mb-1">
                                Tanggal Unit Masuk
                            </label>
                            <div class="fw-semibold">
                                {{ $formatDate($jobOrder->unit_arrival_date) }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted mb-1">
                                Target Penyelesaian
                            </label>
                            <div class="fw-semibold">
                                {{ $formatDate($jobOrder->target_completion_date) }}
                            </div>
                        </div>

                        @if ($jobOrder->target_completion_date && $jobOrder->isActive())

                            @php
                                $targetDate = \Carbon\Carbon::parse(
                                    $jobOrder->target_completion_date
                                )->startOfDay();

                                $remainingDays = (int) today()
                                    ->diffInDays($targetDate, false);
                            @endphp

                            <div class="col-12">

                                @if ($remainingDays < 0)

                                    <div class="alert alert-danger mb-0 py-2">
                                        <i class="bx bx-time-five me-1"></i>
                                        Melewati target penyelesaian
                                        {{ abs($remainingDays) }} hari.
                                    </div>

                                @elseif ($remainingDays === 0)

                                    <div class="alert alert-warning mb-0 py-2">
                                        Target penyelesaian hari ini.
                                    </div>

                                @else

                                    <div class="alert alert-info mb-0 py-2">
                                        <i class="bx bx-calendar me-1"></i>
                                        Sisa waktu pengerjaan
                                        {{ $remainingDays }} hari.
                                    </div>

                                @endif

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

        {{-- ================================================== --}}
        {{-- INFORMASI PROJECT --}}
        {{-- ================================================== --}}

        <div class="col-12">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title mb-0">
                        Informasi Project
                    </h4>
                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <div class="{{ $canViewPrice ? 'col-md-4' : 'col-md-6' }}">

                            <label class="text-muted mb-1">
                                Nama Project
                            </label>

                            <div class="fw-semibold">
                                {{ $jobOrder->project?->project_name ?? '-' }}
                            </div>

                            <small class="text-muted">
                                {{ $jobOrder->project?->project_code ?? '' }}
                            </small>

                        </div>

                        <div class="{{ $canViewPrice ? 'col-md-4' : 'col-md-6' }}">

                            <label class="text-muted mb-1">
                                PIC
                            </label>

                            <div class="fw-semibold">
                                {{ $jobOrder->pic?->pic_name ?? '-' }}
                            </div>

                            <small class="text-muted">
                                {{ $jobOrder->pic?->pic_code ?? '' }}
                            </small>

                        </div>

                        {{-- Harga hanya ditampilkan jika memiliki akses --}}

                        @if ($canViewPrice)

                            <div class="col-md-4">

                                <label class="text-muted mb-1">
                                    Harga Project
                                </label>

                                <h5 class="text-success mb-0">
                                    @if (!is_null($jobOrder->project_price))
                                                            Rp {{ number_format(
                                            $jobOrder->project_price,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    @else
                                        -
                                    @endif
                                </h5>

                                @if ($transactionLocks['lock_price'] ?? false)
                                    <small class="text-warning">
                                        <i class="bx bx-lock-alt"></i>
                                        Harga terkunci oleh transaksi.
                                    </small>
                                @endif

                            </div>
                            <div class="col-md-4">
                                <label class="text-muted mb-1">Harga Karoseri</label>
                                <div class="fw-semibold">
                                    {{ is_null($jobOrder->karoseri_price) ? '-' : 'Rp ' . number_format($jobOrder->karoseri_price, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="text-muted mb-1">Selisih Harga (Komisi, Cashback)</label>
                                <div class="fw-semibold">
                                    {{ is_null($jobOrder->price_difference) ? '-' : 'Rp ' . number_format($jobOrder->price_difference, 0, ',', '.') }}
                                </div>
                            </div>
                        @endif

                        <div class="col-12">
                            <div class="col-12">
                                <label class="text-muted mb-2">Deskripsi Pekerjaan</label>
                                <div class="border rounded bg-light-subtle p-3"
                                    style="white-space: pre-wrap; overflow-wrap: anywhere;">
                                    {{ $jobOrder->job_description ?: '-' }}</div>
                            </div>
                            <label class="text-muted mb-2">
                                Spesifikasi Project
                            </label>

                            <div class="border rounded bg-light-subtle p-3"
                                style="white-space: pre-wrap; overflow-wrap: anywhere;">
                                {{ $jobOrder->specification ?: 'Tidak ada spesifikasi.' }}
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- ================================================== --}}
        {{-- DOKUMEN JOB ORDER --}}
        {{-- ================================================== --}}

        <div class="col-12">

            <div class="card">

                <div class="card-header d-flex justify-content-between
                                                align-items-center">

                    <h4 class="card-title mb-0">
                        Dokumen Job Order
                    </h4>

                    <span class="badge bg-primary-subtle text-primary">
                        {{ $jobOrder->documents->count() }} Dokumen
                    </span>

                </div>

                <div class="table-responsive">

                    <table class="table table-hover table-nowrap
                                                    align-middle mb-0">

                        <thead class="bg-light-subtle">
                            <tr>
                                <th width="50">No</th>
                                <th>Nama Dokumen</th>
                                <th>Tipe Dokumen</th>
                                <th>Ukuran</th>
                                <th>Uploaded By</th>
                                <th>Tanggal Upload</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($jobOrder->documents as $document)

                                                    <tr>

                                                        <td>{{ $loop->iteration }}</td>

                                                        <td>

                                                            <div class="d-flex align-items-center gap-2">

                                                                <div class="avatar-sm">

                                                                    <span
                                                                        class="avatar-title
                                                                                                                                                                                                                                                        bg-primary-subtle
                                                                                                                                                                                                                                                        text-primary rounded">

                                                                        <i class="bx bx-file fs-22"></i>

                                                                    </span>

                                                                </div>

                                                                <div>

                                                                    <div class="fw-semibold">
                                                                        {{ $document->document_name }}
                                                                    </div>

                                                                    <small class="text-muted">
                                                                        {{ $document->original_name }}
                                                                    </small>

                                                                    @if ($document->description)
                                                                        <div class="small text-muted text-wrap">
                                                                            {{ $document->description }}
                                                                        </div>
                                                                    @endif

                                                                </div>

                                                            </div>

                                                        </td>

                                                        <td>
                                                            <span
                                                                class="badge bg-secondary-subtle
                                                                                                                                                                                                                                                text-secondary">
                                                                {{ ucwords(str_replace(
                                    '_',
                                    ' ',
                                    $document->document_type
                                )) }}
                                                            </span>
                                                        </td>

                                                        <td>

                                                            @if ($document->file_size >= 1048576)

                                                                                        {{ number_format(
                                                                    $document->file_size / 1048576,
                                                                    2
                                                                ) }} MB

                                                            @else

                                                                                        {{ number_format(
                                                                    $document->file_size / 1024,
                                                                    2
                                                                ) }} KB

                                                            @endif

                                                        </td>

                                                        <td>
                                                            {{ $document->creator?->name ?? '-' }}
                                                        </td>

                                                        <td>
                                                            {{ $formatDateTime($document->created_at) }}
                                                        </td>

                                                        <td class="text-center">
                                                            <a href="{{ route('job-orders.documents.download', [
                                    'jobOrder' => $jobOrder->id,
                                    'document' => $document->id,
                                ]) }}" class="btn btn-sm btn-soft-primary" title="Download Dokumen">
                                                                <i class="bx bx-download fs-18"></i>
                                                            </a>
                                                        </td>

                                                    </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-4">

                                        <i class="bx bx-folder-open
                                                                                                    fs-32 text-muted"></i>

                                        <div class="text-muted mt-2">
                                            Tidak ada dokumen yang tersedia.
                                        </div>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- ================================================== --}}
        {{-- INFORMASI PENYELESAIAN --}}
        {{-- ================================================== --}}

        @if ($jobOrder->status === 'completed')

            <div class="col-12">

                <div class="card border border-success">

                    <div class="card-header bg-success-subtle">

                        <h4 class="card-title text-success mb-0">
                            <i class="bx bx-check-circle me-1"></i>
                            Informasi Penyelesaian Job Order
                        </h4>

                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="text-muted mb-1">
                                    Tanggal Penyelesaian
                                </label>
                                <div class="fw-semibold">
                                    {{ $formatDate($jobOrder->completion_date) }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="text-muted mb-1">
                                    Completed By
                                </label>
                                <div class="fw-semibold">
                                    {{ $jobOrder->completedBy?->name ?? '-' }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="text-muted mb-1">
                                    Completed At
                                </label>
                                <div class="fw-semibold">
                                    {{ $formatDateTime($jobOrder->completed_at) }}
                                </div>
                            </div>

                            <div class="col-12">

                                <label class="text-muted mb-2">
                                    Catatan Penyelesaian
                                </label>

                                <div class="border rounded p-3" style="white-space: pre-wrap; overflow-wrap: anywhere;">
                                    {{ $jobOrder->completion_notes ?: '-' }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        @endif

        {{-- ================================================== --}}
        {{-- INFORMASI PEMBATALAN --}}
        {{-- ================================================== --}}

        @if ($jobOrder->status === 'cancelled')

            <div class="col-12">

                <div class="card border border-danger">

                    <div class="card-header bg-danger-subtle">

                        <h4 class="card-title text-danger mb-0">
                            <i class="bx bx-x-circle me-1"></i>
                            Informasi Pembatalan Job Order
                        </h4>

                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="text-muted mb-1">
                                    Cancelled By
                                </label>
                                <div class="fw-semibold">
                                    {{ $jobOrder->cancelledBy?->name ?? '-' }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted mb-1">
                                    Cancelled At
                                </label>
                                <div class="fw-semibold">
                                    {{ $formatDateTime($jobOrder->cancelled_at) }}
                                </div>
                            </div>

                            <div class="col-12">

                                <label class="text-muted mb-2">
                                    Alasan Pembatalan
                                </label>

                                <div class="border rounded p-3" style="white-space: pre-wrap; overflow-wrap: anywhere;">
                                    {{ $jobOrder->cancellation_reason ?: '-' }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        @endif

        {{-- ================================================== --}}
        {{-- INFORMASI AUDIT --}}
        {{-- ================================================== --}}

        <div class="col-12">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title mb-0">
                        Informasi Audit
                    </h4>
                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-md-3">
                            <label class="text-muted mb-1">
                                Created By
                            </label>
                            <div class="fw-semibold">
                                {{ $jobOrder->creator?->name ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted mb-1">
                                Created At
                            </label>
                            <div>
                                {{ $formatDateTime($jobOrder->created_at) }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted mb-1">
                                Updated By
                            </label>
                            <div class="fw-semibold">
                                {{ $jobOrder->updater?->name ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted mb-1">
                                Updated At
                            </label>
                            <div>
                                {{ $formatDateTime($jobOrder->updated_at) }}
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- ================================================== --}}
    {{-- MODAL COMPLETE JOB ORDER --}}
    {{-- ================================================== --}}

    @if ($canComplete)

        <div class="modal fade" id="completeModal" tabindex="-1" aria-labelledby="completeModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <form action="{{ route('job-orders.complete', $jobOrder) }}" method="POST">

                        @csrf
                        @method('PATCH')

                        <div class="modal-header">

                            <h5 class="modal-title" id="completeModalLabel">
                                Complete Job Order
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal">
                            </button>

                        </div>

                        <div class="modal-body">

                            <div class="alert alert-warning">

                                Pastikan seluruh pekerjaan pada Job Order

                                <strong>
                                    {{ $jobOrder->job_order_number }}
                                </strong>

                                telah selesai.

                                Job Order yang sudah selesai
                                tidak dapat diedit kembali melalui
                                proses normal.

                            </div>

                            <div class="mb-3">

                                <label for="completion_date" class="form-label">
                                    Tanggal Penyelesaian
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="date" id="completion_date" name="completion_date" class="form-control"
                                    value="{{ old('completion_date', today()->format('Y-m-d')) }}" min="{{ collect([
                $jobOrder->job_order_date,
                $jobOrder->unit_arrival_date
            ])->filter()->map(
                    fn($date) => \Carbon\Carbon::parse($date)->format('Y-m-d')
                )->max() }}" max="{{ today()->format('Y-m-d') }}" required>

                            </div>

                            <div>

                                <label for="completion_notes" class="form-label">
                                    Catatan Penyelesaian
                                </label>

                                <textarea id="completion_notes" name="completion_notes" class="form-control" rows="4"
                                    maxlength="5000"
                                    placeholder="Masukkan catatan penyelesaian...">{{ old('completion_notes') }}</textarea>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                Kembali
                            </button>

                            <button type="submit" class="btn btn-success">
                                <i class="bx bx-check-circle me-1"></i>
                                Ya, Complete Job Order
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    @endif

    {{-- ================================================== --}}
    {{-- MODAL CANCEL JOB ORDER --}}
    {{-- ================================================== --}}

    @if ($canCancel)

        <div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <form action="{{ route('job-orders.cancel', $jobOrder) }}" method="POST">

                        @csrf
                        @method('PATCH')

                        <div class="modal-header">

                            <h5 class="modal-title text-danger" id="cancelModalLabel">
                                Cancel Job Order
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal">
                            </button>

                        </div>

                        <div class="modal-body">

                            <div class="alert alert-danger">

                                Anda akan membatalkan Job Order

                                <strong>
                                    {{ $jobOrder->job_order_number }}
                                </strong>.

                                Job Order yang dibatalkan tidak dapat
                                digunakan untuk transaksi baru.

                            </div>

                            <div>

                                <label for="cancellation_reason" class="form-label">

                                    Alasan Pembatalan
                                    <span class="text-danger">*</span>

                                </label>

                                <textarea id="cancellation_reason" name="cancellation_reason" class="form-control" rows="4"
                                    minlength="5" maxlength="5000" placeholder="Masukkan alasan pembatalan Job Order..."
                                    required>{{ old('cancellation_reason') }}</textarea>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                Kembali
                            </button>

                            <button type="submit" class="btn btn-danger">
                                <i class="bx bx-x-circle me-1"></i>
                                Ya, Batalkan Job Order
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    @endif

@endsection