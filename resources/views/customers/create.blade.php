
@extends('layouts.larkon')

@section('title', 'Tambah Customer')

@section('content')

    {{-- ========================================== --}}
    {{-- PAGE TITLE & BREADCRUMB --}}
    {{-- ========================================== --}}

    <div class="row">
        <div class="col-12">

            <div class="page-title-box d-flex align-items-center justify-content-between">

                <h4 class="mb-0 fw-semibold">
                    Tambah Customer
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
                        Tambah Customer
                    </li>

                </ol>

            </div>

        </div>
    </div>

    {{-- ========================================== --}}
    {{-- VALIDATION ERROR --}}
    {{-- ========================================== --}}

    @if ($errors->any())

        <div class="alert alert-danger alert-dismissible fade show"
            role="alert">

            <div class="d-flex align-items-start gap-2">

                <iconify-icon
                    icon="solar:danger-triangle-bold-duotone"
                    class="fs-24 flex-shrink-0">
                </iconify-icon>

                <div>

                    <h6 class="alert-heading mb-1">
                        Data Customer belum dapat disimpan.
                    </h6>

                    <ul class="mb-0 ps-3">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            </div>

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
            </button>

        </div>

    @endif

    {{-- ========================================== --}}
    {{-- FORM CREATE CUSTOMER --}}
    {{-- ========================================== --}}

    <form action="{{ route('customers.store') }}"
        method="POST"
        id="customer-form">

        @csrf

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
                            Lengkapi informasi utama Customer.
                        </p>

                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            {{-- CUSTOMER TYPE --}}

                            <div class="col-md-6">

                                <label for="customer_type"
                                    class="form-label">

                                    Jenis Customer
                                    <span class="text-danger">*</span>

                                </label>

                                <select name="customer_type"
                                    id="customer_type"
                                    class="form-select @error('customer_type') is-invalid @enderror"
                                    required>

                                    <option value="">
                                        Pilih Jenis Customer
                                    </option>

                                    @foreach ($customerTypes as $value => $label)

                                        <option value="{{ $value }}"
                                            @selected(old('customer_type') === $value)>

                                            {{ $label }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('customer_type')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            {{-- CUSTOMER CODE --}}

                            <div class="col-md-6">

                                <label for="customer_code"
                                    class="form-label">

                                    Kode Customer

                                </label>

                                <div class="input-group">

                                    <input type="text"
                                        id="customer_code"
                                        class="form-control bg-light-subtle @error('customer_code') is-invalid @enderror"
                                        value="{{ $customerCode }}"
                                        readonly>

                                    <span class="input-group-text bg-light-subtle">

                                        <iconify-icon
                                            icon="solar:lock-keyhole-linear"
                                            class="fs-18 text-muted">
                                        </iconify-icon>

                                    </span>

                                </div>

                                <small class="text-muted">
                                    Kode dibuat otomatis oleh sistem.
                                </small>

                                @error('customer_code')

                                    <div class="text-danger fs-12 mt-1">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            {{-- CUSTOMER NAME --}}

                            <div class="col-12">

                                <label for="customer_name"
                                    class="form-label">

                                    Nama Customer
                                    <span class="text-danger">*</span>

                                </label>

                                <input type="text"
                                    name="customer_name"
                                    id="customer_name"
                                    class="form-control @error('customer_name') is-invalid @enderror"
                                    value="{{ old('customer_name') }}"
                                    placeholder="Masukkan nama Customer"
                                    maxlength="255"
                                    required>

                                @error('customer_name')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            {{-- EMAIL --}}

                            <div class="col-md-6">

                                <label for="email"
                                    class="form-label">

                                    Email

                                </label>

                                <input type="email"
                                    name="email"
                                    id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="Contoh: admin@perusahaan.com"
                                    maxlength="255">

                                @error('email')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            {{-- PHONE --}}

                            <div class="col-md-6">

                                <label for="phone"
                                    class="form-label">

                                    No. Telp / WA

                                </label>

                                <input type="tel"
                                    name="phone"
                                    id="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone') }}"
                                    placeholder="Contoh: 081234567890"
                                    maxlength="30">

                                @error('phone')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            {{-- ADDRESS --}}

                            <div class="col-12">

                                <label for="address"
                                    class="form-label">

                                    Alamat

                                </label>

                                <textarea name="address"
                                    id="address"
                                    class="form-control @error('address') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Masukkan alamat lengkap Customer">{{ old('address') }}</textarea>

                                @error('address')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            {{-- NOTES --}}

                            <div class="col-12">

                                <label for="notes"
                                    class="form-label">

                                    Catatan

                                </label>

                                <textarea name="notes"
                                    id="notes"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    rows="2"
                                    placeholder="Masukkan catatan tambahan jika diperlukan">{{ old('notes') }}</textarea>

                                @error('notes')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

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
                                Tambahkan informasi kontak yang dapat dihubungi.
                            </p>

                        </div>

                        <span class="badge bg-primary-subtle text-primary"
                            id="contact-counter">

                            0 Kontak

                        </span>

                    </div>

                    <div class="card-body">

                        {{-- CONTACT VALIDATION --}}

                        @error('contacts')

                            <div class="alert alert-danger py-2">

                                {{ $message }}

                            </div>

                        @enderror

                        {{-- ============================== --}}
                        {{-- CONTACT HEADER --}}
                        {{-- ============================== --}}

                        <div class="row g-2 mb-2 d-none d-md-flex"
                            id="contact-header">

                            <div class="col-md-4">

                                <label class="form-label mb-0">

                                    Nama Kontak
                                    <span class="text-danger">*</span>

                                </label>

                            </div>

                            <div class="col-md-3">

                                <label class="form-label mb-0">
                                    Jabatan
                                </label>

                            </div>

                            <div class="col-md-4">

                                <label class="form-label mb-0">
                                    No. HP / WA
                                </label>

                            </div>

                            <div class="col-md-1 text-center">

                                <label class="form-label mb-0">
                                    Aksi
                                </label>

                            </div>

                        </div>

                        {{-- ============================== --}}
                        {{-- PREPARE OLD CONTACT DATA --}}
                        {{-- ============================== --}}

                        @php

                            $oldContacts = old('contacts', []);

                            if (!is_array($oldContacts)) {
                                $oldContacts = [];
                            }

                            $oldContacts = array_values(
                                array_filter($oldContacts, 'is_array')
                            );

                        @endphp

                        {{-- ============================== --}}
                        {{-- CONTACT CONTAINER --}}
                        {{-- ============================== --}}

                        <div id="contact-container">

                            @foreach ($oldContacts as $index => $contact)

                                <div class="contact-row mb-2"
                                    data-contact-index="{{ $index }}">

                                    <div class="row g-2 align-items-start">

                                        {{-- CONTACT NAME --}}

                                        <div class="col-md-4">

                                            <label class="form-label d-md-none">

                                                Nama Kontak
                                                <span class="text-danger">*</span>

                                            </label>

                                            <input type="text"
                                                name="contacts[{{ $index }}][contact_name]"
                                                class="form-control contact-name @error('contacts.' . $index . '.contact_name') is-invalid @enderror"
                                                value="{{ is_scalar($contact['contact_name'] ?? null) ? $contact['contact_name'] : '' }}"
                                                placeholder="Nama kontak"
                                                aria-label="Nama Kontak"
                                                maxlength="255">

                                            @error('contacts.' . $index . '.contact_name')

                                                <div class="invalid-feedback">

                                                    {{ $message }}

                                                </div>

                                            @enderror

                                        </div>

                                        {{-- CONTACT POSITION --}}

                                        <div class="col-md-3">

                                            <label class="form-label d-md-none">
                                                Jabatan
                                            </label>

                                            <input type="text"
                                                name="contacts[{{ $index }}][position]"
                                                class="form-control contact-position @error('contacts.' . $index . '.position') is-invalid @enderror"
                                                value="{{ is_scalar($contact['position'] ?? null) ? $contact['position'] : '' }}"
                                                placeholder="Jabatan"
                                                aria-label="Jabatan Kontak"
                                                maxlength="100">

                                            @error('contacts.' . $index . '.position')

                                                <div class="invalid-feedback">

                                                    {{ $message }}

                                                </div>

                                            @enderror

                                        </div>

                                        {{-- CONTACT PHONE --}}

                                        <div class="col-md-4">

                                            <label class="form-label d-md-none">
                                                No. HP / WA
                                            </label>

                                            <input type="tel"
                                                name="contacts[{{ $index }}][phone]"
                                                class="form-control contact-phone @error('contacts.' . $index . '.phone') is-invalid @enderror"
                                                value="{{ is_scalar($contact['phone'] ?? null) ? $contact['phone'] : '' }}"
                                                placeholder="Nomor HP / WA"
                                                aria-label="Nomor HP atau WA Kontak"
                                                maxlength="30">

                                            @error('contacts.' . $index . '.phone')

                                                <div class="invalid-feedback">

                                                    {{ $message }}

                                                </div>

                                            @enderror

                                        </div>

                                        {{-- REMOVE CONTACT --}}

                                        <div class="col-md-1">

                                            <button type="button"
                                                class="btn btn-soft-danger remove-contact w-100"
                                                title="Hapus Kontak"
                                                aria-label="Hapus Kontak">

                                                <iconify-icon
                                                    icon="solar:trash-bin-trash-linear"
                                                    class="fs-18">
                                                </iconify-icon>

                                                <span class="d-md-none ms-1">
                                                    Hapus Kontak
                                                </span>

                                            </button>

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                        {{-- ============================== --}}
                        {{-- EMPTY CONTACT STATE --}}
                        {{-- ============================== --}}

                        <div id="contact-empty-state"
                            class="customer-contact-empty text-center py-3 mb-3">

                            <iconify-icon
                                icon="solar:users-group-rounded-linear"
                                class="text-muted mb-1"
                                style="font-size: 32px;">
                            </iconify-icon>

                            <p class="text-muted fs-13 mb-0">

                                Belum ada kontak Customer yang ditambahkan.

                            </p>

                        </div>

                        {{-- ============================== --}}
                        {{-- ADD CONTACT BUTTON --}}
                        {{-- ============================== --}}

                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3">

                            <button type="button"
                                class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1"
                                id="add-contact">

                                <iconify-icon
                                    icon="solar:add-circle-linear"
                                    class="fs-17">
                                </iconify-icon>

                                Tambah Kontak

                            </button>

                            <small class="text-muted">

                                Kontak Customer bersifat opsional.

                            </small>

                        </div>

                    </div>

                </div>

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

                            @can('customers.create')

                                <button type="submit"
                                    class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2"
                                    id="save-customer">

                                    <iconify-icon
                                        icon="solar:diskette-linear"
                                        class="fs-18">
                                    </iconify-icon>

                                    Simpan Customer

                                </button>

                            @endcan

                            <a href="{{ route('customers.index') }}"
                                class="btn btn-light d-inline-flex align-items-center justify-content-center gap-2">

                                <iconify-icon
                                    icon="solar:close-circle-linear"
                                    class="fs-18">
                                </iconify-icon>

                                Batal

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

                        <div class="d-flex align-items-center gap-2 mb-2">

                            <span class="customer-status-dot bg-success"></span>

                            <span class="badge bg-success-subtle text-success">

                                Aktif

                            </span>

                        </div>

                        <p class="text-muted fs-13 mb-0">

                            Customer baru akan otomatis berstatus aktif
                            dan dapat digunakan untuk transaksi.

                        </p>

                    </div>

                </div>

                {{-- ================================== --}}
                {{-- INFORMATION --}}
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
                                icon="solar:info-circle-linear"
                                class="text-primary fs-20 flex-shrink-0">
                            </iconify-icon>

                            <div class="fs-13 text-muted">

                                Field dengan tanda
                                <span class="text-danger">*</span>
                                wajib diisi.

                            </div>

                        </div>

                        <div class="d-flex align-items-start gap-2 mb-3">

                            <iconify-icon
                                icon="solar:lock-keyhole-linear"
                                class="text-primary fs-20 flex-shrink-0">
                            </iconify-icon>

                            <div class="fs-13 text-muted">

                                Kode Customer dibuat otomatis dan
                                tidak dapat diubah.

                            </div>

                        </div>

                        <div class="d-flex align-items-start gap-2">

                            <iconify-icon
                                icon="solar:users-group-rounded-linear"
                                class="text-primary fs-20 flex-shrink-0">
                            </iconify-icon>

                            <div class="fs-13 text-muted">

                                Satu Customer dapat memiliki lebih
                                dari satu kontak atau PIC.

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </form>

    {{-- ========================================== --}}
    {{-- DYNAMIC CONTACT TEMPLATE --}}
    {{-- ========================================== --}}

    <template id="contact-template">

        <div class="contact-row mb-2">

            <div class="row g-2 align-items-start">

                {{-- CONTACT NAME --}}

                <div class="col-md-4">

                    <label class="form-label d-md-none">

                        Nama Kontak
                        <span class="text-danger">*</span>

                    </label>

                    <input type="text"
                        class="form-control contact-name"
                        placeholder="Nama kontak"
                        aria-label="Nama Kontak"
                        maxlength="255">

                </div>

                {{-- CONTACT POSITION --}}

                <div class="col-md-3">

                    <label class="form-label d-md-none">
                        Jabatan
                    </label>

                    <input type="text"
                        class="form-control contact-position"
                        placeholder="Jabatan"
                        aria-label="Jabatan Kontak"
                        maxlength="100">

                </div>

                {{-- CONTACT PHONE --}}

                <div class="col-md-4">

                    <label class="form-label d-md-none">
                        No. HP / WA
                    </label>

                    <input type="tel"
                        class="form-control contact-phone"
                        placeholder="Nomor HP / WA"
                        aria-label="Nomor HP atau WA Kontak"
                        maxlength="30">

                </div>

                {{-- REMOVE CONTACT --}}

                <div class="col-md-1">

                    <button type="button"
                        class="btn btn-soft-danger remove-contact w-100"
                        title="Hapus Kontak"
                        aria-label="Hapus Kontak">

                        <iconify-icon
                            icon="solar:trash-bin-trash-linear"
                            class="fs-18">
                        </iconify-icon>

                        <span class="d-md-none ms-1">
                            Hapus Kontak
                        </span>

                    </button>

                </div>

            </div>

        </div>

    </template>

@endsection

{{-- ========================================== --}}
{{-- CUSTOM STYLES --}}
{{-- ========================================== --}}

@push('styles')

    <style>

        /* CUSTOMER CONTACT */

        .contact-row {
            transition: background-color .15s ease;
        }

        .contact-row .form-control {
            min-height: 38px;
        }

        .contact-row .remove-contact {
            min-height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .customer-contact-empty {
            border: 1px dashed var(--bs-border-color, #dee2e6);
            border-radius: 6px;
        }

        /* CUSTOMER STATUS */

        .customer-status-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        /* RESPONSIVE CONTACT */

        @media (max-width: 767.98px) {

            .contact-row {
                padding: 12px;
                border: 1px solid var(--bs-border-color, #dee2e6);
                border-radius: 6px;
                margin-bottom: 12px !important;
            }

            .contact-row .form-label {
                font-size: 13px;
                margin-bottom: 4px;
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
            // ELEMENTS
            // ======================================

            const form = document.getElementById('customer-form');

            const contactContainer = document.getElementById(
                'contact-container'
            );

            const contactTemplate = document.getElementById(
                'contact-template'
            );

            const addContactButton = document.getElementById(
                'add-contact'
            );

            const contactCounter = document.getElementById(
                'contact-counter'
            );

            const contactEmptyState = document.getElementById(
                'contact-empty-state'
            );

            const contactHeader = document.getElementById(
                'contact-header'
            );

            const saveButton = document.getElementById(
                'save-customer'
            );

            let isSubmitting = false;

            // ======================================
            // UPDATE CONTACT INDEX
            // ======================================

            function updateContactIndexes() {

                const rows = contactContainer.querySelectorAll(
                    '.contact-row'
                );

                rows.forEach(function (row, index) {

                    row.dataset.contactIndex = index;

                    row.querySelector('.contact-name').name =
                        `contacts[${index}][contact_name]`;

                    row.querySelector('.contact-position').name =
                        `contacts[${index}][position]`;

                    row.querySelector('.contact-phone').name =
                        `contacts[${index}][phone]`;

                });

            }

            // ======================================
            // CHECK CONTACT CONTENT
            // ======================================

            function hasContactData(row) {

                const name = row.querySelector(
                    '.contact-name'
                ).value.trim();

                const position = row.querySelector(
                    '.contact-position'
                ).value.trim();

                const phone = row.querySelector(
                    '.contact-phone'
                ).value.trim();

                return name !== ''
                    || position !== ''
                    || phone !== '';

            }

            // ======================================
            // UPDATE CONTACT VALIDATION
            // ======================================

            function updateContactValidation(row) {

                const nameInput = row.querySelector(
                    '.contact-name'
                );

                // Nama wajib jika salah satu field kontak diisi.

                nameInput.required = hasContactData(row);

                if (
                    nameInput.required
                    && nameInput.value.trim() === ''
                ) {

                    nameInput.setCustomValidity(
                        'Nama kontak wajib diisi.'
                    );

                } else {

                    nameInput.setCustomValidity('');

                }

            }

            // ======================================
            // UPDATE CONTACT COUNTER
            // ======================================

            function updateContactCounter() {

                const rows = contactContainer.querySelectorAll(
                    '.contact-row'
                );

                let totalContacts = 0;

                rows.forEach(function (row) {

                    if (hasContactData(row)) {

                        totalContacts++;

                    }

                });

                contactCounter.textContent =
                    `${totalContacts} Kontak`;

                contactEmptyState.classList.toggle(
                    'd-none',
                    rows.length > 0
                );

                contactHeader.classList.toggle(
                    'd-md-flex',
                    rows.length > 0
                );

            }

            // ======================================
            // ADD CONTACT ROW
            // ======================================

            function addContact(focusInput = true) {

                const fragment = contactTemplate.content.cloneNode(
                    true
                );

                const row = fragment.querySelector(
                    '.contact-row'
                );

                contactContainer.appendChild(fragment);

                updateContactIndexes();

                updateContactValidation(row);

                updateContactCounter();

                if (focusInput) {

                    row.querySelector('.contact-name').focus();

                }

            }

            // ======================================
            // ADD CONTACT BUTTON
            // ======================================

            addContactButton.addEventListener(
                'click',
                function () {

                    addContact();

                }
            );

            // ======================================
            // REMOVE CONTACT ROW
            // ======================================

            contactContainer.addEventListener(
                'click',
                function (event) {

                    const button = event.target.closest(
                        '.remove-contact'
                    );

                    if (!button) {

                        return;

                    }

                    const row = button.closest(
                        '.contact-row'
                    );

                    if (!row) {

                        return;

                    }

                    row.remove();

                    updateContactIndexes();

                    updateContactCounter();

                }
            );

            // ======================================
            // CONTACT INPUT EVENT
            // ======================================

            contactContainer.addEventListener(
                'input',
                function (event) {

                    const row = event.target.closest(
                        '.contact-row'
                    );

                    if (!row) {

                        return;

                    }

                    // Hapus error server pada field yang diedit.

                    event.target.classList.remove(
                        'is-invalid'
                    );

                    updateContactValidation(row);

                    updateContactCounter();

                }
            );

            // ======================================
            // INITIAL CONTACT ROW
            // ======================================

            const existingRows = contactContainer.querySelectorAll(
                '.contact-row'
            );

            if (existingRows.length === 0) {

                // Tampilkan satu baris kosong sebagai default.

                addContact(false);

            } else {

                existingRows.forEach(function (row) {

                    updateContactValidation(row);

                });

                updateContactIndexes();

                updateContactCounter();

            }

            // ======================================
            // FORM SUBMISSION
            // ======================================

            form.addEventListener(
                'submit',
                function (event) {

                    event.preventDefault();

                    if (isSubmitting) {

                        return;

                    }

                    const rows = contactContainer.querySelectorAll(
                        '.contact-row'
                    );

                    rows.forEach(function (row) {

                        updateContactValidation(row);

                    });

                    // Validasi HTML sebelum penyimpanan.

                    if (!form.reportValidity()) {

                        return;

                    }

                    // ==================================
                    // CUSTOMER NAME VALIDATION
                    // ==================================

                    const customerName = document.getElementById(
                        'customer_name'
                    );

                    customerName.value =
                        customerName.value.trim();

                    if (customerName.value === '') {

                        customerName.focus();

                        if (typeof Swal !== 'undefined') {

                            Swal.fire({

                                icon: 'warning',

                                title: 'Data Belum Lengkap',

                                text: 'Nama Customer wajib diisi.',

                                confirmButtonText: 'Tutup'

                            });

                        } else {

                            window.alert(
                                'Nama Customer wajib diisi.'
                            );

                        }

                        return;

                    }

                    // ==================================
                    // SUBMIT FORM FUNCTION
                    // ==================================

                    function submitForm() {

                        isSubmitting = true;

                        // Hapus baris kontak yang seluruhnya kosong.

                        contactContainer.querySelectorAll(
                            '.contact-row'
                        ).forEach(function (row) {

                            if (!hasContactData(row)) {

                                row.remove();

                            }

                        });

                        // Susun kembali index sebelum dikirim.

                        updateContactIndexes();

                        if (saveButton) {

                            saveButton.disabled = true;

                            saveButton.innerHTML = `
                                <span class="spinner-border spinner-border-sm"
                                    role="status"
                                    aria-hidden="true">
                                </span>

                                Menyimpan...
                            `;

                        }

                        addContactButton.disabled = true;

                        contactContainer.querySelectorAll(
                            '.remove-contact'
                        ).forEach(function (button) {

                            button.disabled = true;

                        });

                        HTMLFormElement.prototype.submit.call(
                            form
                        );

                    }

                    // ==================================
                    // SAVE CONFIRMATION
                    // ==================================

                    if (typeof Swal === 'undefined') {

                        if (
                            window.confirm(
                                'Simpan data Customer ini?'
                            )
                        ) {

                            submitForm();

                        }

                        return;

                    }

                    Swal.fire({

                        title: 'Simpan Customer?',

                        text: 'Pastikan informasi Customer dan kontak sudah benar.',

                        icon: 'question',

                        showCancelButton: true,

                        confirmButtonText: 'Ya, Simpan',

                        cancelButtonText: 'Batal',

                        confirmButtonColor: '#f97316',

                        cancelButtonColor: '#6c757d',

                        reverseButtons: true

                    }).then(function (result) {

                        if (
                            result.isConfirmed
                            && !isSubmitting
                        ) {

                            submitForm();

                        }

                    });

                }
            );

        });

    </script>

@endpush
