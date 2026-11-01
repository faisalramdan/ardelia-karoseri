@extends('layouts.larkon')

@section('title', 'Detail Activity Log')

@section('content')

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
                        <h6>{{ $activityLog->log_name ?? '-' }}</h6>
                    </div>

                    <div class="col-md-4">
                        <label class="text-muted">Aktivitas</label>
                        <h6>{{ $activityLog->description }}</h6>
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

        {{-- Detail Perubahan --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Detail Perubahan Data</h5>
            </div>

            <div class="card-body">

                @php
                    $properties = $activityLog->properties ?? [];
                    $oldData = $properties['old'] ?? [];
                    $newData = $properties['new'] ?? [];
                    $permissionData = $properties['permissions'] ?? null;
                @endphp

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

                                            return $value === null ? '-' : (string) $value;
                                        };
                                    @endphp

                                    <tr>
                                        <td>
                                            <strong>{{ ucfirst(str_replace('_', ' ', $key)) }}</strong>
                                        </td>

                                        <td>
                                            <pre class="mb-0 text-wrap">{{ $formatValue($oldValue) }}</pre>
                                        </td>

                                        <td>
                                            <pre class="mb-0 text-wrap">{{ $formatValue($newValue) }}</pre>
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

                @else
                    <div class="text-center text-muted py-4">
                        Tidak ada detail perubahan data.
                    </div>
                @endif

            </div>
        </div>

    </div>

@endsection