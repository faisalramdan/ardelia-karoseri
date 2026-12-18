@extends('layouts.larkon')

@section('title', 'Detail Project')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">

                <h4 class="mb-0">Detail Project</h4>

                <ol class="breadcrumb mb-0">

                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('projects.index') }}">
                            Master Project
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Detail Project
                    </li>

                </ol>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            <div class="card">

                {{-- Card Header --}}
                <div class="card-header">

                    <h4 class="card-title mb-1">
                        Informasi Project
                    </h4>

                    <p class="text-muted mb-0">
                        Informasi lengkap referensi jenis proyek
                        atau pekerjaan karoseri.
                    </p>

                </div>

                {{-- Card Body --}}
                <div class="card-body">

                    <div class="row">

                        {{-- Jenis Project --}}
                        <div class="col-md-6 mb-3">

                            <label class="text-muted mb-1">
                                Jenis Project
                            </label>

                            <div>

                                @php
                                    $typeClass = match ($project->project_type) {
                                        'production' => 'bg-success-subtle text-success',
                                        'service' => 'bg-info-subtle text-info',
                                        'internal_service' => 'bg-warning-subtle text-warning',
                                        default => 'bg-secondary-subtle text-secondary',
                                    };
                                @endphp

                                <span class="badge {{ $typeClass }}">
                                    {{ $project->project_type_label }}
                                </span>

                            </div>

                        </div>

                        {{-- Kode Project --}}
                        <div class="col-md-6 mb-3">

                            <label class="text-muted mb-1">
                                Kode Project
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $project->project_code }}
                            </div>

                        </div>

                        {{-- Nama Project --}}
                        <div class="col-md-6 mb-3">

                            <label class="text-muted mb-1">
                                Nama Project
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $project->project_name }}
                            </div>

                        </div>

                        {{-- Status --}}
                        <div class="col-md-6 mb-3">

                            <label class="text-muted mb-1">
                                Status
                            </label>

                            <div>

                                @if ($project->status)

                                    <span class="badge bg-success-subtle text-success">
                                        Aktif
                                    </span>

                                @else

                                    <span class="badge bg-danger-subtle text-danger">
                                        Tidak Aktif
                                    </span>

                                @endif

                            </div>

                        </div>

                        {{-- Keterangan --}}
                        <div class="col-12 mb-3">

                            <label class="text-muted mb-1">
                                Keterangan
                            </label>

                            <div class="fw-medium text-dark"
                                style="white-space: pre-line; overflow-wrap: anywhere;">{{ $project->description ?: '-' }}</div>

                        </div>

                    </div>

                    <hr class="my-3">

                    {{-- Informasi Sistem --}}
                    <h5 class="mb-3">
                        Informasi Sistem
                    </h5>

                    <div class="row">

                        {{-- Created By --}}
                        <div class="col-md-6 mb-3">

                            <label class="text-muted mb-1">
                                Created By
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $project->creator?->name ?? '-' }}
                            </div>

                        </div>

                        {{-- Created At --}}
                        <div class="col-md-6 mb-3">

                            <label class="text-muted mb-1">
                                Created At
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $project->created_at?->format('d/m/Y H:i:s') ?? '-' }}
                            </div>

                        </div>

                        {{-- Updated By --}}
                        <div class="col-md-6 mb-3">

                            <label class="text-muted mb-1">
                                Updated By
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $project->updater?->name ?? '-' }}
                            </div>

                        </div>

                        {{-- Updated At --}}
                        <div class="col-md-6 mb-3">

                            <label class="text-muted mb-1">
                                Updated At
                            </label>

                            <div class="fw-medium text-dark">
                                {{ $project->updated_at?->format('d/m/Y H:i:s') ?? '-' }}
                            </div>

                        </div>

                    </div>

                    <hr class="my-3">

                    {{-- Tombol Action --}}
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('projects.index') }}"
                            class="btn btn-light">

                            <iconify-icon
                                icon="solar:arrow-left-bold"
                                class="align-middle me-1">
                            </iconify-icon>

                            Kembali

                        </a>

                        @can('projects.edit')

                            <a href="{{ route('projects.edit', $project) }}"
                                class="btn btn-primary">

                                <iconify-icon
                                    icon="solar:pen-2-bold"
                                    class="align-middle me-1">
                                </iconify-icon>

                                Edit Project

                            </a>

                        @endcan

                    </div>

                </div>

            </div>

        </div>
    </div>

@endsection