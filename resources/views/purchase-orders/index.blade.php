@extends('layouts.larkon')
@section('title', 'Purchase Order')
@section('content')
    <div class="page-title-box">
        <h4 class="mb-1">Purchase Order</h4>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Purchase Order</li>
        </ol>
    </div>

    @foreach (['success' => 'success', 'error' => 'danger'] as $key => $type)
        @if (session($key))
            <div class="alert alert-{{ $type }} alert-dismissible fade show">{{ session($key) }}<button type="button"
                    class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
    @endforeach

    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-3">
        @foreach ([
                ['Total PO', $jumlah->sum(), 'solar:bill-list-bold', 'primary'],
                ['Pending', $jumlah['pending'] ?? 0, 'solar:clock-circle-bold', 'warning'],
                ['Approval', $jumlah['completed'] ?? 0, 'solar:check-circle-bold', 'success'],
                ['Reject', $jumlah['rejected'] ?? 0, 'solar:close-circle-bold', 'danger'],
                ['Cancelled', $jumlah['cancelled'] ?? 0, 'solar:forbidden-circle-bold', 'secondary'],
            ] as [$label, $count, $icon, $color])
            <div class="col">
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
                <h4 class="card-title mb-1">List Purchase Order</h4>
                <p class="text-muted mb-0">Kelola pesanan pembelian kepada supplier.</p>
            </div>
            {{-- Muncul otomatis setelah route create dibuat (tahap 4) --}}
            @if (Route::has('purchase-orders.create') && auth()->user()->can('purchase-orders.create'))
                <a href="{{ route('purchase-orders.create') }}" class="btn btn-primary"><iconify-icon
                        icon="solar:add-circle-bold" class="me-1"></iconify-icon> Tambahkan PO</a>
            @endif
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('purchase-orders.index') }}" class="row g-2 align-items-end mb-3">
                <div class="col-6 col-md-3">
                    <label for="date_from" class="form-label">Tanggal Awal</label>
                    <input type="date" id="date_from" name="date_from" class="form-control"
                        value="{{ request('date_from') }}">
                </div>
                <div class="col-6 col-md-3">
                    <label for="date_to" class="form-label">Tanggal Akhir</label>
                    <input type="date" id="date_to" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-6 col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Models\PurchaseOrder::STATUS as $value => [$label])
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label for="search" class="form-label">Pencarian</label>
                    <input type="search" id="search" name="search" class="form-control" maxlength="150"
                        placeholder="No. PO, No. PP, supplier..." value="{{ request('search') }}">
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('purchase-orders.index') }}" class="btn btn-light">Reset</a>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </form>

            <div class="table-responsive" style="min-height: 220px">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No PO / Tanggal</th>
                            <th>No Permintaan / Pemohon</th>
                            <th>Supplier</th>
                            <th>Jumlah</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $po)
                            @php [$statusLabel, $color] = \App\Models\PurchaseOrder::STATUS[$po->status]; @endphp
                            <tr>
                                <td>
                                    <div class="fw-semibold text-nowrap">{{ $po->nomor }}</div><small
                                        class="text-muted">{{ $po->tanggal->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <div class="text-nowrap">{{ $po->permintaan?->nomor ?? '-' }}</div><small
                                        class="text-muted">{{ $po->permintaan?->pemohon?->name ?? '-' }}</small>
                                </td>
                                <td>{{ $po->supplier?->supplier_name ?? '-' }}</td>
                                <td>{{ (float) $po->details_sum_qty }}</td>
                                <td class="text-end text-nowrap">Rp {{ number_format($po->total, 0, ',', '.') }}</td>
                                <td><span class="badge bg-{{ $color }}-subtle text-{{ $color }}">{{ $statusLabel }}</span></td>

                                <td class="text-center">
                                    @php
                                        $canDetail = auth()->user()->can('purchase-orders.detail');
                                        $canEdit = auth()->user()->can('purchase-orders.edit')
                                            && in_array($po->status, ['pending', 'rejected']);
                                        $canPrint = auth()->user()->can('purchase-orders.print');
                                        $canApprove = auth()->user()->can('purchase-orders.approval')
                                            && $po->status === 'pending';
                                    @endphp

                                    @if ($canDetail || $canEdit || $canPrint || $canApprove)
                                        <div class="dropdown">
                                            <button class="btn btn-soft-secondary btn-sm dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false" aria-label="Aksi {{ $po->nomor }}">
                                                <iconify-icon icon="solar:menu-dots-bold" class="align-middle fs-18">
                                                </iconify-icon>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end">

                                                {{-- DETAIL --}}
                                                @if ($canDetail)
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2"
                                                            href="{{ route('purchase-orders.show', $po) }}">
                                                            <iconify-icon icon="solar:eye-linear" class="fs-18"></iconify-icon>
                                                            Detail
                                                        </a>
                                                    </li>
                                                @endif

                                                {{-- EDIT --}}
                                                @if ($canEdit)
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2"
                                                            href="{{ route('purchase-orders.edit', $po) }}">
                                                            <iconify-icon icon="solar:pen-linear" class="fs-18"></iconify-icon>
                                                            Edit
                                                        </a>
                                                    </li>
                                                @endif

                                                {{-- CETAK --}}
                                                @if ($canPrint)
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2"
                                                            href="{{ route('purchase-orders.print', $po) }}" target="_blank"
                                                            rel="noopener">
                                                            <iconify-icon icon="solar:printer-linear" class="fs-18"></iconify-icon>
                                                            Cetak
                                                        </a>
                                                    </li>
                                                @endif

                                                {{-- APPROVAL --}}
                                                @if ($canApprove)
                                                    @if ($canDetail || $canEdit || $canPrint)
                                                        <li>
                                                            <hr class="dropdown-divider">
                                                        </li>
                                                    @endif

                                                    @foreach ([
                                                            'approved' => ['Approve', 'success', 'solar:check-circle-linear'],
                                                            'rejected' => ['Reject', 'danger', 'solar:close-circle-linear'],
                                                            'cancelled' => ['Cancel PO', 'secondary', 'solar:forbidden-circle-linear'],
                                                        ] as $status => [$teks, $warna, $ikon])
                                                        <li>
                                                            <button type="button"
                                                                class="dropdown-item d-flex align-items-center gap-2 text-{{ $warna }}"
                                                                data-bs-toggle="modal" data-bs-target="#prosesModal"
                                                                data-action="{{ route('purchase-orders.proses', $po) }}"
                                                                data-number="{{ $po->nomor }}" data-status="{{ $status }}"
                                                                data-label="{{ $teks }}" data-color="{{ $warna }}">

                                                                <iconify-icon icon="{{ $ikon }}" class="fs-18"></iconify-icon>
                                                                {{ $teks }}
                                                            </button>
                                                        </li>
                                                    @endforeach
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
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada Purchase Order.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>


            </div>
            <div class="mt-3">{{ $data->links() }}</div>

            {{-- MODAL PROSES PURCHASE ORDER --}}
            <div class="modal fade" id="prosesModal" tabindex="-1" aria-labelledby="prosesModalLabel" aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <form id="formProsesPO" method="POST">
                            @csrf

                            <div class="modal-header">
                                <h5 class="modal-title" id="prosesModalLabel">
                                    Proses Purchase Order
                                </h5>

                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body">

                                <input type="hidden" name="status" id="prosesStatus">

                                <div class="mb-3">
                                    <label class="form-label">Nomor Purchase Order</label>
                                    <input type="text" id="prosesNomor" class="form-control" readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Alasan / Keterangan
                                        <span id="alasanWajib" class="text-danger d-none">*</span>
                                    </label>

                                    <textarea name="alasan" id="prosesAlasan" class="form-control" rows="3"
                                        placeholder="Masukkan alasan jika diperlukan"></textarea>

                                    <small class="text-muted" id="alasanInfo">
                                        Alasan bersifat opsional untuk Approval.
                                    </small>
                                </div>

                                <div class="alert alert-warning mb-0" id="prosesPeringatan">
                                    Pastikan keputusan Anda sudah benar.
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                    Batal
                                </button>

                                <button type="submit" class="btn btn-success" id="btnProsesPO">
                                    Proses
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const modal = document.getElementById('prosesModal');

            if (!modal) return;

            modal.addEventListener('show.bs.modal', function (event) {

                const button = event.relatedTarget;

                const action = button.getAttribute('data-action');
                const nomor = button.getAttribute('data-number');
                const status = button.getAttribute('data-status');
                const label = button.getAttribute('data-label');
                const warna = button.getAttribute('data-color');

                const form = document.getElementById('formProsesPO');
                const judul = document.getElementById('prosesModalLabel');
                const nomorInput = document.getElementById('prosesNomor');
                const statusInput = document.getElementById('prosesStatus');
                const alasan = document.getElementById('prosesAlasan');
                const alasanWajib = document.getElementById('alasanWajib');
                const alasanInfo = document.getElementById('alasanInfo');
                const peringatan = document.getElementById('prosesPeringatan');
                const tombol = document.getElementById('btnProsesPO');

                form.action = action;

                nomorInput.value = nomor;
                statusInput.value = status;

                judul.textContent = label + ' Purchase Order';

                alasan.value = '';
                alasan.required = ['rejected', 'cancelled'].includes(status);

                alasanWajib.classList.toggle('d-none', !alasan.required);

                tombol.textContent = label;
                tombol.className = 'btn btn-' + warna;

                if (status === 'approved') {

                    alasanInfo.textContent =
                        'Alasan bersifat opsional untuk Approval.';

                    peringatan.className = 'alert alert-success mb-0';
                    peringatan.textContent =
                        'Purchase Order akan disetujui dan dapat digunakan untuk proses Terima Barang.';

                } else if (status === 'rejected') {

                    alasanInfo.textContent =
                        'Alasan wajib diisi untuk Reject.';

                    peringatan.className = 'alert alert-danger mb-0';
                    peringatan.textContent =
                        'Purchase Order akan ditolak dan dapat diedit kembali untuk diajukan ulang.';

                } else if (status === 'cancelled') {

                    alasanInfo.textContent =
                        'Alasan wajib diisi untuk Cancel PO.';

                    peringatan.className = 'alert alert-warning mb-0';
                    peringatan.textContent =
                        'Purchase Order akan dibatalkan. Permintaan Pembelian akan tersedia kembali untuk dibuatkan PO baru.';
                }

            });

        });
    </script>

@endpush