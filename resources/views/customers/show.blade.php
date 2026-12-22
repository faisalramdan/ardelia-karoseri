
@extends('layouts.larkon')

@section('title', 'Detail Customer')

@section('content')

    {{-- ========================================== --}}
    {{-- PREPARE CUSTOMER DATA --}}
    {{-- ========================================== --}}

    @php

        $isActive = $customer->isActive();

        $typeClass = match ($customer->customer_type) {
            'regular' => 'secondary',
            'dealer' => 'primary',
            'leasing' => 'info',
            'partner' => 'success',
            default => 'warning',
        };

        $customerIcon = match ($customer->customer_type) {
            'dealer' => 'solar:buildings-2-bold-duotone',
            'leasing' => 'solar:wallet-money-bold-duotone',
            'partner' => 'solar:users-group-rounded-bold-duotone',
            default => 'solar:user-rounded-bold-duotone',
        };

        $auditUsers = [
            [
                'label' => 'Created By',
                'date_label' => 'Created At',
                'user' => $customer->creator,
                'date' => $customer->created_at,
            ],
            [
                'label' => 'Updated By',
                'date_label' => 'Updated At',
                'user' => $customer->updater,
                'date' => $customer->updated_at,
            ],
        ];

    @endphp

    {{-- ========================================== --}}
    {{-- PAGE TITLE & BREADCRUMB --}}
    {{-- ========================================== --}}

    <div class="row">

        <div class="col-12">

            <div class="page-title-box d-flex align-items-center justify-content-between">

                <h4 class="mb-0 fw-semibold">
                    Detail Customer
                </h4>

                <ol class="breadcrumb mb-0">

                    <li class="breadcrumb-item">

                        <a href="{{ route('dashboard') }}">
                            Dashboard
                        </a>

                    </li>

                    <li class="breadcrumb-item">
                        Master Data
                    </li>

                    <li class="breadcrumb-item">

                        <a href="{{ route('customers.index') }}">
                            Customer
                        </a>

                    </li>

                    <li class="breadcrumb-item active">
                        Detail Customer
                    </li>

                </ol>

            </div>

        </div>

    </div>

    {{-- ========================================== --}}
    {{-- CUSTOMER HEADER --}}
    {{-- ========================================== --}}

    <div class="card">

        <div class="card-body">

            <div class="d-flex align-items-center flex-wrap gap-3">

                {{-- CUSTOMER ICON --}}

                <div class="customer-avatar bg-{{ $typeClass }}-subtle text-{{ $typeClass }}">

                    <iconify-icon
                        icon="{{ $customerIcon }}"
                        style="font-size: 36px;">
                    </iconify-icon>

                </div>

                {{-- CUSTOMER IDENTITY --}}

                <div class="flex-grow-1 customer-identity">

                    <h4 class="mb-1 fw-semibold text-break">

                        {{ $customer->customer_name }}

                    </h4>

                    <div class="d-flex align-items-center flex-wrap gap-2 mb-2">

                        <span class="text-muted fw-medium">

                            {{ $customer->customer_code }}

                        </span>

                        <span class="text-muted">
                            |
                        </span>

                        <span class="badge bg-{{ $typeClass }}-subtle text-{{ $typeClass }}">

                            {{ $customer->customer_type_label }}

                        </span>

                    </div>

                    <div class="d-flex align-items-center gap-2">

                        @if ($isActive)

                            <span class="customer-status-dot bg-success"></span>

                            <span class="text-success fs-13 fw-medium">
                                Aktif
                            </span>

                        @elseif ($customer->isInactive())

                            <span class="customer-status-dot bg-danger"></span>

                            <span class="text-danger fs-13 fw-medium">
                                Tidak Aktif
                            </span>

                        @else

                            <span class="customer-status-dot bg-secondary"></span>

                            <span class="text-muted fs-13 fw-medium">
                                Tidak Diketahui
                            </span>

                        @endif

                    </div>

                </div>

                {{-- HEADER ACTION --}}

                @can('customers.edit')

                    <a href="{{ route('customers.edit', $customer->id) }}"
                        class="btn btn-primary d-inline-flex align-items-center gap-2">

                        <iconify-icon
                            icon="solar:pen-linear"
                            class="fs-18">
                        </iconify-icon>

                        Edit Customer

                    </a>

                @endcan

            </div>

        </div>

    </div>

    {{-- ========================================== --}}
    {{-- MAIN CONTENT --}}
    {{-- ========================================== --}}

    <div class="row">

        {{-- ====================================== --}}
        {{-- LEFT CONTENT --}}
        {{-- ====================================== --}}

        <div class="col-xl-9 col-lg-8">

            {{-- ================================== --}}
            {{-- CUSTOMER INFORMATION --}}
            {{-- ================================== --}}

            <div class="card">

                <div class="card-header">

                    <h4 class="card-title mb-1">
                        Informasi Customer
                    </h4>

                    <p class="text-muted mb-0">
                        Informasi lengkap Customer yang tersimpan di sistem.
                    </p>

                </div>

                <div class="card-body">

                    <div class="row g-4">

                        {{-- CUSTOMER CODE --}}

                        <div class="col-md-6">

                            <div class="detail-label">
                                Kode Customer
                            </div>

                            <div class="detail-value fw-semibold">

                                {{ $customer->customer_code }}

                            </div>

                        </div>

                        {{-- CUSTOMER TYPE --}}

                        <div class="col-md-6">

                            <div class="detail-label">
                                Jenis Customer
                            </div>

                            <div class="detail-value">

                                <span class="badge bg-{{ $typeClass }}-subtle text-{{ $typeClass }}">

                                    {{ $customer->customer_type_label }}

                                </span>

                            </div>

                        </div>

                        {{-- CUSTOMER NAME --}}

                        <div class="col-md-6">

                            <div class="detail-label">
                                Nama Customer
                            </div>

                            <div class="detail-value fw-medium">

                                {{ $customer->customer_name }}

                            </div>

                        </div>

                        {{-- CUSTOMER STATUS --}}

                        <div class="col-md-6">

                            <div class="detail-label">
                                Status Customer
                            </div>

                            <div class="detail-value">

                                @if ($isActive)

                                    <span class="badge bg-success-subtle text-success">
                                        Aktif
                                    </span>

                                @elseif ($customer->isInactive())

                                    <span class="badge bg-danger-subtle text-danger">
                                        Tidak Aktif
                                    </span>

                                @else

                                    <span class="badge bg-secondary-subtle text-secondary">
                                        Tidak Diketahui
                                    </span>

                                @endif

                            </div>

                        </div>

                        {{-- EMAIL --}}

                        <div class="col-md-6">

                            <div class="detail-label">
                                Email
                            </div>

                            <div class="detail-value">

                                @if ($customer->email)

                                    <div class="d-flex align-items-center gap-2">

                                        <iconify-icon
                                            icon="solar:letter-linear"
                                            class="fs-18 text-muted flex-shrink-0">
                                        </iconify-icon>

                                        <a href="mailto:{{ $customer->email }}"
                                            class="text-break">

                                            {{ $customer->email }}

                                        </a>

                                    </div>

                                @else

                                    <span class="text-muted">-</span>

                                @endif

                            </div>

                        </div>

                        {{-- PHONE --}}

                        <div class="col-md-6">

                            <div class="detail-label">
                                No. Telp / WA
                            </div>

                            <div class="detail-value">

                                @if ($customer->phone)

                                    <div class="d-flex align-items-center gap-2">

                                        <iconify-icon
                                            icon="solar:phone-linear"
                                            class="fs-18 text-muted flex-shrink-0">
                                        </iconify-icon>

                                        <span>

                                            {{ $customer->phone }}

                                        </span>

                                    </div>

                                @else

                                    <span class="text-muted">-</span>

                                @endif

                            </div>

                        </div>

                        {{-- ADDRESS --}}

                        <div class="col-12">

                            <div class="detail-label">
                                Alamat
                            </div>

                            <div class="detail-value detail-multiline">{{ $customer->address ?: '-' }}</div>

                        </div>

                        {{-- NOTES --}}

                        <div class="col-12">

                            <div class="detail-label">
                                Catatan
                            </div>

                            <div class="detail-note detail-multiline">{{ $customer->notes ?: 'Tidak ada catatan.' }}</div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- ================================== --}}
            {{-- CUSTOMER CONTACTS --}}
            {{-- ================================== --}}

            <div class="card">

                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">

                    <div>

                        <h4 class="card-title mb-1">
                            Kontak / PIC Customer
                        </h4>

                        <p class="text-muted mb-0">
                            Daftar kontak Customer yang dapat dihubungi.
                        </p>

                    </div>

                    <span class="badge bg-primary-subtle text-primary">

                        {{ number_format($customer->contacts_count) }} Kontak

                    </span>

                </div>

                @if ($customer->contacts->isNotEmpty())

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="bg-light-subtle">

                                <tr>

                                    <th class="text-center"
                                        style="width: 60px;">

                                        No.

                                    </th>

                                    <th>
                                        Nama Kontak
                                    </th>

                                    <th>
                                        Jabatan
                                    </th>

                                    <th>
                                        No. HP / WA
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($customer->contacts as $contact)

                                    <tr>

                                        {{-- NUMBER --}}

                                        <td class="text-center text-muted">

                                            {{ $loop->iteration }}

                                        </td>

                                        {{-- CONTACT NAME --}}

                                        <td>

                                            <div class="d-flex align-items-center gap-2">

                                                <div class="contact-avatar bg-primary-subtle text-primary">

                                                    {{ mb_strtoupper(mb_substr($contact->contact_name, 0, 1)) }}

                                                </div>

                                                <span class="fw-medium text-break">

                                                    {{ $contact->contact_name }}

                                                </span>

                                            </div>

                                        </td>

                                        {{-- POSITION --}}

                                        <td>

                                            {{ $contact->position ?: '-' }}

                                        </td>

                                        {{-- PHONE --}}

                                        <td class="text-nowrap">

                                            @if ($contact->phone)

                                                <div class="d-flex align-items-center gap-2">

                                                    <iconify-icon
                                                        icon="solar:phone-linear"
                                                        class="fs-16 text-muted">
                                                    </iconify-icon>

                                                    <span>

                                                        {{ $contact->phone }}

                                                    </span>

                                                </div>

                                            @else

                                                <span class="text-muted">-</span>

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    {{-- EMPTY CONTACT STATE --}}

                    <div class="card-body">

                        <div class="customer-empty-state text-center py-4">

                            <iconify-icon
                                icon="solar:users-group-rounded-linear"
                                class="text-muted mb-2"
                                style="font-size: 48px;">
                            </iconify-icon>

                            <h6 class="mb-1">
                                Belum Ada Kontak
                            </h6>

                            <p class="text-muted fs-13 mb-3">

                                Customer ini belum memiliki kontak atau PIC.

                            </p>

                            @can('customers.edit')

                                <a href="{{ route('customers.edit', $customer->id) }}"
                                    class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">

                                    <iconify-icon
                                        icon="solar:add-circle-linear"
                                        class="fs-17">
                                    </iconify-icon>

                                    Tambah Kontak

                                </a>

                            @endcan

                        </div>

                    </div>

                @endif

            </div>

            {{-- ================================== --}}
            {{-- JOB ORDER SUMMARY --}}
            {{-- ================================== --}}

            @can('job-orders.view')

                <div class="card">

                    <div class="card-header">

                        <h4 class="card-title mb-1">
                            Ringkasan Job Order
                        </h4>

                        <p class="text-muted mb-0">

                            Informasi penggunaan Customer dalam transaksi Job Order.

                        </p>

                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            {{-- TOTAL JOB ORDER --}}

                            <div class="col-sm-6">

                                <div class="customer-summary-box">

                                    <div class="d-flex align-items-center justify-content-between gap-2">

                                        <div>

                                            <p class="text-muted fs-13 mb-2">
                                                Total Job Order
                                            </p>

                                            <h3 class="fw-semibold mb-1">

                                                {{ number_format($jobOrderSummary['total']) }}

                                            </h3>

                                            <small class="text-muted">
                                                Seluruh transaksi
                                            </small>

                                        </div>

                                        <div class="summary-icon bg-primary-subtle text-primary">

                                            <iconify-icon
                                                icon="solar:clipboard-list-bold-duotone"
                                                class="fs-28">
                                            </iconify-icon>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- ACTIVE JOB ORDER --}}

                            <div class="col-sm-6">

                                <div class="customer-summary-box">

                                    <div class="d-flex align-items-center justify-content-between gap-2">

                                        <div>

                                            <p class="text-muted fs-13 mb-2">
                                                Aktif
                                            </p>

                                            <h3 class="fw-semibold mb-1">

                                                {{ number_format($jobOrderSummary['active']) }}

                                            </h3>

                                            <small class="text-muted">
                                                Dalam pengerjaan
                                            </small>

                                        </div>

                                        <div class="summary-icon bg-warning-subtle text-warning">

                                            <iconify-icon
                                                icon="solar:clock-circle-bold-duotone"
                                                class="fs-28">
                                            </iconify-icon>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- COMPLETED JOB ORDER --}}

                            <div class="col-sm-6">

                                <div class="customer-summary-box">

                                    <div class="d-flex align-items-center justify-content-between gap-2">

                                        <div>

                                            <p class="text-muted fs-13 mb-2">
                                                Completed
                                            </p>

                                            <h3 class="fw-semibold mb-1">

                                                {{ number_format($jobOrderSummary['completed']) }}

                                            </h3>

                                            <small class="text-muted">
                                                Pekerjaan selesai
                                            </small>

                                        </div>

                                        <div class="summary-icon bg-success-subtle text-success">

                                            <iconify-icon
                                                icon="solar:check-circle-bold-duotone"
                                                class="fs-28">
                                            </iconify-icon>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- CANCELLED JOB ORDER --}}

                            <div class="col-sm-6">

                                <div class="customer-summary-box">

                                    <div class="d-flex align-items-center justify-content-between gap-2">

                                        <div>

                                            <p class="text-muted fs-13 mb-2">
                                                Cancelled
                                            </p>

                                            <h3 class="fw-semibold mb-1">

                                                {{ number_format($jobOrderSummary['cancelled']) }}

                                            </h3>

                                            <small class="text-muted">
                                                Pekerjaan dibatalkan
                                            </small>

                                        </div>

                                        <div class="summary-icon bg-danger-subtle text-danger">

                                            <iconify-icon
                                                icon="solar:close-circle-bold-duotone"
                                                class="fs-28">
                                            </iconify-icon>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- JOB ORDER INFORMATION --}}

                        <div class="d-flex align-items-start gap-2 mt-3">

                            <iconify-icon
                                icon="solar:info-circle-linear"
                                class="fs-18 text-muted flex-shrink-0">
                            </iconify-icon>

                            <small class="text-muted">

                                Total Job Order mencakup seluruh transaksi Customer,
                                termasuk Job Order aktif, selesai, dan dibatalkan.

                            </small>

                        </div>

                        @if ($jobOrderSummary['total'] === 0)

                            <div class="customer-empty-state text-center py-3 mt-3">

                                <iconify-icon
                                    icon="solar:clipboard-list-linear"
                                    class="text-muted mb-1"
                                    style="font-size: 32px;">
                                </iconify-icon>

                                <p class="text-muted fs-13 mb-0">

                                    Customer ini belum pernah digunakan
                                    dalam transaksi Job Order.

                                </p>

                            </div>

                        @endif

                    </div>

                </div>

            @endcan

        </div>

        {{-- ====================================== --}}
        {{-- RIGHT CONTENT --}}
        {{-- ====================================== --}}

        <div class="col-xl-3 col-lg-4">

            {{-- ================================== --}}
            {{-- ACTION CARD --}}
            {{-- ================================== --}}

            <div class="card">

                <div class="card-header">

                    <h4 class="card-title mb-0">
                        Action
                    </h4>

                </div>

                <div class="card-body">

                    <div class="d-grid gap-2">

                        @can('customers.edit')

                            <a href="{{ route('customers.edit', $customer->id) }}"
                                class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2">

                                <iconify-icon
                                    icon="solar:pen-linear"
                                    class="fs-18">
                                </iconify-icon>

                                Edit Customer

                            </a>

                        @endcan

                        <a href="{{ route('customers.index') }}"
                            class="btn btn-light d-inline-flex align-items-center justify-content-center gap-2">

                            <iconify-icon
                                icon="solar:arrow-left-linear"
                                class="fs-18">
                            </iconify-icon>

                            Kembali

                        </a>

                    </div>

                </div>

            </div>

            {{-- ================================== --}}
            {{-- CUSTOMER STATUS --}}
            {{-- ================================== --}}

            <div class="card">

                <div class="card-header">

                    <h4 class="card-title mb-0">
                        Status Customer
                    </h4>

                </div>

                <div class="card-body">

                    @if ($isActive)

                        <div class="d-flex align-items-center gap-2 mb-2">

                            <span class="customer-status-dot bg-success"></span>

                            <span class="badge bg-success-subtle text-success">
                                Aktif
                            </span>

                        </div>

                        <p class="text-muted fs-13 mb-0">

                            Customer aktif dan dapat digunakan
                            untuk transaksi baru.

                        </p>

                    @elseif ($customer->isInactive())

                        <div class="d-flex align-items-center gap-2 mb-2">

                            <span class="customer-status-dot bg-danger"></span>

                            <span class="badge bg-danger-subtle text-danger">
                                Tidak Aktif
                            </span>

                        </div>

                        <p class="text-muted fs-13 mb-0">

                            Customer tidak dapat digunakan untuk
                            transaksi baru. Riwayat transaksi
                            sebelumnya tetap tersimpan.

                        </p>

                    @else

                        <div class="d-flex align-items-center gap-2 mb-2">

                            <span class="customer-status-dot bg-secondary"></span>

                            <span class="badge bg-secondary-subtle text-secondary">
                                Tidak Diketahui
                            </span>

                        </div>

                        <p class="text-muted fs-13 mb-0">

                            Status Customer belum dapat dikenali.

                        </p>

                    @endif

                </div>

            </div>

            {{-- ================================== --}}
            {{-- AUDIT INFORMATION --}}
            {{-- ================================== --}}

            <div class="card">

                <div class="card-header">

                    <h4 class="card-title mb-1">
                        Informasi Audit
                    </h4>

                    <p class="text-muted fs-13 mb-0">
                        Riwayat pencatatan Customer.
                    </p>

                </div>

                <div class="card-body">

                    @foreach ($auditUsers as $audit)

                        {{-- AUDIT LABEL --}}

                        <div class="detail-label">

                            {{ $audit['label'] }}

                        </div>

                        {{-- AUDIT USER --}}

                        @if ($audit['user'])

                            <div class="d-flex align-items-center gap-2 mb-3">

                                @if ($audit['user']->profile_photo)

                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($audit['user']->profile_photo) }}"
                                        alt="{{ $audit['user']->name }}"
                                        class="audit-avatar rounded-circle">

                                @else

                                    <div class="audit-avatar audit-avatar-initial bg-primary-subtle text-primary">

                                        {{ mb_strtoupper(mb_substr($audit['user']->name, 0, 1)) }}

                                    </div>

                                @endif

                                <div class="audit-user-info">

                                    <div class="fw-medium fs-13 text-break">

                                        {{ $audit['user']->name }}

                                    </div>

                                    <small class="text-muted text-break">

                                        {{ $audit['user']->email }}

                                    </small>

                                </div>

                            </div>

                        @else

                            <div class="d-flex align-items-center gap-2 mb-3">

                                <div class="audit-avatar audit-avatar-initial bg-secondary-subtle text-secondary">

                                    <iconify-icon
                                        icon="solar:user-rounded-linear"
                                        class="fs-20">
                                    </iconify-icon>

                                </div>

                                <span class="text-muted fs-13">

                                    Tidak tersedia

                                </span>

                            </div>

                        @endif

                        {{-- AUDIT DATE --}}

                        <div class="detail-label">

                            {{ $audit['date_label'] }}

                        </div>

                        <div class="d-flex align-items-start gap-2">

                            <iconify-icon
                                icon="solar:calendar-date-linear"
                                class="fs-18 text-muted flex-shrink-0">
                            </iconify-icon>

                            <div>

                                @if ($audit['date'])

                                    <div class="fw-medium fs-13">

                                        {{ $audit['date']->format('d/m/Y') }}

                                    </div>

                                    <small class="text-muted">

                                        {{ $audit['date']->format('H:i:s') }}

                                    </small>

                                @else

                                    <span class="text-muted">-</span>

                                @endif

                            </div>

                        </div>

                        @unless ($loop->last)

                            <hr class="my-3">

                        @endunless

                    @endforeach

                </div>

            </div>

            {{-- ================================== --}}
            {{-- ADDITIONAL INFORMATION --}}
            {{-- ================================== --}}

            <div class="card">

                <div class="card-header">

                    <h4 class="card-title mb-0">
                        Informasi
                    </h4>

                </div>

                <div class="card-body">

                    <div class="d-flex align-items-start gap-2 mb-3">

                        <iconify-icon
                            icon="solar:lock-keyhole-linear"
                            class="fs-20 text-primary flex-shrink-0">
                        </iconify-icon>

                        <div class="text-muted fs-13">

                            Kode Customer bersifat permanen
                            dan tidak dapat diubah.

                        </div>

                    </div>

                    <div class="d-flex align-items-start gap-2 mb-3">

                        <iconify-icon
                            icon="solar:users-group-rounded-linear"
                            class="fs-20 text-primary flex-shrink-0">
                        </iconify-icon>

                        <div class="text-muted fs-13">

                            Satu Customer dapat memiliki
                            lebih dari satu kontak atau PIC.

                        </div>

                    </div>

                    <div class="d-flex align-items-start gap-2">

                        <iconify-icon
                            icon="solar:history-linear"
                            class="fs-20 text-primary flex-shrink-0">
                        </iconify-icon>

                        <div class="text-muted fs-13">

                            Penonaktifan Customer tidak
                            menghapus riwayat transaksi
                            yang sudah tercatat.

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection

