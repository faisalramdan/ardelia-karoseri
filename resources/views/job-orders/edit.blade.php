@extends('layouts.larkon')
@section('title', 'Edit Job Order')
@section('content')
    <div class="page-title-box">
        <h4 class="mb-1">Edit Job Order</h4>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('job-orders.index') }}">Job Order</a></li>
            <li class="breadcrumb-item active">Edit Job Order</li>
        </ol>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">Perbarui informasi pengerjaan karoseri.</p>
        <a href="{{ route('job-orders.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><strong>Periksa kembali input Anda.</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if ($transactionLocks['has_transactions'])
        <div class="alert alert-warning">Job Order memiliki transaksi terkait. Beberapa informasi dikunci untuk menjaga
            konsistensi data.</div>
    @endif
    <form id="jo-form" method="POST" action="{{ route('job-orders.update', $jobOrder) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="row">
            <div class="col-xl-9">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Informasi Job Order</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label class="form-label">No. Job Order</label><input
                                    class="form-control bg-light" value="{{ $jobOrder->job_order_number }}" readonly></div>
                            <div class="col-md-6 mb-3">
                                <label for="job_order_date" class="form-label">Tanggal Job Order <span
                                        class="text-danger">*</span></label>
                                <input id="job_order_date" type="date"
                                    class="form-control {{ $errors->has('job_order_date') ? 'is-invalid' : '' }}"
                                    value="{{ $jobOrder->job_order_date->format('Y-m-d') }}" readonly>
                                @error('job_order_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label d-block">Jenis Project <span class="text-danger">*</span></label>
                                @foreach ($projectTypes as $key => $label)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="project_type" {{ $transactionLocks['lock_project'] ? 'disabled' : '' }} id="type-{{ $key }}"
                                            value="{{ $key }}" {{ ($transactionLocks['lock_project'] ? $jobOrder->project_type : old('project_type', $jobOrder->project_type)) === $key ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="type-{{ $key }}">{{ $label }}</label>
                                    </div>
                                @endforeach
                                @error('project_type')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 mb-3">
                                <label for="customer_id" class="form-label">Customer<span id="customer-required"
                                        class="text-danger"> *</span></label>
                                <input type="search" class="form-control form-control-sm mb-1"
                                    data-search-select="customer_id" placeholder="Cari Customer..."
                                    aria-label="Cari Customer">
                                <select id="customer_id" name="customer_id" {{ $transactionLocks['lock_customer'] ? 'disabled' : '' }}
                                    class="form-select {{ $errors->has('customer_id') ? 'is-invalid' : '' }}">
                                    <option value="">Pilih Customer</option>
                                    @foreach ($customers as $item)
                                        <option value="{{ $item->id }}"
                                            data-ppn="{{ $item->id === $jobOrder->customer_id && $jobOrder->ppn_status ? $jobOrder->ppn_status_label : $item->ppn_status_label }}"
                                            @selected((string) old('customer_id', $jobOrder->customer_id) === (string) $item->id)>
                                            {{ $item->customer_code . ' - ' . $item->customer_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('customer_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="order_number" class="form-label">No. Pemesanan</label>
                                <input id="order_number" name="order_number" {{ $transactionLocks['lock_customer'] ? 'disabled' : '' }} type="text"
                                    class="form-control {{ $errors->has('order_number') ? 'is-invalid' : '' }}"
                                    value="{{ ($transactionLocks['lock_customer'] ? $jobOrder->order_number : old('order_number', $jobOrder->order_number)) }}"
                                    maxlength="100">
                                @error('order_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sales_name" class="form-label">SPV / Sales</label>
                                <input id="sales_name" name="sales_name" type="text"
                                    class="form-control {{ $errors->has('sales_name') ? 'is-invalid' : '' }}"
                                    value="{{ old('sales_name', $jobOrder->sales_name) }}" maxlength="150">
                                @error('sales_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="request_date" class="form-label">Tanggal Surat / Permohonan</label>
                                <input id="request_date" name="request_date" {{ $transactionLocks['lock_customer'] ? 'disabled' : '' }} type="date"
                                    class="form-control {{ $errors->has('request_date') ? 'is-invalid' : '' }}"
                                    value="{{ ($transactionLocks['lock_customer'] ? $jobOrder->request_date?->format('Y-m-d') : old('request_date', $jobOrder->request_date?->format('Y-m-d'))) }}">
                                @error('request_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="consumer_name" class="form-label">Nama Konsumen</label>
                                <input id="consumer_name" name="consumer_name" type="text" maxlength="150"
                                    class="form-control @error('consumer_name') is-invalid @enderror"
                                    value="{{ old('consumer_name', $jobOrder->consumer_name) }}">
                                @error('consumer_name')
                                <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="ppn_display" class="form-label">Status Pajak Customer</label>
                                <input id="ppn_display" type="text" class="form-control bg-light" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Informasi Kendaraan</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="vehicle_brand" class="form-label">Merk Kendaraan <span
                                        class="text-danger">*</span></label>
                                <input id="vehicle_brand" name="vehicle_brand" {{ $transactionLocks['lock_vehicle'] ? 'disabled' : '' }} type="text"
                                    class="form-control {{ $errors->has('vehicle_brand') ? 'is-invalid' : '' }}"
                                    value="{{ ($transactionLocks['lock_vehicle'] ? $jobOrder->vehicle_brand : old('vehicle_brand', $jobOrder->vehicle_brand)) }}"
                                    required maxlength="100">
                                @error('vehicle_brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="vehicle_type" class="form-label">Tipe Unit</label>
                                <input id="vehicle_type" name="vehicle_type" {{ $transactionLocks['lock_vehicle'] ? 'disabled' : '' }} type="text"
                                    class="form-control {{ $errors->has('vehicle_type') ? 'is-invalid' : '' }}"
                                    value="{{ ($transactionLocks['lock_vehicle'] ? $jobOrder->vehicle_type : old('vehicle_type', $jobOrder->vehicle_type)) }}"
                                    maxlength="100">
                                @error('vehicle_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="vehicle_year" class="form-label">Tahun Kendaraan</label>
                                <input id="vehicle_year" name="vehicle_year" {{ $transactionLocks['lock_vehicle'] ? 'disabled' : '' }} type="number"
                                    class="form-control {{ $errors->has('vehicle_year') ? 'is-invalid' : '' }}"
                                    value="{{ ($transactionLocks['lock_vehicle'] ? $jobOrder->vehicle_year : old('vehicle_year', $jobOrder->vehicle_year)) }}"
                                    min="1900" max="{{ now()->year + 1 }}" step="1">
                                @error('vehicle_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="plate_number" class="form-label">No. Polisi</label>
                                <input id="plate_number" name="plate_number" type="text"
                                    class="form-control {{ $errors->has('plate_number') ? 'is-invalid' : '' }}"
                                    value="{{ old('plate_number', $jobOrder->plate_number) }}" maxlength="20">
                                @error('plate_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="chassis_number" class="form-label">No. Rangka</label>
                                <input id="chassis_number" name="chassis_number" {{ $transactionLocks['lock_vehicle'] ? 'disabled' : '' }} type="text"
                                    class="form-control {{ $errors->has('chassis_number') ? 'is-invalid' : '' }}"
                                    value="{{ ($transactionLocks['lock_vehicle'] ? $jobOrder->chassis_number : old('chassis_number', $jobOrder->chassis_number)) }}"
                                    maxlength="100">
                                @error('chassis_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="engine_number" class="form-label">No. Mesin</label>
                                <input id="engine_number" name="engine_number" {{ $transactionLocks['lock_vehicle'] ? 'disabled' : '' }} type="text"
                                    class="form-control {{ $errors->has('engine_number') ? 'is-invalid' : '' }}"
                                    value="{{ ($transactionLocks['lock_vehicle'] ? $jobOrder->engine_number : old('engine_number', $jobOrder->engine_number)) }}"
                                    maxlength="100">
                                @error('engine_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="unit_arrival_date" class="form-label">Tanggal Unit Masuk</label>
                                <input id="unit_arrival_date" name="unit_arrival_date" type="date"
                                    class="form-control {{ $errors->has('unit_arrival_date') ? 'is-invalid' : '' }}"
                                    value="{{ old('unit_arrival_date', $jobOrder->unit_arrival_date?->format('Y-m-d')) }}">
                                @error('unit_arrival_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="target_completion_date" class="form-label">Target Selesai</label>
                                <input id="target_completion_date" name="target_completion_date" type="date"
                                    class="form-control {{ $errors->has('target_completion_date') ? 'is-invalid' : '' }}"
                                    value="{{ old('target_completion_date', $jobOrder->target_completion_date?->format('Y-m-d')) }}">
                                @error('target_completion_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Informasi Pengerjaan</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="project_id" class="form-label">Project <span
                                        class="text-danger">*</span></label>
                                <input type="search" class="form-control form-control-sm mb-1"
                                    data-search-select="project_id" placeholder="Cari Project..." aria-label="Cari Project">
                                <select id="project_id" name="project_id" {{ $transactionLocks['lock_project'] ? 'disabled' : '' }} class="form-select {{ $errors->has('project_id') ? 'is-invalid' : '' }}"
                                    required>
                                    <option value="">Pilih Project</option>
                                    @foreach ($projects as $item)
                                        @if ((bool) $item->status || (string) $item->id === (string) $jobOrder->project_id)
                                            <option value="{{ $item->id }}" data-type="{{ $item->project_type }}" {{ (string) ($transactionLocks['lock_project'] ? $jobOrder->project_id : old('project_id', $jobOrder->project_id)) === (string) $item->id ? 'selected' : '' }}>
                                                {{ $item->project_code . ' - ' . $item->project_name }}{{ ((bool) $item->status) ? '' : ' (Nonaktif)' }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('project_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="pic_id" class="form-label">Pelaksana / PIC <span
                                        class="text-danger">*</span></label>
                                <input type="search" class="form-control form-control-sm mb-1" data-search-select="pic_id"
                                    placeholder="Cari Pelaksana / PIC..." aria-label="Cari Pelaksana / PIC">
                                <select id="pic_id" name="pic_id"
                                    class="form-select {{ $errors->has('pic_id') ? 'is-invalid' : '' }}" required>
                                    <option value="">Pilih Pelaksana / PIC</option>
                                    @foreach ($pics as $item)
                                        @if ((bool) $item->status || (string) $item->id === (string) $jobOrder->pic_id)
                                            <option value="{{ $item->id }}" {{ (string) old('pic_id', $jobOrder->pic_id) === (string) $item->id ? 'selected' : '' }}>
                                                {{ $item->pic_code . ' - ' . $item->pic_name }}{{ ((bool) $item->status) ? '' : ' (Nonaktif)' }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('pic_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @if ($canViewPrice)
                                <div class="col-md-6 mb-3">
                                    <label for="project_price" class="form-label">Harga Project (Rp) <span
                                            class="text-danger">*</span></label>
                                    <input id="project_price" name="project_price" {{ $canEditPrice ? '' : 'disabled' }}
                                        type="text" class="form-control {{ $errors->has('project_price') ? 'is-invalid' : '' }}"
                                        value="{{ $canEditPrice ? old('project_price', $jobOrder->project_price) : $jobOrder->project_price }}"
                                        required inputmode="decimal" maxlength="19" placeholder="Contoh: 25000000"
                                        pattern="[0-9]{1,16}([.][0-9]{1,2})?">
                                    @error('project_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 mb-3"><small class="text-muted">Masukkan harga tanpa pemisah ribuan. Gunakan
                                        titik untuk desimal. Rp0 diperbolehkan.</small></div>
                            @endif
                            @if ($canViewPrice)
                                @foreach (['karoseri_price' => 'Harga Karoseri', 'price_difference' => 'Selisih Harga (Komisi, Cashback)'] as $field => $label)
                                    <div class="col-md-6 mb-3">
                                        <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input id="{{ $field }}" name="{{ $field }}" type="text" inputmode="decimal"
                                                class="form-control @error($field) is-invalid @enderror"
                                                value="{{ old($field, $jobOrder->$field) }}" maxlength="19"
                                                pattern="[0-9]{1,16}([.][0-9]{1,2})?" @disabled(!$canEditPrice)>
                                        </div>
                                        @error($field)
                                        <div class="text-danger small">{{ $message }}</div> @enderror
                                    </div>
                                @endforeach
                            @endif
                            <div class="col-md-6 mb-3">
                                <label for="job_description" class="form-label">
                                    Deskripsi Pekerjaan <span class="text-danger">*</span>
                                </label>
                                <textarea id="job_description" name="job_description" rows="4" maxlength="10000" required
                                    class="form-control @error('job_description') is-invalid @enderror">{{ old('job_description', $jobOrder->job_description) }}</textarea>
                                @error('job_description')
                                <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12 mb-3"><label for="specification" class="form-label">Spesifikasi
                                    Pengerjaan</label><textarea id="specification" name="specification" class="form-control"
                                    rows="4"
                                    maxlength="10000">{{ old('specification', $jobOrder->specification) }}</textarea>
                                @error('specification')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                @if ($canAddDocuments)
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Tambah Dokumen Pendukung</h4><button type="button" id="add-document"
                                class="btn btn-sm btn-outline-primary">+ Tambah Dokumen</button>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">Opsional. PDF, JPG, JPEG, PNG, WebP. Maksimal 5 MB per file dan 10 file
                                per pengajuan.</p>
                            <div id="document-list">
                                @foreach (old('documents', []) as $key => $doc)
                                    <div class="document-row border rounded p-3 mb-3">
                                        <div class="d-flex justify-content-between mb-2"><strong>Dokumen</strong><button
                                                type="button" class="btn btn-sm btn-soft-danger remove-document">Hapus</button>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-md-6"><label class="form-label">Jenis Dokumen *</label><select
                                                    class="form-select" name="documents[{{ $key }}][document_type]" required>
                                                    <option value="">Pilih jenis</option>
                                                    @foreach ($documentTypes as $type => $label)
                                                        <option value="{{ $type }}" {{ ($doc['document_type'] ?? '') === $type ? 'selected' : '' }}>{{ $label }}</option>
                                                    @endforeach
                                                </select></div>
                                            <div class="col-md-6"><label class="form-label">Nama Dokumen</label><input
                                                    class="form-control" name="documents[{{ $key }}][document_name]" maxlength="255"
                                                    value="{{ $doc['document_name'] ?? '' }}"></div>
                                            <div class="col-md-6"><label class="form-label">File *</label><input type="file"
                                                    class="form-control" name="documents[{{ $key }}][file]"
                                                    accept=".pdf,.jpg,.jpeg,.png,.webp" required><small class="text-warning">Pilih
                                                    ulang file.</small></div>
                                            <div class="col-md-6"><label class="form-label">Keterangan</label><input
                                                    class="form-control" name="documents[{{ $key }}][description]" maxlength="2000"
                                                    value="{{ $doc['description'] ?? '' }}"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <p id="document-empty" class="text-muted mb-0">Belum ada dokumen ditambahkan.</p>
                        </div>
                    </div>
                @endif
            </div>
            <div class="col-xl-3">
                <div class="card sticky-top" style="top: 90px; z-index: 1;">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Aksi</h4>
                    </div>
                    <div class="card-body">
                        <label class="form-label">Status Job Order</label>
                        <div class="mb-3"><span class="badge bg-success-subtle text-success">Aktif</span></div>
                        <p class="small text-muted">Nomor dan tanggal Job Order tidak dapat diubah.</p>
                        <div class="d-grid gap-2"><button id="save-jo" type="submit" class="btn btn-primary">Simpan
                                Perubahan</button><a href="{{ route('job-orders.index') }}"
                                class="btn btn-outline-secondary">Batal</a></div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">Dokumen Tersimpan</h4>
        </div>
        <div class="card-body table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Dokumen</th>
                        <th>Jenis</th>
                        <th>Ukuran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jobOrder->documents as $document)
                        <tr>
                            <td>{{ $document->document_name }}<br><small
                                    class="text-muted">{{ $document->original_name }}</small></td>
                            <td>{{ $document->document_type_label }}</td>
                            <td>{{ $document->formatted_file_size }}</td>
                            <td>
                                @if (auth()->user()->can('job-orders.detail'))
                                    <a class="btn btn-sm btn-soft-primary"
                                        href="{{ route('job-orders.documents.download', [$jobOrder, $document]) }}">Unduh</a>
                                @endif
                                @if ($canDeleteDocuments)
                                    <form class="d-inline document-delete" method="POST"
                                        action="{{ route('job-orders.documents.destroy', [$jobOrder, $document]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-danger">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada dokumen yang dapat ditampilkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <small class="text-muted">Penghapusan dokumen diproses langsung, terpisah dari penyimpanan perubahan Job
                Order.</small>
        </div>
    </div>
    <template id="document-template">
        <div class="document-row border rounded p-3 mb-3">
            <div class="d-flex justify-content-between mb-2"><strong>Dokumen</strong><button type="button"
                    class="btn btn-sm btn-soft-danger remove-document">Hapus</button></div>
            <div class="row g-2">
                <div class="col-md-6"><label class="form-label">Jenis Dokumen *</label><select class="form-select"
                        data-field="document_type" required>
                        <option value="">Pilih jenis</option>
                        @foreach ($documentTypes as $type => $label)
                            <option value="{{ $type }}">{{ $label }}</option>
                        @endforeach
                    </select></div>
                <div class="col-md-6"><label class="form-label">Nama Dokumen</label><input class="form-control"
                        data-field="document_name" maxlength="255" placeholder="Opsional"></div>
                <div class="col-md-6"><label class="form-label">File *</label><input type="file" class="form-control"
                        data-field="file" accept=".pdf,.jpg,.jpeg,.png,.webp" required></div>
                <div class="col-md-6"><label class="form-label">Keterangan</label><input class="form-control"
                        data-field="description" maxlength="2000"></div>
            </div>
        </div>
    </template>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('jo-form');
            const customer = document.getElementById('customer_id');
            const project = document.getElementById('project_id');
            const searches = [...form.querySelectorAll('[data-search-select]')];
            const options = new Map(searches.map(input => {
                const select = document.getElementById(input.dataset.searchSelect);
                return [select.id, [...select.options].slice(1).map(option => option.cloneNode(true))];
            }));
            function type() { return form.querySelector('[name="project_type"]:checked')?.value || ''; }
            function filter(input, reset = false) {
                const select = document.getElementById(input.dataset.searchSelect);
                const selected = reset ? '' : select.value;
                const term = input.value.trim().toLowerCase();
                const placeholder = select.options[0].cloneNode(true);
                select.replaceChildren(placeholder);
                for (const option of options.get(select.id)) {
                    if (select === project && !select.disabled && option.dataset.type !== type() && !(option.value === selected && !reset)) continue;
                    if (option.value !== selected && !option.textContent.toLowerCase().includes(term)) continue;
                    select.append(option.cloneNode(true));
                }
                select.value = selected;
                if (select.selectedIndex < 0) select.selectedIndex = 0;
            }
            searches.forEach(input => {
                if (document.getElementById(input.dataset.searchSelect).disabled) input.disabled = true;
                else input.addEventListener('input', () => filter(input));
            });
            function updateType(reset) {
                customer.required = !customer.disabled && type() !== 'internal_service';
                document.getElementById('customer-required').hidden = !customer.required;
                const input = searches.find(el => el.dataset.searchSelect === 'project_id');
                if (reset) input.value = '';
                if (!project.disabled) filter(input, reset);
            }
            form.querySelectorAll('[name="project_type"]').forEach(radio => radio.addEventListener('change', () => updateType(true)));
            updateType(false);
            const date = document.getElementById('job_order_date');
            const arrival = document.getElementById('unit_arrival_date');
            const target = document.getElementById('target_completion_date');
            function updateDates() { target.min = [date.value, arrival.value].sort().pop() || ''; }
            date.addEventListener('change', updateDates);
            arrival.addEventListener('change', updateDates);
            updateDates();
            const customerSelect = document.getElementById('customer_id');
            const ppnDisplay = document.getElementById('ppn_display');
            function updatePpn() {
                ppnDisplay.value = customerSelect.selectedOptions[0]?.dataset.ppn || '';
            }
            customerSelect.addEventListener('change', updatePpn);
            updatePpn();
            const list = document.getElementById('document-list');
            const add = document.getElementById('add-document');
            const empty = document.getElementById('document-empty');
            if (list && add && empty) {
                function refreshDocuments() {
                    const rows = [...list.querySelectorAll('.document-row')];
                    rows.forEach((row, index) => row.querySelectorAll('[data-field], [name]').forEach(input => {
                        const field = input.dataset.field || input.name.match(/\[([^\]]+)\]$/)?.[1];
                        if (field) input.name = `documents[${index}][${field}]`;
                    }));
                    add.disabled = rows.length >= 10;
                    empty.hidden = rows.length > 0;
                }
                add.addEventListener('click', () => {
                    if (list.children.length >= 10) return;
                    list.append(document.getElementById('document-template').content.cloneNode(true));
                    refreshDocuments();
                });
                list.addEventListener('click', event => {
                    const button = event.target.closest('.remove-document');
                    if (button) { button.closest('.document-row').remove(); refreshDocuments(); }
                });
                list.addEventListener('change', event => {
                    const input = event.target;
                    if (input.type !== 'file') return;
                    const file = input.files[0];
                    input.setCustomValidity(file && file.size > 5 * 1024 * 1024 ? 'Ukuran file maksimal 5 MB.' : '');
                    if (!input.checkValidity()) input.reportValidity();
                });
                refreshDocuments();
            }
            document.querySelectorAll('.document-delete').forEach(form => form.addEventListener('submit', event => {
                if (!confirm('Hapus dokumen ini secara permanen?')) event.preventDefault();
            }));
            const save = document.getElementById('save-jo');
            form.addEventListener('submit', event => {
                if (save.disabled) { event.preventDefault(); return; }
                save.disabled = true;
                save.textContent = 'Menyimpan...';
            });
            window.addEventListener('pageshow', () => { save.disabled = false; save.textContent = 'Simpan Perubahan'; });
        });
    </script>
@endpush