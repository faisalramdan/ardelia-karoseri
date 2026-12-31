@extends('layouts.larkon')
@section('title', 'Detail Permintaan Pembelian')
@section('content')
    @php
        [$statusLabel, $statusColor] = \App\Models\PermintaanPembelian::STATUS[$pp->status] ?? [ucfirst($pp->status), 'secondary'];
        $pending = $pp->status === 'pending';
        $canEdit = $pp->bisaDiedit() && auth()->user()->can('permintaan-pembelian.edit');
        $canCancel = $pp->bisaDibatalkan() && auth()->user()->can('permintaan-pembelian.edit');
        $canApprove = $pending && auth()->user()->can('permintaan-pembelian.approval');
        $canPrint = auth()->user()->can('permintaan-pembelian.print');
        $aksi = ['approved' => ['Approve', 'success', 'bx-check-circle'], 'rejected' => ['Reject', 'danger', 'bx-x-circle']];
    @endphp

    <div class="page-title-box">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('permintaan-pembelian.index') }}">Permintaan Pembelian</a></li>
            <li class="breadcrumb-item active">Detail Permintaan Pembelian</li>
        </ol>
    </div>

    @foreach (['success' => 'success', 'error' => 'danger'] as $key => $type)
        @if (session($key))
            <div class="alert alert-{{ $type }} alert-dismissible fade show">{{ session($key) }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
    @endforeach
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="card">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h4 class="mb-0">{{ $pp->nomor }}</h4>
                    <span class="badge bg-{{ $statusColor }}-subtle text-{{ $statusColor }}">{{ $statusLabel }}</span>
                </div>
                <p class="text-muted mb-0">Detail informasi Permintaan Pembelian.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('permintaan-pembelian.index') }}" class="btn btn-light"><i class="bx bx-arrow-back me-1"></i> Kembali</a>
                @if ($canEdit)
                    <a href="{{ route('permintaan-pembelian.edit', $pp) }}" class="btn btn-warning"><i class="bx bx-edit me-1"></i> Edit</a>
                @endif
                @if ($canPrint)
                    <a href="{{ route('permintaan-pembelian.print', $pp) }}" class="btn btn-outline-primary" target="_blank" rel="noopener"><i class="bx bx-printer me-1"></i> Cetak</a>
                @endif
                @if ($canApprove)
                    @foreach ($aksi as $status => [$teks, $warna, $ikon])
                        <button type="button" class="btn btn-{{ $status === 'approved' ? '' : 'outline-' }}{{ $warna }}" data-bs-toggle="modal" data-bs-target="#{{ $status }}Modal">
                            <i class="bx {{ $ikon }} me-1"></i> {{ $teks }}
                        </button>
                    @endforeach
                @endif
                @if ($canCancel)
                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#batalModal">
                        <i class="bx bx-block me-1"></i> Cancel
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h4 class="card-title mb-0">Informasi Permintaan</h4></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4"><label class="text-muted mb-1">Nomor</label><div class="fw-semibold">{{ $pp->nomor }}</div></div>
                <div class="col-md-4"><label class="text-muted mb-1">Tanggal</label><div class="fw-semibold">{{ $pp->tanggal->format('d/m/Y') }}</div></div>
                <div class="col-md-4"><label class="text-muted mb-1">Pemohon</label><div class="fw-semibold">{{ $pp->pemohon?->name ?? '-' }}</div></div>
                @foreach (['Keperluan' => $pp->keperluan, 'Catatan' => $pp->catatan] as $label => $isi)
                    <div class="col-12">
                        <label class="text-muted mb-2">{{ $label }}</label>
                        <div class="border rounded bg-light-subtle p-3" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $isi ?: '-' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Detail Barang</h4>
            <span class="badge bg-primary-subtle text-primary">{{ $pp->detail->count() }} Barang</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-nowrap align-middle mb-0">
                <thead class="bg-light-subtle">
                    <tr><th width="50">No</th><th>Nama Barang</th><th>Stok saat diajukan</th><th>QTY</th><th>Satuan</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    @forelse ($pp->detail as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $d->item?->name ?? '-' }}</td>
                            <td>{{ (float) $d->stok_saat_ini }}</td>
                            <td>{{ (float) $d->qty }}</td>
                            <td>{{ $d->satuan }}</td>
                            <td class="text-wrap">{{ $d->keterangan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($pp->diproses_pada)
        @php
            [$judulInfo, $warna] = match ($pp->status) {
                'rejected' => ['Reject', 'danger'],
                'canceled' => ['Cancel', 'secondary'],
                default    => ['Approval', 'success'],
            };
        @endphp
        <div class="card border border-{{ $warna }}">
            <div class="card-header bg-{{ $warna }}-subtle">
                <h4 class="card-title text-{{ $warna }} mb-0">Informasi {{ $judulInfo }}</h4>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="text-muted mb-1">Diproses Oleh</label><div class="fw-semibold">{{ $pp->pemroses?->name ?? '-' }}</div></div>
                    <div class="col-md-6"><label class="text-muted mb-1">Diproses Pada</label><div class="fw-semibold">{{ $pp->diproses_pada->format('d/m/Y H:i') }}</div></div>
                    <div class="col-12">
                        <label class="text-muted mb-2">Alasan / Keterangan</label>
                        <div class="border rounded p-3" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $pp->alasan ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header"><h4 class="card-title mb-0">Informasi Audit</h4></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4"><label class="text-muted mb-1">Created By</label><div class="fw-semibold">{{ $pp->pemohon?->name ?? '-' }}</div></div>
                <div class="col-md-4"><label class="text-muted mb-1">Created At</label><div>{{ $pp->created_at?->format('d/m/Y H:i') ?? '-' }}</div></div>
                <div class="col-md-4"><label class="text-muted mb-1">Updated At</label><div>{{ $pp->updated_at?->format('d/m/Y H:i') ?? '-' }}</div></div>
            </div>
        </div>
    </div>

    @if ($canApprove)
        @foreach ($aksi as $status => [$teks, $warna, $ikon])
            <div class="modal fade" id="{{ $status }}Modal" tabindex="-1" aria-labelledby="{{ $status }}Title" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('permintaan-pembelian.proses', $pp) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="{{ $status }}">
                            <div class="modal-header">
                                <h5 class="modal-title" id="{{ $status }}Title">{{ $teks }} Permintaan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p>Permintaan: <strong>{{ $pp->nomor }}</strong></p>
                                <label for="alasan-{{ $status }}" class="form-label">Alasan / Keterangan <span class="text-danger">*</span></label>
                                <textarea id="alasan-{{ $status }}" name="alasan" class="form-control" rows="4" maxlength="1000" required></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kembali</button>
                                <button type="submit" class="btn btn-{{ $warna }}">Ya, {{ $teks }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
    @if ($canCancel)
    <div class="modal fade" id="batalModal" tabindex="-1" aria-labelledby="batalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('permintaan-pembelian.batal', $pp) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="batalTitle">Cancel Permintaan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Permintaan: <strong>{{ $pp->nomor }}</strong></p>
                        <p class="text-danger">Setelah di-cancel, permintaan ini tidak bisa diubah lagi.</p>
                        <label for="alasanBatal" class="form-label">Alasan <span class="text-danger">*</span></label>
                        <textarea id="alasanBatal" name="alasan" class="form-control" rows="4" maxlength="1000" required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kembali</button>
                        <button type="submit" class="btn btn-danger">Ya, Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection