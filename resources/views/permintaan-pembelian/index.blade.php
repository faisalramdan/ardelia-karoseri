@extends('layouts.larkon')
@section('title', 'Permintaan Pembelian')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="mb-1">Permintaan Pembelian</h4>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Permintaan Pembelian</li>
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
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-6 g-3 mb-3">
        @foreach ([
            ['Total Permintaan', $jumlah->sum(), 'solar:clipboard-list-bold', 'primary'],
            ['Menunggu Approval', $jumlah['pending'] ?? 0, 'solar:clock-circle-bold', 'warning'],
            ['Disetujui', $jumlah['approved'] ?? 0, 'solar:check-circle-bold', 'success'],
            ['Selesai', $jumlah['selesai'] ?? 0, 'solar:box-bold', 'info'],
            ['Reject', $jumlah['rejected'] ?? 0, 'solar:close-circle-bold', 'danger'],
            ['Canceled', $jumlah['canceled'] ?? 0, 'solar:forbidden-circle-bold', 'secondary'],
        ] as [$label, $count, $icon, $color])
            <div class="col">
                <div class="card h-100 mb-0">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="avatar-md flex-shrink-0"><span class="avatar-title rounded bg-{{ $color }}-subtle text-{{ $color }} fs-24"><iconify-icon icon="{{ $icon }}"></iconify-icon></span></div>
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
                <h4 class="card-title mb-1">Daftar Permintaan Pembelian</h4>
                <p class="text-muted mb-0">Kelola pengajuan kebutuhan pembelian barang.</p>
            </div>
            @can('permintaan-pembelian.create')
                <a href="{{ route('permintaan-pembelian.create') }}" class="btn btn-primary"><iconify-icon icon="solar:add-circle-bold" class="me-1"></iconify-icon> Tambah Permintaan Pembelian</a>
            @endcan
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('permintaan-pembelian.index') }}" class="row g-2 align-items-end mb-3">
                <div class="col-6 col-md-3">
                    <label for="date_from" class="form-label">Tanggal Awal</label>
                    <input type="date" id="date_from" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-6 col-md-3">
                    <label for="date_to" class="form-label">Tanggal Akhir</label>
                    <input type="date" id="date_to" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-6 col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Models\PermintaanPembelian::STATUS as $value => [$label])
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label for="search" class="form-label">Pencarian</label>
                    <input type="search" id="search" name="search" maxlength="150" class="form-control" placeholder="No. PP, pemohon..." value="{{ request('search') }}">
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('permintaan-pembelian.index') }}" class="btn btn-light">Reset</a>
                    <button type="submit" class="btn btn-primary"><iconify-icon icon="solar:magnifer-linear" class="me-1"></iconify-icon> Filter</button>
                </div>
            </form>

            <div class="table-responsive" style="min-height: 220px">
                <table class="table table-hover table-centered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>No. PP / Tanggal</th>
                            <th>Pemohon</th>
                            <th>Keperluan</th>
                            <th>Jumlah (QTY)</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $row)
                            @php
                                [$statusLabel, $color] = \App\Models\PermintaanPembelian::STATUS[$row->status];
                                $pending = $row->status === 'pending';
                                $canDetail = auth()->user()->can('permintaan-pembelian.detail');
                                $canEdit = $row->bisaDiedit() && auth()->user()->can('permintaan-pembelian.edit');
                                $canCancel = $row->bisaDibatalkan() && auth()->user()->can('permintaan-pembelian.edit');
                                $canPrint = auth()->user()->can('permintaan-pembelian.print');
                                $canApprove = $pending && auth()->user()->can('permintaan-pembelian.approval');
                            @endphp
                            <tr>
                                <td>{{ $data->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="fw-semibold text-nowrap">{{ $row->nomor }}</div>
                                    <small class="text-muted">{{ $row->tanggal->format('d/m/Y') }}</small>
                                </td>
                                <td>{{ $row->pemohon?->name ?? '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($row->keperluan, 60) }}</td>
                                <td>{{ (float) $row->detail_sum_qty }}</td>
                                <td><span class="badge bg-{{ $color }}-subtle text-{{ $color }}">{{ $statusLabel }}</span></td>
                                <td class="text-center">
                                    @if ($canDetail || $canEdit || $canPrint || $canApprove || $canCancel)
                                        <div class="dropdown">
                                            <button class="btn btn-soft-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Aksi {{ $row->nomor }}">
                                                <iconify-icon icon="solar:menu-dots-bold" class="align-middle fs-18"></iconify-icon>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                @if ($canDetail)
                                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('permintaan-pembelian.show', $row) }}"><iconify-icon icon="solar:eye-linear" class="fs-18"></iconify-icon> Detail</a></li>
                                                @endif
                                                @if ($canEdit)
                                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('permintaan-pembelian.edit', $row) }}"><iconify-icon icon="solar:pen-linear" class="fs-18"></iconify-icon> Edit</a></li>
                                                @endif
                                                @if ($canPrint)
                                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('permintaan-pembelian.print', $row) }}" target="_blank" rel="noopener"><iconify-icon icon="solar:printer-linear" class="fs-18"></iconify-icon> Cetak</a></li>
                                                @endif
                                                @if ($canApprove)
                                                    @if ($canDetail || $canEdit)<li><hr class="dropdown-divider"></li>@endif
                                                    @foreach (['approved' => ['Approve', 'success', 'solar:check-circle-linear'], 'rejected' => ['Reject', 'danger', 'solar:close-circle-linear']] as $status => [$teks, $warna, $ikon])
                                                        <li><button type="button" class="dropdown-item d-flex align-items-center gap-2 text-{{ $warna }}"
                                                            data-bs-toggle="modal" data-bs-target="#prosesModal"
                                                            data-action="{{ route('permintaan-pembelian.proses', $row) }}"
                                                            data-number="{{ $row->nomor }}" data-status="{{ $status }}" data-label="{{ $teks }}" data-color="{{ $warna }}">
                                                            <iconify-icon icon="{{ $ikon }}" class="fs-18"></iconify-icon> {{ $teks }}</button></li>
                                                    @endforeach
                                                @endif
                                                @if ($canCancel)
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><button type="button" class="dropdown-item d-flex align-items-center gap-2 text-secondary"
                                                        data-bs-toggle="modal" data-bs-target="#batalModal"
                                                        data-action="{{ route('permintaan-pembelian.batal', $row) }}"
                                                        data-number="{{ $row->nomor }}">
                                                        <iconify-icon icon="solar:forbidden-circle-linear" class="fs-18"></iconify-icon> Cancel</button></li>
                                                @endif
                                            </ul>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada Permintaan Pembelian yang sesuai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $data->links() }}</div>
            <small class="text-muted">Ringkasan mengikuti filter pencarian dan tanggal, tanpa filter status.</small>
        </div>
    </div>

    @can('permintaan-pembelian.approval')
        <div class="modal fade" id="prosesModal" tabindex="-1" aria-labelledby="prosesTitle" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST">
                        @csrf
                        <input type="hidden" name="status">
                        <div class="modal-header">
                            <h5 class="modal-title" id="prosesTitle"></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Permintaan: <strong data-number></strong></p>
                            <label for="alasan" class="form-label">Alasan / Keterangan <span class="text-danger">*</span></label>
                            <textarea name="alasan" id="alasan" class="form-control" rows="4" maxlength="1000" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kembali</button>
                            <button type="submit" class="btn" data-submit></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan
    @can('permintaan-pembelian.edit')
    <div class="modal fade" id="batalModal" tabindex="-1" aria-labelledby="batalTitle" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="batalTitle">Cancel Permintaan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Permintaan: <strong data-number></strong></p>
                        <p class="text-danger">Setelah di-cancel, permintaan ini tidak bisa diubah lagi.</p>
                        <label for="alasanBatal" class="form-label">Alasan <span class="text-danger">*</span></label>
                        <textarea name="alasan" id="alasanBatal" class="form-control" rows="4" maxlength="1000" required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kembali</button>
                        <button type="submit" class="btn btn-danger">Ya, Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan
@endsection
@push('scripts')
    <script>
        // Approve / Reject
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('prosesModal');
            if (!modal) return;
            const form = modal.querySelector('form');
            const submit = form.querySelector('[data-submit]');
            modal.addEventListener('show.bs.modal', function (event) {
                const d = event.relatedTarget.dataset;
                form.reset();
                form.action = d.action;
                form.elements.status.value = d.status;
                modal.querySelector('.modal-title').textContent = d.label + ' Permintaan';
                modal.querySelector('[data-number]').textContent = d.number;
                submit.textContent = 'Ya, ' + d.label;
                submit.className = 'btn btn-' + d.color;
                submit.disabled = false;
            });
            form.addEventListener('submit', function () { submit.disabled = true; });
        });

        // Cancel
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('batalModal');
            if (!modal) return;
            modal.addEventListener('show.bs.modal', function (event) {
                const form = modal.querySelector('form');
                form.reset();
                form.action = event.relatedTarget.dataset.action;
                modal.querySelector('[data-number]').textContent = event.relatedTarget.dataset.number;
            });
        });
    </script>
@endpush
