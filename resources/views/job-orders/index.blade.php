@extends('layouts.larkon')
@section('title', 'Job Order')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-1">Job Order</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Job Order</li>
                </ol>
            </div>
        </div>
    </div>


    @foreach (['success', 'error'] as $flash)


        @if (session($flash))

            <div class="alert alert-{{ $flash === 'error' ? 'danger' : 'success' }} alert-dismissible fade show" role="alert">
                {{ session($flash) }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

        @endif


    @endforeach


    @if ($errors->any())

        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

    @endif


    @php
        $summaryCards = [
            ['Total Job Order', $totalJobOrders, 'solar:clipboard-list-bold', 'primary'],
            ['Aktif', $totalActive, 'solar:clock-circle-bold', 'success'],
            ['Completed', $totalCompleted, 'solar:check-circle-bold', 'info'],
            ['Cancelled', $totalCancelled, 'solar:close-circle-bold', 'danger'],
        ];
    @endphp
    <div class="row g-3 mb-3">

        @foreach ($summaryCards as $summaryCard)
            @php
                [$label, $count, $icon, $color] = $summaryCard;
            @endphp

            <div class="col-6 col-xl-3">
                <div class="card h-100 mb-0">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0"><span
                                class="avatar-title rounded bg-{{ $color }}-subtle text-{{ $color }} fs-24"><iconify-icon
                                    icon="{{ $icon }}"></iconify-icon></span></div>
                        <div>
                            <p class="text-muted mb-1">{{ $label }}</p>
                            <h3 class="mb-0">{{ number_format($count, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
            </div>

        @endforeach

    </div>
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="card-title mb-1">Daftar Job Order</h4>
                <p class="text-muted mb-0">Kelola permintaan pengerjaan karoseri.</p>
            </div>

            @if (auth()->user()->can('job-orders.create') && auth()->user()->can('job-orders.view-price') && auth()->user()->can('job-orders.edit-price'))

                <a href="{{ route('job-orders.create') }}" class="btn btn-primary"><iconify-icon icon="solar:add-circle-bold"
                        class="me-1"></iconify-icon> Buat Job Order</a>

            @endif

        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('job-orders.index') }}" class="row g-2 align-items-end mb-3">
                <div class="col-6 col-md-3 col-xl-2"><label for="date_from" class="form-label">Tanggal Awal</label><input
                        type="date" id="date_from" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-6 col-md-3 col-xl-2"><label for="date_to" class="form-label">Tanggal Akhir</label><input
                        type="date" id="date_to" name="date_to" class="form-control" value="{{ request('date_to') }}"></div>
                <div class="col-6 col-md-3 col-xl-2"><label for="project_type" class="form-label">Jenis
                        Project</label><select id="project_type" name="project_type" class="form-select">
                        <option value="">Semua</option>
                        @foreach ($projectTypes as $value => $label)
                            <option value="{{ $value }}" {{ request('project_type') === $value ? 'selected' : '' }}>{{ $label }}
                            </option>
                        @endforeach
                    </select></div>
                <div class="col-6 col-md-3 col-xl-2"><label for="status" class="form-label">Status</label><select
                        id="status" name="status" class="form-select">
                        <option value="">Semua</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}
                            </option>
                        @endforeach
                    </select></div>
                <div class="col-12 col-md-4 col-xl-2"><label for="pic_id" class="form-label">Pelaksana / PIC</label><select
                        id="pic_id" name="pic_id" class="form-select">
                        <option value="">Semua</option>
                        @foreach ($pics as $pic)
                            <option value="{{ $pic->id }}" {{ (string) request('pic_id') === (string) $pic->id ? 'selected' : '' }}>{{ $pic->pic_name }}{{ $pic->status ? '' : ' (Nonaktif)' }}</option>
                        @endforeach
                    </select></div>
                <div class="col-12 col-md-5 col-xl-2"><label for="search" class="form-label">Pencarian</label><input
                        type="search" id="search" name="search" maxlength="150" class="form-control"
                        placeholder="No. JO, customer..." value="{{ request('search') }}"></div>
                <div class="col-12 d-flex justify-content-end gap-2"><a href="{{ route('job-orders.index') }}"
                        class="btn btn-light">Reset</a><button type="submit" class="btn btn-primary"><iconify-icon
                            icon="solar:magnifer-linear" class="me-1"></iconify-icon> Filter</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover table-centered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>No. Job Order / Tanggal</th>
                            <th>Customer</th>
                            <th>Project / Kendaraan</th>
                            <th>Pelaksana</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse ($jobOrders as $jobOrder)

                            @php
                                $active = $jobOrder->isActive();
                                $canDetail = auth()->user()->can('job-orders.detail');
                                $canEdit = $active && auth()->user()->can('job-orders.edit');
                                $canPrint = auth()->user()->can('job-orders.print');
                                $canComplete = $active && auth()->user()->can('job-orders.complete');
                                $canCancel = $active && auth()->user()->can('job-orders.cancel');
                            @endphp
                            <tr>
                                <td>{{ $jobOrders->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="fw-semibold text-nowrap">{{ $jobOrder->job_order_number }}</div><small
                                        class="text-muted">{{ $jobOrder->job_order_date?->format('d/m/Y') ?? '-' }}</small>
                                </td>
                                <td>
                                    <div class="fw-medium">
                                        {{ $jobOrder->customer?->customer_name ?? ($jobOrder->isInternalService() ? 'Internal' : '-') }}
                                        @if ($jobOrder->customer)
    <div class="text-muted fs-12 mt-1">
        {{ $jobOrder->customer->customer_type_label }}
    </div>
@endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $jobOrder->project?->project_name ?? '-' }} <small
                                            class="text-muted"><b>({{ $jobOrder->project_type_label }})</b></small></div><small
                                        class="text-muted d-block">{{ $jobOrder->vehicle_name ?: '-' }}{{ $jobOrder->plate_number ? ' / ' . $jobOrder->plate_number : '' }}</small><small
                                        class="text-muted">No. Rangka: {{ $jobOrder->chassis_number ?? '-' }}</small>
                                </td>
                                <td>{{ $jobOrder->pic?->pic_name ?? '-' }}</td>
                                <td><span class="badge {{ $jobOrder->status_badge }}">{{ $jobOrder->status_label }}</span></td>
                                <td class="text-center">


                                    @if ($canDetail || $canEdit || $canPrint || $canComplete || $canCancel)

                                        <div class="dropdown">

                                            <button class="btn btn-soft-secondary btn-sm dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                aria-label="Aksi {{ $jobOrder->job_order_number }}">

                                                <iconify-icon icon="solar:menu-dots-bold" class="align-middle fs-18">
                                                </iconify-icon>

                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end">

                                                {{-- DETAIL --}}
                                                @if ($canDetail)

                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2"
                                                            href="{{ route('job-orders.show', $jobOrder) }}">

                                                            <iconify-icon icon="solar:eye-linear" class="fs-18">
                                                            </iconify-icon>

                                                            Detail

                                                        </a>
                                                    </li>

                                                @endif

                                                {{-- EDIT --}}
                                                @if ($canEdit)

                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2"
                                                            href="{{ route('job-orders.edit', $jobOrder) }}">

                                                            <iconify-icon icon="solar:pen-linear" class="fs-18">
                                                            </iconify-icon>

                                                            Edit

                                                        </a>
                                                    </li>

                                                @endif

                                                {{-- CETAK --}}
                                                @if ($canPrint)

                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2"
                                                            href="{{ route('job-orders.print', $jobOrder) }}" target="_blank"
                                                            rel="noopener">

                                                            <iconify-icon icon="solar:printer-linear" class="fs-18">
                                                            </iconify-icon>

                                                            Cetak

                                                        </a>
                                                    </li>

                                                @endif

                                                {{-- DIVIDER --}}
                                                @if (($canDetail || $canEdit || $canPrint) && ($canComplete || $canCancel))

                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>

                                                @endif

                                                {{-- SELESAIKAN JOB ORDER --}}
                                                @if ($canComplete)

                                                    <li>
                                                        <button type="button"
                                                            class="dropdown-item d-flex align-items-center gap-2 text-success"
                                                            data-bs-toggle="modal" data-bs-target="#completeJobOrderModal"
                                                            data-action="{{ route('job-orders.complete', $jobOrder) }}"
                                                            data-number="{{ $jobOrder->job_order_number }}"
                                                            data-date="{{ $jobOrder->job_order_date?->format('Y-m-d') }}">

                                                            <iconify-icon icon="solar:check-circle-linear" class="fs-18">
                                                            </iconify-icon>

                                                            Selesaikan

                                                        </button>
                                                    </li>

                                                @endif

                                                {{-- BATALKAN JOB ORDER --}}
                                                @if ($canCancel)

                                                    <li>
                                                        <button type="button"
                                                            class="dropdown-item d-flex align-items-center gap-2 text-danger"
                                                            data-bs-toggle="modal" data-bs-target="#cancelJobOrderModal"
                                                            data-action="{{ route('job-orders.cancel', $jobOrder) }}"
                                                            data-number="{{ $jobOrder->job_order_number }}">

                                                            <iconify-icon icon="solar:close-circle-linear" class="fs-18">
                                                            </iconify-icon>

                                                            Batalkan

                                                        </button>
                                                    </li>

                                                @endif

                                            </ul>

                                        </div>

                                    @else

                                        <span class="text-muted">-</span>

                                    @endif


                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada Job Order yang sesuai.</td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $jobOrders->links() }}</div>
            <small class="text-muted">Ringkasan mengikuti filter pencarian, tanggal, jenis project dan PIC, tanpa filter
                status.</small>
        </div>
    </div>


    @if (auth()->user()->can('job-orders.complete'))

        <div class="modal fade" id="completeJobOrderModal" tabindex="-1" aria-labelledby="completeJobOrderTitle"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" id="completeJobOrderForm">

                        @csrf

                        @method('PATCH')

                        <div class="modal-header">
                            <h5 class="modal-title" id="completeJobOrderTitle">Selesaikan Job Order</h5><button type="button"
                                class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Job Order: <strong data-job-number></strong></p>
                            <p class="text-muted">Job Order yang selesai tidak dapat diedit kembali.</p>
                            <div class="mb-3"><label for="completion_date" class="form-label">Tanggal Selesai <span
                                        class="text-danger">*</span></label><input type="date" name="completion_date"
                                    id="completion_date" class="form-control" value="{{ now()->toDateString() }}"
                                    max="{{ now()->toDateString() }}" required></div><label for="completion_notes"
                                class="form-label">Catatan</label><textarea name="completion_notes" id="completion_notes"
                                class="form-control" rows="3" maxlength="5000"></textarea>
                        </div>
                        <div class="modal-footer"><button type="button" class="btn btn-light"
                                data-bs-dismiss="modal">Kembali</button><button type="submit" class="btn btn-success"
                                disabled>Ya, Selesaikan</button></div>
                    </form>
                </div>
            </div>
        </div>

    @endif


    @if (auth()->user()->can('job-orders.cancel'))

        <div class="modal fade" id="cancelJobOrderModal" tabindex="-1" aria-labelledby="cancelJobOrderTitle" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" id="cancelJobOrderForm">

                        @csrf

                        @method('PATCH')

                        <div class="modal-header">
                            <h5 class="modal-title" id="cancelJobOrderTitle">Batalkan Job Order</h5><button type="button"
                                class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Job Order: <strong data-job-number></strong></p>
                            <p class="text-danger">Job Order yang dibatalkan tidak dapat diaktifkan kembali.</p><label
                                for="cancellation_reason" class="form-label">Alasan Pembatalan <span
                                    class="text-danger">*</span></label><textarea name="cancellation_reason"
                                id="cancellation_reason" class="form-control" rows="4" minlength="5" maxlength="5000"
                                required></textarea>
                        </div>
                        <div class="modal-footer"><button type="button" class="btn btn-light"
                                data-bs-dismiss="modal">Kembali</button><button type="submit" class="btn btn-danger"
                                disabled>Ya, Batalkan</button></div>
                    </form>
                </div>
            </div>
        </div>

    @endif

@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            ['completeJobOrderModal', 'cancelJobOrderModal'].forEach(function (id) {
                const modal = document.getElementById(id);
                if (!modal) return;
                const form = modal.querySelector('form');
                const submit = form.querySelector('[type="submit"]');
                modal.addEventListener('show.bs.modal', function (event) {
                    form.reset();
                    form.removeAttribute('action');
                    submit.disabled = true;
                    const trigger = event.relatedTarget;
                    if (!trigger || !trigger.dataset.action) return;
                    form.action = trigger.dataset.action;
                    modal.querySelector('[data-job-number]').textContent = trigger.dataset.number || '';
                    const date = form.querySelector('[name="completion_date"]');
                    if (date) date.min = trigger.dataset.date || '';
                    submit.disabled = false;
                });
                form.addEventListener('submit', function (event) {
                    if (!form.hasAttribute('action') || submit.disabled) { event.preventDefault(); return; }
                    submit.disabled = true;
                });
            });
        });
    </script>
@endpush