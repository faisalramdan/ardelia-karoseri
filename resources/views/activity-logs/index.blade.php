@extends('layouts.larkon')

@section('title', 'Activity Logs')

@section('content')

@php
    $moduleLabel = static fn($name) => match ($name) {
        'JobOrder', 'JobOrderDocument', 'job-orders' => 'Job Order',
        'PermintaanPembelian', 'permintaan pembelian', 'Permintaan Pembelian' => 'Permintaan Pembelian',
        'PurchaseOrder', 'purchase order', 'Purchase Order' => 'Purchase Order',
        default => $name ?? '-',
    };
    $activityBadge = static fn($description) => match ($description) {
        'Created', 'Completed', 'Permission Assigned' => 'bg-success-subtle text-success',
        'Document Uploaded', 'Document Updated', 'Status Updated' => 'bg-info-subtle text-info',
        'Updated', 'Price Updated' => 'bg-warning-subtle text-warning',
        'Deleted', 'Cancelled', 'Document Deleted', 'Permission Revoked' => 'bg-danger-subtle text-danger',
        default => 'bg-secondary-subtle text-secondary',
    };
    $jobReference = static function ($log) {
        $properties = $log->properties ?? [];
        $isDocument = $log->subject_type === \App\Models\JobOrderDocument::class
            || $log->log_name === 'JobOrderDocument'
            || in_array($log->description, ['Document Uploaded', 'Document Updated', 'Document Deleted', 'Document Downloaded'], true);
        $isJob = in_array($log->log_name, ['JobOrder', 'JobOrderDocument', 'job-orders'], true)
            || in_array($log->subject_type, [\App\Models\JobOrder::class, \App\Models\JobOrderDocument::class], true);
        if (!$isJob || !auth()->user()?->can('job-orders.detail')) {
            return null;
        }
        return [
            'id' => $properties['job_order_id'] ?? data_get($properties, 'new.job_order_id') ?? data_get($properties, 'old.job_order_id') ?? (!$isDocument ? $log->subject_id : null),
            'number' => $properties['job_order_number'] ?? (!$isDocument ? (data_get($properties, 'new.job_order_number') ?? data_get($properties, 'old.job_order_number')) : null),
            'document_id' => $isDocument ? ($properties['document_id'] ?? $log->subject_id) : null,
        ];
    };
@endphp


{{-- Page Title --}}
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="mb-1">Activity Logs</h4>
            <p class="text-muted mb-0">
                Riwayat aktivitas pengguna dalam sistem.
            </p>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="card">
    <div class="card-body">

        <form method="GET" action="{{ route('activity-logs.index') }}">
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="form-label">Pengguna</label>
                    <select name="user_id" class="form-select">
                        <option value="">Semua Pengguna</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Modul</label>
                    <select name="module" class="form-select">
                        <option value="">Semua Modul</option>
                        @foreach ($modules as $module)
                            <option value="{{ $module }}" {{ request('module') == $module ? 'selected' : '' }}>
                                {{ $module }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Aktivitas</label>
                    <select name="activity" class="form-select">
                        <option value="">Semua Aktivitas</option>
                        @foreach ($activities as $activity)
                            <option value="{{ $activity }}" {{ request('activity') == $activity ? 'selected' : '' }}>
                                {{ $activity }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>

                <div class="col-md-9 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-search me-1"></i>
                        Filter
                    </button>

                    <a href="{{ route('activity-logs.index') }}" class="btn btn-light">
                        Reset
                    </a>
                </div>

            </div>
        </form>

    </div>
</div>

{{-- Activity Table --}}
<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Daftar Aktivitas</h5>

        <span class="badge bg-primary-subtle text-primary">
            Total: {{ $activityLogs->total() }} Aktivitas
        </span>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Pengguna</th>
                        <th>Modul</th>
                        <th>Aktivitas</th>
                        <th>IP Address</th>
                        <th>Waktu</th>
                        <th width="100">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($activityLogs as $log)
                    <tr>
                        <td>
                            {{ $activityLogs->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-2">
                                    @if ($log->user?->profile_photo)
                                        <img src="{{ asset('storage/' . $log->user->profile_photo) }}"
                                            alt="{{ $log->user->name }}" class="rounded-circle avatar-sm"
                                            style="object-fit: cover;">
                                    @else
                                        <span class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                            {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                                        </span>
                                    @endif
                                </div>

                                <div>
                                    <h6 class="mb-0">
                                        {{ $log->user?->name ?? 'System / User Terhapus' }}
                                    </h6>
                                    <small class="text-muted">
                                        {{ $log->user?->email ?? '-' }}
                                    </small>
                                </div>
                            </div>
                        </td>

                        <td>
                            <span class="badge bg-info-subtle text-info">
                                {{ $moduleLabel($log->log_name) }}
                            </span>
                        </td>

                        <td>
                            <span class="badge {{ $activityBadge($log->description) }}">
                                {{ $log->description }}
                            </span>
                            @php($reference = $jobReference($log))
                            @if ($reference)
                                <div class="small text-muted mt-1">
                                    {{ $reference['number'] ?? ($reference['id'] ? 'JO #' . $reference['id'] : 'Job Order') }}
                                    @if ($reference['document_id'])
                                        <span class="d-block">Dokumen #{{ $reference['document_id'] }}</span>
                                    @endif
                                </div>
                            @endif
                        </td>

                        <td>{{ $log->ip_address ?? '-' }}</td>

                        <td>

                            <div class="d-flex flex-column">
                                <span class="fw-medium text-dark">
                                    {{ $log->created_at?->format('d M Y') ?? '-' }}
                                </span>
                                <small class="text-muted">
                                    <iconify-icon icon="solar:clock-circle-linear"
                                        class="align-middle me-1"></iconify-icon>
                                    {{ $log->created_at?->format('H:i') }}
                                </small>
                            </div>
                        </td>

                        <td>
                            @can('activity-logs.detail')
                                <a href="{{ route('activity-logs.show', $log->id) }}" class="btn btn-sm btn-soft-primary"
                                    title="Detail">
                                    <i class="bx bx-show"></i>
                                </a>
                            @endcan
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="text-muted">
                                <i class="bx bx-info-circle fs-3 d-block mb-2"></i>
                                Belum ada aktivitas tercatat.
                            </div>
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $activityLogs->links() }}
        </div>

    </div>
</div>

@endsection