{{-- ========================================== --}}
{{-- CUSTOM STYLES --}}
{{-- ========================================== --}}

@push('styles')

    <style>

        /* CUSTOMER HEADER */

        .customer-avatar {
            width: 72px;
            height: 72px;
            min-width: 72px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .customer-identity {
            min-width: 0;
        }

        .customer-status-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            min-width: 8px;
            border-radius: 50%;
        }

        /* CUSTOMER INFORMATION */

        .detail-label {
            color: var(--bs-secondary-color, #8791a1);
            font-size: 13px;
            margin-bottom: 6px;
        }

        .detail-value {
            font-size: 14px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .detail-multiline {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .detail-note {
            background-color: var(--bs-tertiary-bg, #f8f9fa);
            border: 1px solid var(--bs-border-color, #e9edf1);
            border-radius: 6px;
            padding: 12px;
            font-size: 13px;
            line-height: 1.6;
        }

        /* CUSTOMER CONTACTS */

        .contact-avatar {
            width: 34px;
            height: 34px;
            min-width: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
        }

        /* JOB ORDER SUMMARY */

        .customer-summary-box {
            border: 1px solid var(--bs-border-color, #e9edf1);
            border-radius: 8px;
            padding: 16px;
            height: 100%;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* EMPTY STATE */

        .customer-empty-state {
            border: 1px dashed var(--bs-border-color, #dee2e6);
            border-radius: 6px;
        }

        /* AUDIT INFORMATION */

        .audit-avatar {
            width: 36px;
            height: 36px;
            min-width: 36px;
            object-fit: cover;
        }

        .audit-avatar-initial {
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .audit-user-info {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        /* RESPONSIVE */

        @media (max-width: 767.98px) {

            .customer-avatar {
                width: 56px;
                height: 56px;
                min-width: 56px;
            }

            .customer-summary-box {
                padding: 12px;
            }

            .customer-identity h4 {
                font-size: 16px;
            }

        }

    </style>

@endpush
