
@extends('layouts.larkon')

@section('title', 'Edit Customer')

@section('content')

    {{-- ========================================== --}}
    {{-- PAGE TITLE & BREADCRUMB --}}
    {{-- ========================================== --}}

    <div class="row">
        <div class="col-12">

            <div class="page-title-box d-flex align-items-center justify-content-between">

                <h4 class="mb-0 fw-semibold">
                    Edit Customer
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
                        Edit Customer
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
                        Perubahan Customer belum dapat disimpan.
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
    {{-- PREPARE CUSTOMER CONTACTS --}}
    {{-- ========================================== --}}

    @php

        // Kontak yang saat ini tersimpan di database.

        $savedContacts = $customer->contacts
            ->map(fn($contact) => [
                'id' => $contact->id,
                'contact_name' => $contact->contact_name,
                'position' => $contact->position,
                'phone' => $contact->phone,
            ])
            ->values()
            ->toArray();

        // Jika validasi gagal, gunakan data dari request.
        // Jangan mengambil ulang kontak yang sudah
        // dihapus pengguna dari form.

        if (session()->hasOldInput('contacts_submitted')) {

            $formContacts = old('contacts', []);

        } else {

            $formContacts = $savedContacts;

        }

        if (!is_array($formContacts)) {
            $formContacts = [];
        }

        $formContacts = array_values(
            array_filter($formContacts, 'is_array')
        );

        // Helper untuk menghindari error ketika old input
        // berisi format yang tidak sesuai.

        $safeValue = static function ($value) {

            return is_scalar($value)
                ? (string) $value
                : '';

        };

        $savedContactIds = $customer->contacts
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->values()
            ->toArray();

    @endphp

    {{-- ========================================== --}}
    {{-- FORM EDIT CUSTOMER --}}
    {{-- ========================================== --}}

    <form action="{{ route('customers.update', $customer->id) }}"
        method="POST"
        id="customer-form">

        @csrf
        @method('PUT')

        {{-- Marker sinkronisasi kontak --}}

        <input type="hidden"
            name="contacts_submitted"
            value="1">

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
                            Perbarui informasi utama Customer.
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
                                            @selected(old('customer_type', $customer->customer_type) === $value)>

                                            {{ $label }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('customer_type')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                                @if (!$customer->customer_type)

                                    <small class="text-warning">

                                        Customer ini belum memiliki jenis.
                                        Silakan pilih jenis Customer.

                                    </small>

                                @endif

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
                                        class="form-control bg-light-subtle"
                                        value="{{ $customer->customer_code }}"
                                        readonly>

                                    <span class="input-group-text bg-light-subtle">

                                        <iconify-icon
                                            icon="solar:lock-keyhole-linear"
                                            class="fs-18 text-muted">
                                        </iconify-icon>

                                    </span>

                                </div>

                                <small class="text-muted">

                                    Kode Customer tidak dapat diubah.

                                </small>

                                @error('customer_code')

                                    <div class="text-danger fs-12 mt-1">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            {{-- CUSTOMER NAME --}}
                            <div class="col-md-6">
                                <label for="customer_name" class="form-label">
                                    Nama Customer <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="customer_name" id="customer_name"
                                    class="form-control @error('customer_name') is-invalid @enderror"
                                    value="{{ old('customer_name', $customer->customer_name) }}"
                                    placeholder="Masukkan Nama Customer"
                                    maxlength="255" required>
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- EMAIL --}}
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $customer->email) }}"
                                    placeholder="Masukkan Email"
                                    maxlength="255">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- PHONE + STATUS PAJAK --}}
                            <div class="col-md-6">
                                <label for="phone" class="form-label">No Telepon/Whatsapp</label>
                                <input type="tel" name="phone" id="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', $customer->phone) }}"
                                    placeholder="Masukkan No Telepon/Whatsapp"
                                    maxlength="30">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div class="mt-3">
                                    <span class="form-label d-block">
                                        Status Pajak <span class="text-danger">*</span>
                                    </span>

                                    @foreach (\App\Models\Customer::PPN_STATUSES as $value => $label)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="ppn_status" id="ppn_{{ $value }}"
                                                value="{{ $value }}" required
                                                @checked(old('ppn_status', $customer->ppn_status) === $value)>
                                            <label class="form-check-label" for="ppn_{{ $value }}">
                                                {{ $label }}
                                            </label>
                                        </div>
                                    @endforeach

                                    @error('ppn_status')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- ADDRESS --}}
                            <div class="col-md-6">
                                <label for="address" class="form-label">
                                    Alamat <span class="text-danger">*</span>
                                </label>
                                <textarea name="address" id="address" rows="4"
                                    class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Masukkan Alamat" required>{{ old('address', $customer->address) }}</textarea>
                                <small class="text-muted fst-italic">Alamat untuk Penagihan Invoice</small>
                                @error('address')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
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
                                    placeholder="Masukkan catatan tambahan jika diperlukan">{{ $safeValue(old('notes', $customer->notes)) }}</textarea>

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
                                Kelola informasi kontak yang dapat dihubungi.
                            </p>

                        </div>

                        <span class="badge bg-primary-subtle text-primary"
                            id="contact-counter">

                            {{ count($formContacts) }} Kontak

                        </span>

                    </div>

                    <div class="card-body">

                        {{-- CONTACT VALIDATION --}}

                        @error('contacts')

                            <div class="alert alert-danger py-2">

                                {{ $message }}

                            </div>

                        @enderror

                        @error('contacts_submitted')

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
                        {{-- CONTACT CONTAINER --}}
                        {{-- ============================== --}}

                        <div id="contact-container">

                            @foreach ($formContacts as $index => $contact)

                                <div class="contact-row mb-2"
                                    data-contact-index="{{ $index }}">

                                    {{-- ================== --}}
                                    {{-- CONTACT ID --}}
                                    {{-- ================== --}}

                                    <input type="hidden"
                                        name="contacts[{{ $index }}][id]"
                                        class="contact-id"
                                        value="{{ $safeValue($contact['id'] ?? null) }}">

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
                                                value="{{ $safeValue($contact['contact_name'] ?? null) }}"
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
                                                value="{{ $safeValue($contact['position'] ?? null) }}"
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
                                                value="{{ $safeValue($contact['phone'] ?? null) }}"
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

                                    {{-- CONTACT ID ERROR --}}

                                    @error('contacts.' . $index . '.id')

                                        <div class="text-danger fs-12 mt-1">

                                            {{ $message }}

                                        </div>

                                    @enderror

                                    @error('contacts.' . $index)

                                        <div class="text-danger fs-12 mt-1">

                                            {{ $message }}

                                        </div>

                                    @enderror

                                </div>

                            @endforeach

                        </div>

                        {{-- ============================== --}}
                        {{-- EMPTY CONTACT STATE --}}
                        {{-- ============================== --}}

                        <div id="contact-empty-state"
                            class="customer-contact-empty text-center py-3 mb-3 {{ count($formContacts) > 0 ? 'd-none' : '' }}">

                            <iconify-icon
                                icon="solar:users-group-rounded-linear"
                                class="text-muted mb-1"
                                style="font-size: 32px;">
                            </iconify-icon>

                            <p class="text-muted fs-13 mb-0">

                                Belum ada kontak Customer.

                            </p>

                        </div>

                        {{-- ============================== --}}
                        {{-- REMOVED CONTACT INFORMATION --}}
                        {{-- ============================== --}}

                        <div id="removed-contact-alert"
                            class="alert alert-warning d-none py-2 mt-3 mb-2">

                            <div class="d-flex align-items-start gap-2">

                                <iconify-icon
                                    icon="solar:info-circle-linear"
                                    class="fs-18 flex-shrink-0">
                                </iconify-icon>

                                <span class="fs-13"
                                    id="removed-contact-message">
                                </span>

                            </div>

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

                                Perubahan kontak disimpan bersamaan
                                dengan perubahan Customer.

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

                            @can('customers.edit')

                                <button type="submit"
                                    class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2"
                                    id="save-customer">

                                    <iconify-icon
                                        icon="solar:diskette-linear"
                                        class="fs-18">
                                    </iconify-icon>

                                    Simpan Perubahan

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

                        @if ($customer->isActive())

                            <div class="d-flex align-items-center gap-2 mb-2">

                                <span class="customer-status-dot bg-success"></span>

                                <span class="badge bg-success-subtle text-success">

                                    Aktif

                                </span>

                            </div>

                            <p class="text-muted fs-13 mb-2">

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

                            <p class="text-muted fs-13 mb-2">

                                Customer tidak dapat digunakan
                                untuk transaksi baru.

                            </p>

                        @else

                            <div class="d-flex align-items-center gap-2 mb-2">

                                <span class="customer-status-dot bg-secondary"></span>

                                <span class="badge bg-secondary-subtle text-secondary">

                                    Tidak Diketahui

                                </span>

                            </div>

                        @endif

                        <small class="text-muted">

                            Perubahan status dilakukan melalui
                            halaman daftar Customer.

                        </small>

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

                                Kode Customer tidak dapat diubah
                                untuk menjaga konsistensi data.

                            </div>

                        </div>

                        <div class="d-flex align-items-start gap-2 mb-3">

                            <iconify-icon
                                icon="solar:users-group-rounded-linear"
                                class="text-primary fs-20 flex-shrink-0">
                            </iconify-icon>

                            <div class="fs-13 text-muted">

                                Kontak lama dapat diperbarui atau
                                dihapus, dan kontak baru dapat
                                ditambahkan.

                            </div>

                        </div>

                        <div class="d-flex align-items-start gap-2">

                            <iconify-icon
                                icon="solar:history-linear"
                                class="text-primary fs-20 flex-shrink-0">
                            </iconify-icon>

                            <div class="fs-13 text-muted">

                                Perubahan informasi Customer tidak
                                menghapus transaksi yang sudah ada.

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

            {{-- Kontak baru belum memiliki ID --}}

            <input type="hidden"
                class="contact-id"
                value="">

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

            const form = document.getElementById(
                'customer-form'
            );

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

            const removedContactAlert = document.getElementById(
                'removed-contact-alert'
            );

            const removedContactMessage = document.getElementById(
                'removed-contact-message'
            );

            const saveButton = document.getElementById(
                'save-customer'
            );

            // ID kontak yang tersimpan di database.

            const originalContactIds = new Set(
                @json($savedContactIds)
            );

            let isSubmitting = false;

            let isConfirming = false;

            // ======================================
            // UPDATE CONTACT INDEX
            // ======================================

            function updateContactIndexes() {

                const rows = contactContainer.querySelectorAll(
                    '.contact-row'
                );

                rows.forEach(function (row, index) {

                    row.dataset.contactIndex = index;

                    row.querySelector('.contact-id').name =
                        `contacts[${index}][id]`;

                    row.querySelector('.contact-name').name =
                        `contacts[${index}][contact_name]`;

                    row.querySelector('.contact-position').name =
                        `contacts[${index}][position]`;

                    row.querySelector('.contact-phone').name =
                        `contacts[${index}][phone]`;

                });

            }

            // ======================================
            // GET CONTACT ID
            // ======================================

            function getContactId(row) {

                return row.querySelector(
                    '.contact-id'
                ).value.trim();

            }

            // ======================================
            // CHECK CONTACT CONTENT
            // ======================================

            function hasContactData(row) {

                const id = getContactId(row);

                const name = row.querySelector(
                    '.contact-name'
                ).value.trim();

                const position = row.querySelector(
                    '.contact-position'
                ).value.trim();

                const phone = row.querySelector(
                    '.contact-phone'
                ).value.trim();

                // Kontak lama tetap dianggap memiliki data
                // walaupun seluruh field dikosongkan.

                return id !== ''
                    || name !== ''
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
            // GET REMOVED CONTACT IDS
            // ======================================

            function getRemovedContactIds() {

                const currentIds = new Set();

                contactContainer.querySelectorAll(
                    '.contact-row'
                ).forEach(function (row) {

                    const id = getContactId(row);

                    if (id !== '') {

                        currentIds.add(id);

                    }

                });

                return Array.from(
                    originalContactIds
                ).filter(function (id) {

                    return !currentIds.has(id);

                });

            }

            // ======================================
            // UPDATE REMOVED CONTACT INFORMATION
            // ======================================

            function updateRemovedContactInformation() {

                const removedIds = getRemovedContactIds();

                if (removedIds.length > 0) {

                    removedContactAlert.classList.remove(
                        'd-none'
                    );

                    removedContactMessage.textContent =
                        `${removedIds.length} kontak lama akan dihapus setelah perubahan disimpan.`;

                } else {

                    removedContactAlert.classList.add(
                        'd-none'
                    );

                    removedContactMessage.textContent = '';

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

                updateRemovedContactInformation();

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

                    if (isSubmitting || isConfirming) {
                        return;
                    }

                    addContact();

                }
            );

            // ======================================
            // REMOVE CONTACT FUNCTION
            // ======================================

            function removeContact(row) {

                row.remove();

                updateContactIndexes();

                updateContactCounter();

            }

            // ======================================
            // REMOVE CONTACT EVENT
            // ======================================

            contactContainer.addEventListener(
                'click',
                function (event) {

                    const button = event.target.closest(
                        '.remove-contact'
                    );

                    if (
                        !button
                        || isSubmitting
                        || isConfirming
                    ) {

                        return;

                    }

                    const row = button.closest(
                        '.contact-row'
                    );

                    if (!row) {

                        return;

                    }

                    const contactId = getContactId(row);

                    const contactName = row.querySelector(
                        '.contact-name'
                    ).value.trim();

                    // Kontak baru belum tersimpan.
                    // Langsung hapus dari form.

                    if (contactId === '') {

                        removeContact(row);

                        return;

                    }

                    // Kontak lama memerlukan konfirmasi.

                    const message =
                        `Kontak ${contactName || 'ini'} akan dihapus secara permanen setelah perubahan Customer disimpan.`;

                    if (typeof Swal === 'undefined') {

                        if (window.confirm(message)) {

                            removeContact(row);

                        }

                        return;

                    }

                    isConfirming = true;

                    Swal.fire({

                        title: 'Hapus Kontak?',

                        text: message,

                        icon: 'warning',

                        showCancelButton: true,

                        confirmButtonText: 'Ya, Hapus',

                        cancelButtonText: 'Batal',

                        confirmButtonColor: '#dc3545',

                        cancelButtonColor: '#6c757d',

                        reverseButtons: true

                    }).then(function (result) {

                        if (result.isConfirmed) {

                            removeContact(row);

                        }

                    }).finally(function () {

                        isConfirming = false;

                    });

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

                    event.target.classList.remove(
                        'is-invalid'
                    );

                    updateContactValidation(row);

                    updateContactCounter();

                }
            );

            // ======================================
            // INITIAL CONTACT ROWS
            // ======================================

            const existingRows = contactContainer.querySelectorAll(
                '.contact-row'
            );

            if (existingRows.length === 0) {

                // Tampilkan satu baris kosong
                // seperti halaman Create.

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

                    if (isSubmitting || isConfirming) {

                        return;

                    }

                    // ==================================
                    // VALIDATE CUSTOMER NAME
                    // ==================================

                    const customerName = document.getElementById(
                        'customer_name'
                    );

                    customerName.value =
                        customerName.value.trim();

                    // ==================================
                    // VALIDATE CONTACTS
                    // ==================================

                    contactContainer.querySelectorAll(
                        '.contact-row'
                    ).forEach(function (row) {

                        updateContactValidation(row);

                    });

                    if (!form.reportValidity()) {

                        return;

                    }

                    // ==================================
                    // REMOVED CONTACT INFORMATION
                    // ==================================

                    const removedIds = getRemovedContactIds();

                    let confirmationMessage =
                        'Pastikan perubahan informasi Customer dan kontak sudah benar.';

                    if (removedIds.length > 0) {

                        confirmationMessage +=
                            ` ${removedIds.length} kontak lama akan dihapus secara permanen.`;

                    }

                    // ==================================
                    // SUBMIT FORM FUNCTION
                    // ==================================

                    function submitForm() {

                        if (isSubmitting) {

                            return;

                        }

                        // Validasi ulang sebelum submit.

                        contactContainer.querySelectorAll(
                            '.contact-row'
                        ).forEach(function (row) {

                            updateContactValidation(row);

                        });

                        if (!form.reportValidity()) {

                            return;

                        }

                        isSubmitting = true;

                        // Hapus kontak baru yang kosong.
                        // Kontak lama tidak boleh dihapus
                        // otomatis hanya karena field kosong.

                        contactContainer.querySelectorAll(
                            '.contact-row'
                        ).forEach(function (row) {

                            if (
                                getContactId(row) === ''
                                && !hasContactData(row)
                            ) {

                                row.remove();

                            }

                        });

                        // Susun kembali index request.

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
                    // FALLBACK CONFIRMATION
                    // ==================================

                    if (typeof Swal === 'undefined') {

                        if (
                            window.confirm(
                                confirmationMessage
                            )
                        ) {

                            submitForm();

                        }

                        return;

                    }

                    // ==================================
                    // SWEETALERT CONFIRMATION
                    // ==================================

                    isConfirming = true;

                    Swal.fire({

                        title: 'Simpan Perubahan?',

                        text: confirmationMessage,

                        icon: removedIds.length > 0
                            ? 'warning'
                            : 'question',

                        showCancelButton: true,

                        confirmButtonText: 'Ya, Simpan',

                        cancelButtonText: 'Batal',

                        confirmButtonColor: '#f97316',

                        cancelButtonColor: '#6c757d',

                        reverseButtons: true

                    }).then(function (result) {

                        if (result.isConfirmed) {

                            submitForm();

                        }

                    }).finally(function () {

                        isConfirming = false;

                    });

                }
            );

        });

    </script>

@endpush
