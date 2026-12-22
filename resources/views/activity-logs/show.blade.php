@extends('layouts.larkon')

@section('title', 'Detail Activity Log')

@section('content')

    @php
        $moduleLabel = static fn($name) => in_array($name, ['JobOrder', 'JobOrderDocument', 'job-orders'], true) ? 'Job Order' : ($name ?? '-');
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
        $reference = $jobReference($activityLog);
        $properties = $activityLog->properties ?? [];
        $oldData = $properties['old'] ?? [];
        $newData = $properties['new'] ?? [];
        $permissionData = $properties['permissions'] ?? null;
    @endphp

    <div class="container-fluid">

        {{-- Page Title --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">Detail Activity Log</h4>
                        <p class="text-muted mb-0">
                            Informasi lengkap aktivitas pengguna.
                        </p>
                    </div>

                    <a href="{{ route('activity-logs.index') }}" class="btn btn-light">
                        <i class="bx bx-arrow-back me-1"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        {{-- Informasi Aktivitas --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informasi Aktivitas</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="text-muted">Pengguna</label>
                        <h6>{{ $activityLog->user?->name ?? 'System / User Terhapus' }}</h6>
                    </div>

                    <div class="col-md-4">
                        <label class="text-muted">Email</label>
                        <h6>{{ $activityLog->user?->email ?? '-' }}</h6>
                    </div>

                    <div class="col-md-4">
                        <label class="text-muted">Modul</label>
                        <h6>{{ $moduleLabel($activityLog->log_name) }}</h6>
                    </div>

                    <div class="col-md-4">
                        <label class="text-muted">Aktivitas</label>
                        <h6><span
                                class="badge {{ $activityBadge($activityLog->description) }}">{{ $activityLog->description }}</span>
                        </h6>
                    </div>

                    <div class="col-md-4">
                        <label class="text-muted">Tanggal</label>
                        <h6>{{ $activityLog->created_at?->format('d/m/Y H:i:s') }}</h6>
                    </div>

                    <div class="col-md-4">
                        <label class="text-muted">IP Address</label>
                        <h6>{{ $activityLog->ip_address ?? '-' }}</h6>
                    </div>

                    <div class="col-md-12">
                        <label class="text-muted">Browser / User Agent</label>
                        <p class="mb-0">{{ $activityLog->user_agent ?? '-' }}</p>
                    </div>

                    <div class="col-md-12">
                        <label class="text-muted">Subject</label>
                        <p class="mb-0">
                            {{ $activityLog->subject_type ?? '-' }}
                            @if($activityLog->subject_id)
                                #{{ $activityLog->subject_id }}
                            @endif
                        </p>
                    </div>

                </div>
            </div>
        </div>

        @if ($reference)
            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h5 class="card-title mb-0">Referensi Job Order</h5>
                    @if ($reference['id'] && ctype_digit((string) $reference['id']))
                        <a href="{{ route('job-orders.show', $reference['id']) }}" class="btn btn-sm btn-soft-primary">Detail Job
                            Order</a>
                    @endif
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-4"><label class="text-muted">Nomor Job Order</label>
                        <h6>{{ $reference['number'] ?? '-' }}</h6>
                    </div>
                    <div class="col-md-4"><label class="text-muted">ID Job Order</label>
                        <h6>{{ $reference['id'] ?? '-' }}</h6>
                    </div>
                    @if ($reference['document_id'])
                        <div class="col-md-4"><label class="text-muted">ID Dokumen</label>
                            <h6>{{ $reference['document_id'] }}</h6>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Detail Perubahan --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Detail Perubahan Data</h5>
            </div>

            <div class="card-body">

                {{-- Data Lama dan Baru --}}
                @if(!empty($oldData) || !empty($newData))

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="25%">Field</th>
                                    <th width="37.5%">Data Sebelumnya</th>
                                    <th width="37.5%">Data Terbaru</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach(array_unique(array_merge(array_keys($oldData), array_keys($newData))) as $key)
                                    @php
                                        $oldValue = $oldData[$key] ?? null;
                                        $newValue = $newData[$key] ?? null;

                                        $formatValue = function ($value) {
                                            if (is_array($value) || is_object($value)) {
                                                return json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                                            }

                                            return is_bool($value) ? ($value ? 'True' : 'False') : ($value === null ? '-' : (string) $value);
                                        };
                                    @endphp

                                    <tr>
                                        <td>
                                            <strong>{{ ucfirst(str_replace('_', ' ', $key)) }}</strong>
                                        </td>

                                        <td>
                                            <pre
                                                class="mb-0 text-wrap text-break {{ array_key_exists($key, $oldData) && array_key_exists($key, $newData) && $oldValue !== $newValue ? 'text-danger' : '' }}">{{ $formatValue($oldValue) }}</pre>
                                        </td>

                                        <td>
                                            <pre
                                                class="mb-0 text-wrap text-break {{ array_key_exists($key, $oldData) && array_key_exists($key, $newData) && $oldValue !== $newValue ? 'text-success' : '' }}">{{ $formatValue($newValue) }}</pre>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Permission Assigned / Revoked --}}
                @elseif($permissionData !== null)

                        <div class="mb-3">
                            <strong>Role:</strong>
                            {{ $properties['role'] ?? '-' }}
                        </div>

                        <h6>
                            {{ $activityLog->description === 'Permission Assigned'
                    ? 'Permission yang diberikan'
                    : 'Permission yang dicabut' }}
                        </h6>

                        <div class="d-flex flex-wrap gap-2">
                            @foreach($permissionData as $permission)
                                <span
                                    class="badge {{ $activityLog->description === 'Permission Assigned' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} p-2">
                                    {{ $permission }}
                                </span>
                            @endforeach
                        </div>

                @elseif ($reference && in_array($activityLog->description, ['Print Preview', 'Document Downloaded'], true))
                        <div class="alert alert-info mb-0">
                            {{ $activityLog->description === 'Print Preview'
                    ? 'Pengguna membuka halaman cetak Job Order. Aktivitas ini bukan konfirmasi pencetakan fisik.'
                    : 'Permintaan unduh dokumen telah diproses. Aktivitas ini bukan konfirmasi transfer file selesai.' }}
                            Tidak ada perubahan data Job Order.
                        </div>
                @else
                    <div class="text-center text-muted py-4">
                        Tidak ada detail perubahan data.
                    </div>
                @endif

            </div>
        </div>

    </div>

@endsection