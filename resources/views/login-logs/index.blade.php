@extends('layouts.larkon')

@section('title', 'Login Logs')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-0">Master Barang</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="javascript:void(0);">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Login Logs</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bx bx-filter-alt me-1"></i>
                Filter Login Logs
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('login-logs.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">User</label>
                        <select name="user_id" class="form-select">
                            <option value="">Semua User</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>
                                Success
                            </option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>
                                Failed
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>

                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-search me-1"></i>
                            Filter
                        </button>

                        <a href="{{ route('login-logs.index') }}" class="btn btn-light">
                            <i class="bx bx-reset me-1"></i>
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Riwayat Login User</h5>

            <span class="badge bg-primary-subtle text-primary">
                Total: {{ $loginLogs->total() }} Records
            </span>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>IP Address</th>
                            <th>Login At</th>
                            <th>Logout At</th>
                            <th>Status</th>
                            <th width="100" class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($loginLogs as $index => $log)

                            <tr>
                                <td>
                                    {{ $loginLogs->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-sm">
                                            @if ($log->user?->profile_photo)
                                                <img src="{{ asset('storage/' . $log->user->profile_photo) }}"
                                                    alt="{{ $log->user->name }}" class="rounded-circle avatar-sm"
                                                    style="object-fit: cover;">
                                            @else
                                                <span class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                                    {{ strtoupper(substr($log->user?->name ?? 'U', 0, 1)) }}
                                                </span>
                                            @endif
                                        </div>

                                        <div>
                                            <h6 class="mb-0">
                                                {{ $log->user?->name ?? 'User Dihapus / Tidak Dikenal' }}
                                            </h6>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $log->email ?? '-' }}</td>

                                <td>
                                    {{ $log->ip_address ?? '-' }}
                                </td>

                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-medium text-dark">
                                            {{ $log->login_at?->format('d M Y') ?? '-' }}
                                        </span>
                                        <small class="text-muted">
                                            <iconify-icon icon="solar:clock-circle-linear"
                                                class="align-middle me-1"></iconify-icon>
                                            {{ $log->login_at?->format('H:i') }}
                                        </small>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-medium text-dark">
                                            {{ $log->logout_at?->format('d M Y') ?? '-' }}
                                        </span>
                                        <small class="text-muted">
                                            <iconify-icon icon="solar:clock-circle-linear"
                                                class="align-middle me-1"></iconify-icon>
                                            {{ $log->logout_at?->format('H:i') }}
                                        </small>
                                    </div>
                                </td>

                                <td>
                                    @if($log->status == 'success')
                                        <span class="badge bg-success-subtle text-success">
                                            <i class="bx bx-check-circle me-1"></i>
                                            Success
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">
                                            <i class="bx bx-x-circle me-1"></i>
                                            Failed
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('login-logs.show', $log->id) }}" class="btn btn-sm btn-soft-info"
                                        title="Detail">
                                        <i class="bx bx-show"></i>
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bx bx-info-circle fs-2 d-block mb-2"></i>
                                        Belum ada data Login Logs.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center mt-3">

                <div class="text-muted">
                    Menampilkan
                    {{ $loginLogs->firstItem() ?? 0 }}
                    sampai
                    {{ $loginLogs->lastItem() ?? 0 }}
                    dari
                    {{ $loginLogs->total() }} data
                </div>

                <div>
                    {{ $loginLogs->links() }}
                </div>

            </div>

        </div>
    </div>


@endsection