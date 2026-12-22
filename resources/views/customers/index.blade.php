@extends('layouts.larkon')

@section('title', 'Master Customer')

@section('content')
    {{-- ========================================== --}}
        {{-- PAGE TITLE & BREADCRUMB --}}
        {{-- ========================================== --}}

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">

                    <h4 class="mb-0 fw-semibold">
                        Master Customer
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

                        <li class="breadcrumb-item active">
                            Customer
                        </li>
                    </ol>

                </div>
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- SUMMARY CUSTOMER --}}
        {{-- ========================================== --}}

        @php

            $summaryCards = [
                [
                    'label' => 'Total Customer',
                    'value' => $summary['total'],
                    'icon' => 'solar:users-group-rounded-bold-duotone',
                    'color' => 'primary',
                    'type' => null,
                ],
                [
                    'label' => 'Non Dealer & Non Leasing',
                    'value' => $summary['regular'],
                    'icon' => 'solar:user-rounded-bold-duotone',
                    'color' => 'info',
                    'type' => 'regular',
                ],
                [
                    'label' => 'Dealer',
                    'value' => $summary['dealer'],
                    'icon' => 'solar:shop-bold-duotone',
                    'color' => 'success',
                    'type' => 'dealer',
                ],
                [
                    'label' => 'Leasing',
                    'value' => $summary['leasing'],
                    'icon' => 'solar:buildings-2-bold-duotone',
                    'color' => 'warning',
                    'type' => 'leasing',
                ],
                [
                    'label' => 'Mitra',
                    'value' => $summary['partner'],
                    'icon' => 'solar:hand-shake-bold-duotone',
                    'color' => 'secondary',
                    'type' => 'partner',
                ],
            ];

        @endphp

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-5 g-3 mb-3">

            @foreach ($summaryCards as $card)

                        <div class="col">

                            <a href="{{ route('customers.index', array_filter([
                    'customer_type' => $card['type'],
                    'status' => request('status'),
                    'search' => request('search'),
                ], fn($value) => $value !== null && $value !== '')) }}"
                                class="text-decoration-none">

                                <div class="card h-100 mb-0 customer-summary-card
                                    {{ $card['type'] !== null && request('customer_type') === $card['type']
                    ? 'border-primary'
                    : '' }}">

                                    <div class="card-body p-3">

                                        <div class="d-flex align-items-center gap-3">

                                            <div class="avatar-sm flex-shrink-0">

                                                <span class="avatar-title rounded bg-{{ $card['color'] }}-subtle">

                                                    <iconify-icon
                                                        icon="{{ $card['icon'] }}"
                                                        class="fs-24 text-{{ $card['color'] }}">
                                                    </iconify-icon>

                                                </span>

                                            </div>

                                            <div class="flex-grow-1">

                                                <p class="text-muted fs-12 mb-1 customer-summary-label">
                                                    {{ $card['label'] }}
                                                </p>

                                                <h4 class="mb-0 fw-semibold">
                                                    {{ number_format($card['value'], 0, ',', '.') }}
                                                </h4>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </a>

                        </div>

            @endforeach

        </div>

        {{-- ========================================== --}}
        {{-- CUSTOMER BELUM MEMILIKI JENIS --}}
        {{-- ========================================== --}}

        @if ($summary['unclassified'] > 0)

            <div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap gap-2 py-2 mb-3"
                role="alert">

                <div class="d-flex align-items-center gap-2">

                    <iconify-icon
                        icon="solar:info-circle-bold-duotone"
                        class="fs-20 flex-shrink-0">
                    </iconify-icon>

                    <span class="fs-13">
                        Terdapat
                        <strong>{{ $summary['unclassified'] }} Customer</strong>
                        yang belum memiliki jenis Customer.
                        Silakan lengkapi informasi Customer tersebut.
                    </span>

                </div>

                <a href="{{ route('customers.index', ['customer_type' => 'unclassified']) }}"
                    class="btn btn-sm btn-outline-warning">

                    Lihat Customer

                </a>

            </div>

        @endif

        {{-- ========================================== --}}
        {{-- CUSTOMER LIST --}}
        {{-- ========================================== --}}

        <div class="row">

            <div class="col-12">

                <div class="card">

                    {{-- ================================== --}}
                    {{-- CARD HEADER --}}
                    {{-- ================================== --}}

                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">

                        <div>

                            <h4 class="card-title mb-1">
                                Daftar Customer
                            </h4>

                            <p class="text-muted mb-0">
                                Kelola data Customer beserta informasi kontak.
                            </p>

                        </div>

                        @can('customers.create')

                            <a href="{{ route('customers.create') }}"
                                class="btn btn-primary d-inline-flex align-items-center gap-1">

                                <iconify-icon
                                    icon="solar:add-circle-linear"
                                    class="fs-18">
                                </iconify-icon>

                                Tambah Customer

                            </a>

                        @endcan

                    </div>

                    {{-- ================================== --}}
                    {{-- FILTER & SEARCH --}}
                    {{-- ================================== --}}

                    <div class="card-body border-bottom py-3">

                        <form action="{{ route('customers.index') }}"
                            method="GET">

                            <div class="row g-2 align-items-end">

                                {{-- FILTER CUSTOMER TYPE --}}

                                <div class="col-xl-3 col-md-4">

                                    <label for="customer_type"
                                        class="form-label fs-13 mb-1">

                                        Jenis Customer

                                    </label>

                                    <select name="customer_type"
                                        id="customer_type"
                                        class="form-select">

                                        <option value="">
                                            Semua Jenis Customer
                                        </option>

                                        @foreach ($customerTypes as $value => $label)

                                            <option value="{{ $value }}"
                                                @selected(request('customer_type') === $value)>

                                                {{ $label }}

                                            </option>

                                        @endforeach

                                        <option value="unclassified"
                                            @selected(request('customer_type') === 'unclassified')>

                                            Belum Ditentukan

                                        </option>

                                    </select>

                                </div>

                                {{-- FILTER STATUS --}}

                                <div class="col-xl-2 col-md-3">

                                    <label for="status"
                                        class="form-label fs-13 mb-1">

                                        Status

                                    </label>

                                    <select name="status"
                                        id="status"
                                        class="form-select">

                                        <option value="">
                                            Semua Status
                                        </option>

                                        @foreach ($statuses as $value => $label)

                                            <option value="{{ $value }}"
                                                @selected(request('status') === $value)>

                                                {{ $label }}

                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                                {{-- SEARCH CUSTOMER --}}

                                <div class="col-xl-5 col-md-5">

                                    <label for="search"
                                        class="form-label fs-13 mb-1">

                                        Pencarian

                                    </label>

                                    <div class="position-relative">

                                        <input type="text"
                                            name="search"
                                            id="search"
                                            class="form-control customer-search-input"
                                            value="{{ request('search') }}"
                                            placeholder="Cari kode, nama, email, telepon atau kontak...">

                                        <iconify-icon
                                            icon="solar:magnifer-linear"
                                            class="customer-search-icon text-muted fs-18">
                                        </iconify-icon>

                                    </div>

                                </div>

                                {{-- BUTTON FILTER --}}

                                <div class="col-xl-2 col-md-12">

                                    <div class="d-flex gap-2">

                                        <button type="submit"
                                            class="btn btn-primary flex-grow-1 d-inline-flex align-items-center justify-content-center gap-1">

                                            <iconify-icon
                                                icon="solar:magnifer-linear"
                                                class="fs-17">
                                            </iconify-icon>

                                            Cari

                                        </button>

                                        <a href="{{ route('customers.index') }}"
                                            class="btn btn-light d-inline-flex align-items-center justify-content-center"
                                            title="Reset Filter">

                                            <iconify-icon
                                                icon="solar:restart-linear"
                                                class="fs-18">
                                            </iconify-icon>

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </form>

                    </div>

                    {{-- ================================== --}}
                    {{-- TABLE CUSTOMER --}}
                    {{-- ================================== --}}

                    <div class="table-responsive customer-table-wrapper">

                        <table class="table table-hover align-middle mb-0 customer-table">

                            <thead class="bg-light-subtle">

                                <tr>

                                    <th class="text-center"
                                        style="width: 55px;">

                                        No

                                    </th>

                                    <th style="min-width: 115px;">
                                        Kode Customer
                                    </th>

                                    <th style="min-width: 200px;">
                                        Nama Customer
                                    </th>

                                    <th style="min-width: 170px;">
                                        Jenis Customer
                                    </th>

                                    <th style="min-width: 155px;">
                                        Informasi Kontak
                                    </th>

                                    <th style="min-width: 105px;"
                                        class="text-center">

                                        Status

                                    </th>

                                    <th style="width: 85px;"
                                        class="text-center">

                                        Action

                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse ($customers as $customer)

                                    @php

                                        $typeColor = match ($customer->customer_type) {
                                            'regular' => 'info',
                                            'dealer' => 'success',
                                            'leasing' => 'warning',
                                            'partner' => 'secondary',
                                            default => 'secondary',
                                        };

                                        $initials = collect(
                                            preg_split(
                                                '/\s+/',
                                                trim($customer->customer_name),
                                                -1,
                                                PREG_SPLIT_NO_EMPTY
                                            )
                                        )
                                            ->take(2)
                                            ->map(fn($word) => mb_strtoupper(mb_substr($word, 0, 1)))
                                            ->implode('');

                                    @endphp

                                    <tr>

                                        {{-- NUMBER --}}

                                        <td class="text-center text-muted">

                                            {{ $customers->firstItem() + $loop->index }}

                                        </td>

                                        {{-- CUSTOMER CODE --}}

                                        <td>

                                            <span class="fw-medium text-nowrap">
                                                {{ $customer->customer_code }}
                                            </span>

                                        </td>

                                        {{-- CUSTOMER NAME & EMAIL --}}

                                        <td>

                                            <div class="d-flex align-items-center gap-2">

                                                <div class="avatar-sm flex-shrink-0">

                                                    <span class="avatar-title rounded-circle bg-{{ $typeColor }}-subtle text-{{ $typeColor }} fw-semibold">

                                                        {{ $initials ?: 'C' }}

                                                    </span>

                                                </div>

                                                <div class="customer-name-wrapper">

                                                    @can('customers.detail')

                                                        <a href="{{ route('customers.show', $customer->id) }}"
                                                            class="fw-medium text-body customer-name-link">

                                                            {{ $customer->customer_name }}

                                                        </a>

                                                    @else

                                                        <span class="fw-medium text-body">

                                                            {{ $customer->customer_name }}

                                                        </span>

                                                    @endcan

                                                    @if ($customer->email)

                                                        <div class="text-muted fs-12 mt-1 customer-email"
                                                            title="{{ $customer->email }}">

                                                            {{ $customer->email }}

                                                        </div>

                                                    @endif

                                                </div>

                                            </div>

                                        </td>

                                        {{-- CUSTOMER TYPE --}}

                                        <td>

                                            @if ($customer->customer_type)

                                                <span class="badge bg-{{ $typeColor }}-subtle text-{{ $typeColor }} fw-medium customer-type-badge">

                                                    {{ $customer->customer_type_label }}

                                                </span>

                                            @else

                                                <span class="badge bg-secondary-subtle text-secondary fw-medium">

                                                    Belum Ditentukan

                                                </span>

                                            @endif

                                        </td>

                                        {{-- CONTACT INFORMATION --}}

                                        <td>

                                            <div class="d-flex align-items-center gap-1">

                                                <iconify-icon
                                                    icon="solar:phone-linear"
                                                    class="text-muted fs-15">
                                                </iconify-icon>

                                                <span class="fw-medium">

                                                    {{ $customer->phone ?: '-' }}

                                                </span>

                                            </div>

                                            <div class="d-flex align-items-center gap-1 mt-1">

                                                <iconify-icon
                                                    icon="solar:users-group-rounded-linear"
                                                    class="text-muted fs-15">
                                                </iconify-icon>

                                                @can('customers.detail')

                                                    <a href="{{ route('customers.show', $customer->id) }}#customer-contacts"
                                                        class="fs-12 {{ $customer->contacts_count > 0 ? 'text-primary' : 'text-muted' }}">

                                                        {{ $customer->contacts_count }} Kontak

                                                    </a>

                                                @else

                                                    <span class="text-muted fs-12">

                                                        {{ $customer->contacts_count }} Kontak

                                                    </span>

                                                @endcan

                                            </div>

                                        </td>

                                        {{-- CUSTOMER STATUS --}}

                                        <td class="text-center">

                                            @if ($customer->isActive())

                                                <span class="badge bg-success-subtle text-success">

                                                    <span class="customer-status-dot bg-success"></span>

                                                    Aktif

                                                </span>

                                            @elseif ($customer->isInactive())

                                                <span class="badge bg-danger-subtle text-danger">

                                                    <span class="customer-status-dot bg-danger"></span>

                                                    Tidak Aktif

                                                </span>

                                            @else

                                                <span class="badge bg-secondary-subtle text-secondary">

                                                    Tidak Diketahui

                                                </span>

                                            @endif

                                        </td>

                                        {{-- CUSTOMER ACTION --}}

                                        <td class="text-center">

                                            @php

                                                $canDetail = auth()->user()->can('customers.detail');

                                                $canEdit = auth()->user()->can('customers.edit');

                                                $canDeactivate = $customer->isActive()
                                                    && auth()->user()->can('customers.delete');

                                                $canActivate = $customer->isInactive()
                                                    && $canEdit;

                                            @endphp

                                            @if ($canDetail || $canEdit || $canDeactivate || $canActivate)

                                                <div class="dropdown">

                                                    <button type="button"
                                                        class="btn btn-sm btn-light btn-icon customer-action-button"
                                                        data-bs-toggle="dropdown"
                                                        aria-expanded="false"
                                                        aria-label="Action Customer {{ $customer->customer_code }}">

                                                        <iconify-icon
                                                            icon="solar:menu-dots-bold"
                                                            class="fs-20">
                                                        </iconify-icon>

                                                    </button>

                                                    <div class="dropdown-menu dropdown-menu-end">

                                                        {{-- DETAIL --}}

                                                        @can('customers.detail')

                                                            <a href="{{ route('customers.show', $customer->id) }}"
                                                                class="dropdown-item d-flex align-items-center gap-2">

                                                                <iconify-icon
                                                                    icon="solar:eye-linear"
                                                                    class="fs-17">
                                                                </iconify-icon>

                                                                Detail

                                                            </a>

                                                        @endcan

                                                        {{-- EDIT --}}

                                                        @can('customers.edit')

                                                            <a href="{{ route('customers.edit', $customer->id) }}"
                                                                class="dropdown-item d-flex align-items-center gap-2">

                                                                <iconify-icon
                                                                    icon="solar:pen-2-linear"
                                                                    class="fs-17">
                                                                </iconify-icon>

                                                                Edit

                                                            </a>

                                                        @endcan

                                                        @if (($canDetail || $canEdit) && ($canDeactivate || $canActivate))

                                                            <div class="dropdown-divider"></div>

                                                        @endif

                                                        {{-- NONAKTIFKAN CUSTOMER --}}

                                                        @if ($canDeactivate)

                                                            <form action="{{ route('customers.destroy', $customer->id) }}"
                                                                method="POST"
                                                                class="customer-status-form"
                                                                data-action="deactivate"
                                                                data-customer-name="{{ $customer->customer_name }}">

                                                                @csrf
                                                                @method('DELETE')

                                                                <button type="submit"
                                                                    class="dropdown-item text-danger d-flex align-items-center gap-2">

                                                                    <iconify-icon
                                                                        icon="solar:close-circle-linear"
                                                                        class="fs-17">
                                                                    </iconify-icon>

                                                                    Nonaktifkan

                                                                </button>

                                                            </form>

                                                        @endif

                                                        {{-- AKTIFKAN CUSTOMER --}}

                                                        @if ($canActivate)

                                                            <form action="{{ route('customers.activate', $customer->id) }}"
                                                                method="POST"
                                                                class="customer-status-form"
                                                                data-action="activate"
                                                                data-customer-name="{{ $customer->customer_name }}">

                                                                @csrf
                                                                @method('PATCH')

                                                                <button type="submit"
                                                                    class="dropdown-item text-success d-flex align-items-center gap-2">

                                                                    <iconify-icon
                                                                        icon="solar:check-circle-linear"
                                                                        class="fs-17">
                                                                    </iconify-icon>

                                                                    Aktifkan Kembali

                                                                </button>

                                                            </form>

                                                        @endif

                                                    </div>

                                                </div>

                                            @else

                                                <span class="text-muted">-</span>

                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    {{-- EMPTY STATE --}}

                                    <tr>

                                        <td colspan="7"
                                            class="text-center py-5">

                                            <iconify-icon
                                                icon="solar:users-group-rounded-bold-duotone"
                                                class="text-muted mb-2"
                                                style="font-size: 48px;">
                                            </iconify-icon>

                                            <h5 class="mb-1">
                                                Data Customer Tidak Ditemukan
                                            </h5>

                                            <p class="text-muted mb-3">

                                                @if (
                                                        request()->filled('search') ||
                                                        request()->filled('customer_type') ||
                                                        request()->filled('status')
                                                    )

                                                        Tidak ada Customer yang sesuai dengan filter pencarian.

                                                @else

                                                    Belum terdapat data Customer yang tersedia.

                                                @endif

                                            </p>

                                            @if (
                                                    request()->filled('search') ||
                                                    request()->filled('customer_type') ||
                                                    request()->filled('status')
                                                )

                                                    <a href="{{ route('customers.index') }}"
                                                        class="btn btn-sm btn-light">

                                                        Reset Filter

                                                    </a>

                                            @else

                                                @can('customers.create')

                                                    <a href="{{ route('customers.create') }}"
                                                        class="btn btn-sm btn-primary">

                                                        Tambah Customer

                                                    </a>

                                                @endcan

                                            @endif

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- ================================== --}}
                    {{-- PAGINATION --}}
                    {{-- ================================== --}}

                    <div class="card-footer border-top">

                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">

                            <div class="text-muted fs-13">

                                @if ($customers->total() > 0)

                                    Menampilkan

                                    <span class="fw-semibold text-body">
                                        {{ $customers->firstItem() }}
                                    </span>

                                    -

                                    <span class="fw-semibold text-body">
                                        {{ $customers->lastItem() }}
                                    </span>

                                    dari

                                    <span class="fw-semibold text-body">
                                        {{ number_format($customers->total(), 0, ',', '.') }}
                                    </span>

                                    data Customer

                                @else

                                    Menampilkan 0 data Customer

                                @endif

                            </div>

                            @if ($customers->hasPages())

                                <div class="customer-pagination">

                                    {{ $customers->links('pagination::bootstrap-5') }}

                                </div>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

@endsection

{{-- ========================================== --}}
{{-- CUSTOM STYLE --}}
{{-- ========================================== --}}

@push('styles')

    <style>

        /* SUMMARY CARD */

        .customer-summary-card {
            transition: border-color .15s ease,
                        box-shadow .15s ease;
        }

        .customer-summary-card:hover {
            border-color: var(--bs-primary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
        }

        .customer-summary-label {
            line-height: 1.4;
            min-height: 32px;
            display: flex;
            align-items: center;
        }

        /* SEARCH INPUT */

        .customer-search-input {
            padding-left: 36px;
        }

        .customer-search-icon {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            pointer-events: none;
        }

        /* CUSTOMER TABLE */

        .customer-table th {
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            padding: 12px 16px;
        }

        .customer-table td {
            padding: 12px 16px;
            font-size: 13px;
            vertical-align: middle;
        }

        .customer-name-wrapper {
            min-width: 0;
            max-width: 260px;
        }

        .customer-name-link {
            overflow-wrap: anywhere;
        }

        .customer-name-link:hover {
            color: var(--bs-primary) !important;
        }

        .customer-email {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .customer-type-badge {
            font-size: 11px;
            white-space: normal;
            line-height: 1.4;
        }

        .customer-status-dot {
            display: inline-block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            margin-right: 3px;
            vertical-align: middle;
        }

        /* ACTION BUTTON */

        .customer-action-button {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .customer-table .dropdown-menu {
            min-width: 175px;
        }

        .customer-table .dropdown-item {
            font-size: 13px;
            padding: 8px 14px;
        }

        /* PAGINATION */

        .customer-pagination .pagination {
            margin-bottom: 0;
        }

        .customer-pagination nav > div:first-child {
            display: none !important;
        }

        .customer-pagination nav p {
            display: none;
        }

        /* RESPONSIVE */

        @media (max-width: 767.98px) {

            .customer-summary-label {
                min-height: auto;
            }

            .customer-table td,
            .customer-table th {
                padding: 10px 12px;
            }

            .customer-name-wrapper {
                max-width: 200px;
            }

        }

    </style>

@endpush

{{-- ========================================== --}}
{{-- JAVASCRIPT --}}
{{-- ========================================== --}}

@push('scripts')

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            // ======================================
            // FLASH MESSAGE
            // ======================================

            const successMessage = @json(session('success'));

            const errorMessage = @json(session('error'));

            if (typeof Swal !== 'undefined') {

                if (successMessage) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: successMessage,
                        timer: 2000,
                        showConfirmButton: false
                    });

                }

                if (errorMessage) {

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: errorMessage,
                        confirmButtonText: 'Tutup'
                    });

                }

            } else {

                if (successMessage) {
                    window.alert(successMessage);
                }

                if (errorMessage) {
                    window.alert(errorMessage);
                }

            }

            // ======================================
            // CONFIRM CUSTOMER STATUS
            // ======================================

            document.addEventListener('submit', function (event) {

                const form = event.target;

                if (!form.matches('.customer-status-form')) {
                    return;
                }

                event.preventDefault();

                if (form.dataset.processing === '1') {
                    return;
                }

                form.dataset.processing = '1';

                const action = form.dataset.action;

                const customerName = form.dataset.customerName;

                const isActivate = action === 'activate';

                const title = isActivate
                    ? 'Aktifkan Customer?'
                    : 'Nonaktifkan Customer?';

                const message = isActivate
                    ? customerName + ' akan dapat digunakan kembali untuk transaksi baru.'
                    : customerName + ' tidak akan dapat digunakan untuk transaksi baru. Data transaksi sebelumnya tetap tersimpan.';

                const confirmText = isActivate
                    ? 'Ya, Aktifkan'
                    : 'Ya, Nonaktifkan';

                const submitForm = function () {

                    const button = form.querySelector(
                        'button[type="submit"]'
                    );

                    if (button) {
                        button.disabled = true;
                    }

                    HTMLFormElement.prototype.submit.call(form);

                };

                // FALLBACK JIKA SWEETALERT BELUM TERSEDIA

                if (typeof Swal === 'undefined') {

                    if (window.confirm(title + '\n\n' + message)) {

                        submitForm();

                    } else {

                        form.dataset.processing = '0';

                    }

                    return;

                }

                // SWEETALERT CONFIRMATION

                Swal.fire({

                    title: title,

                    text: message,

                    icon: isActivate ? 'question' : 'warning',

                    showCancelButton: true,

                    confirmButtonText: confirmText,

                    cancelButtonText: 'Batal',

                    confirmButtonColor: isActivate
                        ? '#198754'
                        : '#dc3545',

                    cancelButtonColor: '#6c757d',

                    reverseButtons: true

                }).then(function (result) {

                    if (result.isConfirmed) {

                        submitForm();

                    } else {

                        form.dataset.processing = '0';

                    }

                });

            });

        });

    </script>

@endpush
