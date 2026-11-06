@extends('layouts.larkon')

@section('title', 'Website Setting')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-1">Website Setting</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">Pengaturan</li>
                    <li class="breadcrumb-item active">Website Setting</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Alert Success --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <iconify-icon icon="solar:check-circle-bold" class="me-1"></iconify-icon>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Alert Error --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('website-settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            {{-- WEBSITE INFORMATION --}}
            <div class="col-xl-8 col-lg-7">

                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title mb-1">
                            <iconify-icon icon="solar:global-bold" class="me-1"></iconify-icon>
                            Website Information
                        </h4>
                        <p class="text-muted mb-0">
                            Informasi identitas dan kontak website.
                        </p>
                    </div>

                    <div class="card-body">

                        {{-- Name --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Website Name <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $setting->name) }}" placeholder="Masukkan nama website" required>

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            {{-- Email --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>

                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $setting->email) }}" placeholder="email@example.com">

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Phone --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>

                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', $setting->phone) }}" placeholder="08xxxxxxxxxx">

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label class="form-label">Description</label>

                            <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                rows="4"
                                placeholder="Masukkan deskripsi website">{{ old('description', $setting->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Address --}}
                        <div class="mb-3">
                            <label class="form-label">Address</label>

                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3"
                                placeholder="Masukkan alamat">{{ old('address', $setting->address) }}</textarea>

                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- WEBSITE ASSETS --}}
                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title mb-1">
                            <iconify-icon icon="solar:gallery-bold" class="me-1"></iconify-icon>
                            Website Assets
                        </h4>
                        <p class="text-muted mb-0">
                            Kelola logo website dan favicon.
                        </p>
                    </div>

                    <div class="card-body">

                        {{-- Website Logo --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Website Logo</label>

                            <div class="border rounded p-3 mb-2 text-center">
                                <img id="website_logo_preview"
                                    src="{{ $setting->website_logo ? asset('storage/' . $setting->website_logo) : '' }}"
                                    alt="Website Logo" style="max-width: 220px; max-height: 100px; object-fit: contain;
                                        {{ $setting->website_logo ? '' : 'display:none;' }}">

                                <div id="website_logo_placeholder" class="text-muted py-3"
                                    style="{{ $setting->website_logo ? 'display:none;' : '' }}">
                                    <iconify-icon icon="solar:gallery-add-linear" style="font-size: 35px;"></iconify-icon>
                                    <p class="mb-0 mt-2">Belum ada Website Logo</p>
                                </div>
                            </div>

                            <input type="file" name="website_logo"
                                class="form-control @error('website_logo') is-invalid @enderror"
                                accept=".jpg,.jpeg,.png,.webp"
                                onchange="previewImage(this, 'website_logo_preview', 'website_logo_placeholder')">

                            <small class="text-muted">
                                Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                            </small>

                            @error('website_logo')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        {{-- Footer Logo --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Footer Logo</label>

                            <div class="border rounded p-3 mb-2 text-center">
                                <img id="footer_logo_preview"
                                    src="{{ $setting->footer_logo ? asset('storage/' . $setting->footer_logo) : '' }}"
                                    alt="Footer Logo" style="max-width: 220px; max-height: 100px; object-fit: contain;
                                        {{ $setting->footer_logo ? '' : 'display:none;' }}">

                                <div id="footer_logo_placeholder" class="text-muted py-3"
                                    style="{{ $setting->footer_logo ? 'display:none;' : '' }}">
                                    <iconify-icon icon="solar:gallery-add-linear" style="font-size: 35px;"></iconify-icon>
                                    <p class="mb-0 mt-2">Belum ada Footer Logo</p>
                                </div>
                            </div>

                            <input type="file" name="footer_logo"
                                class="form-control @error('footer_logo') is-invalid @enderror"
                                accept=".jpg,.jpeg,.png,.webp"
                                onchange="previewImage(this, 'footer_logo_preview', 'footer_logo_placeholder')">

                            <small class="text-muted">
                                Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                            </small>

                            @error('footer_logo')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        {{-- Favicon --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Favicon</label>

                            <div class="border rounded p-3 mb-2 text-center">
                                <img id="favicon_preview"
                                    src="{{ $setting->favicon ? asset('storage/' . $setting->favicon) : '' }}" alt="Favicon"
                                    style="width: 64px; height: 64px; object-fit: contain;
                                        {{ $setting->favicon ? '' : 'display:none;' }}">

                                <div id="favicon_placeholder" class="text-muted py-2"
                                    style="{{ $setting->favicon ? 'display:none;' : '' }}">
                                    <iconify-icon icon="solar:gallery-add-linear" style="font-size: 35px;"></iconify-icon>
                                    <p class="mb-0 mt-2">Belum ada Favicon</p>
                                </div>
                            </div>

                            <input type="file" name="favicon" class="form-control @error('favicon') is-invalid @enderror"
                                accept=".jpg,.jpeg,.png,.webp,.ico"
                                onchange="previewImage(this, 'favicon_preview', 'favicon_placeholder')">

                            <small class="text-muted">
                                Format JPG, JPEG, PNG, WEBP, ICO. Maksimal 1 MB.
                            </small>

                            @error('favicon')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

            </div>

            {{-- RIGHT: AUDIT INFORMATION --}}
            <div class="col-xl-4 col-lg-5">

                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title mb-0">
                            <iconify-icon icon="solar:history-bold" class="me-1"></iconify-icon>
                            Audit Information
                        </h4>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label class="text-muted mb-1">Created By</label>

                            <div class="fw-medium">
                                {{ $setting->creator?->name ?? '-' }}
                            </div>

                            <small class="text-muted">
                                {{ $setting->created_at?->format('d/m/Y H:i:s') ?? '-' }}
                            </small>
                        </div>

                        <hr>

                        <div>
                            <label class="text-muted mb-1">Updated By</label>

                            <div class="fw-medium">
                                {{ $setting->updater?->name ?? '-' }}
                            </div>

                            <small class="text-muted">
                                {{ $setting->updated_at?->format('d/m/Y H:i:s') ?? '-' }}
                            </small>
                        </div>

                    </div>
                </div>

                {{-- SAVE BUTTON --}}
                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary w-100">
                            <iconify-icon icon="solar:diskette-bold" class="me-1"></iconify-icon>
                            Simpan Pengaturan
                        </button>
                    </div>
                </div>

            </div>

        </div>

    </form>

@endsection

@push('scripts')
    <script>
        function previewImage(input, previewId, placeholderId) {
            const preview = document.getElementById(previewId);
            const placeholder = document.getElementById(placeholderId);

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'inline-block';
                    placeholder.style.display = 'none';
                };

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush