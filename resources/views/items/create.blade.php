@extends('layouts.larkon')

@section('title', 'Tambah Barang Baru')

@section('content')
    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Tambah Barang Baru</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('items.index') }}">Master Barang</a>
                    </li>
                    <li class="breadcrumb-item active">Tambah Barang</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Validasi Error --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Data belum dapat disimpan.</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-1">Informasi Barang</h4>
                    <p class="text-muted mb-0">
                        Masukkan informasi barang yang akan ditambahkan.
                    </p>
                </div>

                <div class="card-body">
                    <form action="{{ route('items.store') }}" method="POST" id="item-create-form">
                        @csrf

                        <div class="row">
                            {{-- SKU --}}
                            <div class="mb-3">
                                <label for="sku" class="form-label">
                                    Kode Barang <span class="text-danger">*</span>
                                </label>

                                <input type="text" class="form-control bg-light @error('sku') is-invalid @enderror" id="sku"
                                    name="sku" value="{{ old('sku') }}" placeholder="Otomatis berdasarkan nama barang"
                                    readonly required>

                                <div id="sku-feedback" class="form-text text-muted">
                                    Kode barang dibuat otomatis berdasarkan nama barang.
                                </div>

                                @error('sku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Nama Barang --}}
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    Nama Barang <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Masukkan nama barang" required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Kriteria --}}
                            <div class="col-md-6 mb-3">
                                <label for="criteria_id" class="form-label">
                                    Kriteria / Kategori <span class="text-danger">*</span>
                                </label>

                                <select id="criteria_id" name="criteria_id"
                                    class="form-select @error('criteria_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kriteria --</option>

                                    @foreach ($criterias as $criteria)
                                        <option value="{{ $criteria->id }}" @selected(old('criteria_id') == $criteria->id)>
                                            {{ $criteria->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('criteria_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Satuan --}}
                            <div class="col-md-6 mb-3">
                                <label for="unit_id" class="form-label">
                                    Satuan <span class="text-danger">*</span>
                                </label>

                                <select id="unit_id" name="unit_id"
                                    class="form-select @error('unit_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Satuan --</option>

                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}" @selected(old('unit_id') == $unit->id)>
                                            {{ $unit->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('unit_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                        </div>

                        <hr class="my-4">

                        {{-- Tombol Aksi --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('items.index') }}" class="btn btn-light">
                                <iconify-icon icon="solar:arrow-left-linear" class="align-middle me-1"></iconify-icon>
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary" id="btn-save" disabled>
                                <iconify-icon icon="solar:diskette-bold" class="align-middle me-1"></iconify-icon>
                                Simpan Barang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Panel Informasi --}}
        <div class="col-12 col-xl-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="avatar-md bg-primary-subtle rounded">
                            <iconify-icon icon="solar:box-bold-duotone"
                                class="fs-32 text-primary avatar-title"></iconify-icon>
                        </div>

                        <div>
                            <h5 class="mb-1">Petunjuk Pengisian</h5>
                            <p class="text-muted mb-0">
                                Lengkapi SKU, nama barang, satuan, serta kriteria jika tersedia.
                            </p>
                        </div>
                    </div>

                    <hr>

                    <ul class="text-muted ps-3 mb-0">
                        <li class="mb-2">
                            SKU digunakan sebagai kode identifikasi barang.
                        </li>
                        <li class="mb-2">
                            Pilih satuan yang sesuai dengan barang.
                        </li>
                        <li>
                            Stok awal diisi sesuai kondisi persediaan saat barang dibuat.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const form = document.getElementById('item-create-form');
            const nameInput = document.getElementById('name');
            const skuInput = document.getElementById('sku');
            const skuFeedback = document.getElementById('sku-feedback');
            const saveButton = document.getElementById('btn-save');

            const generateUrl = @json(route('items.generate-sku', [], false));

            let debounceTimer = null;
            let abortController = null;
            let requestVersion = 0;
            let skuAvailable = false;

            /**
             * Mengatur status feedback SKU.
             */
            function setFeedback(message, status = 'default') {

                skuInput.classList.remove(
                    'is-valid',
                    'is-invalid'
                );

                skuFeedback.classList.remove(
                    'text-muted',
                    'text-success',
                    'text-danger',
                    'text-primary'
                );

                skuFeedback.textContent = message;

                switch (status) {

                    case 'success':
                        skuInput.classList.add('is-valid');
                        skuFeedback.classList.add('text-success');
                        break;

                    case 'error':
                        skuInput.classList.add('is-invalid');
                        skuFeedback.classList.add('text-danger');
                        break;

                    case 'loading':
                        skuFeedback.classList.add('text-primary');
                        break;

                    default:
                        skuFeedback.classList.add('text-muted');
                        break;
                }
            }

            /**
             * Mengatur status tombol simpan.
             */
            function setAvailable(available) {

                skuAvailable = available;
                saveButton.disabled = !available;
            }

            /**
             * Generate dan cek kode barang.
             */
            async function generateSku(name, version) {

                const controller = new AbortController();

                abortController = controller;

                try {

                    const url = new URL(
                        generateUrl,
                        window.location.origin
                    );

                    url.searchParams.set('name', name);

                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        cache: 'no-store',
                        signal: controller.signal
                    });

                    if (!response.ok) {

                        const errorResponse = await response.text();

                        console.error('HTTP Status:', response.status);
                        console.error('Response URL:', response.url);
                        console.error('Response Server:', errorResponse);

                        throw new Error(`HTTP Error ${response.status}`);
                    }

                    const data = await response.json();

                    // Abaikan response dari nama barang sebelumnya.
                    if (version !== requestVersion) {
                        return;
                    }


                    skuInput.value = data.sku || '';

                    if (data.available === true && data.sku) {

                        setFeedback(
                            data.message || 'Kode barang tersedia.',
                            'success'
                        );

                        setAvailable(true);

                    } else {

                        setFeedback(
                            data.message || 'Kode barang tidak tersedia.',
                            'error'
                        );

                        setAvailable(false);
                    }

                } catch (error) {

                    if (
                        error.name === 'AbortError' ||
                        version !== requestVersion
                    ) {
                        return;
                    }

                    console.error('Generate SKU Error:', error);

                    skuInput.value = '';

                    setFeedback(
                        'Gagal memeriksa kode barang: ' + error.message,
                        'error'
                    );

                    setAvailable(false);

                } finally {

                    if (abortController === controller) {
                        abortController = null;
                    }
                }
            }

            /**
             * Proses ketika nama barang berubah.
             */
            function handleNameChange() {

                clearTimeout(debounceTimer);

                requestVersion++;

                if (abortController) {
                    abortController.abort();
                    abortController = null;
                }

                const name = nameInput.value.trim();
                const version = requestVersion;

                skuInput.value = '';

                setAvailable(false);

                if (!name) {

                    setFeedback(
                        'Kode barang dibuat otomatis berdasarkan nama barang.'
                    );

                    return;
                }

                setFeedback(
                    'Sedang membuat dan memeriksa kode barang...',
                    'loading'
                );

                // Tunggu 400 ms setelah user berhenti mengetik.
                debounceTimer = setTimeout(function () {

                    generateSku(name, version);

                }, 400);
            }

            /**
             * Generate otomatis ketika mengetik nama barang.
             */
            nameInput.addEventListener(
                'input',
                handleNameChange
            );

            /**
             * Proteksi tambahan saat submit form.
             */
            form.addEventListener('submit', function (event) {

                if (!skuAvailable || !skuInput.value.trim()) {

                    event.preventDefault();

                    return;
                }

                saveButton.disabled = true;
            });

            /**
             * Generate ulang jika terdapat old input
             * setelah validasi backend gagal.
             */
            handleNameChange();

        });
    </script>
@endpush