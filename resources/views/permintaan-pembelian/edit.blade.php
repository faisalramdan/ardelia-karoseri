@extends('layouts.larkon')
@php
    $rows = array_values(old('items', $pp->detail->toArray())) ?: [[]];
@endphp
@section('title', 'Edit Permintaan Pembelian')
@section('content')
    <div class="page-title-box">
        <h4 class="mb-1">Edit Permintaan Pembelian</h4>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('permintaan-pembelian.index') }}">Permintaan Pembelian</a></li>
            <li class="breadcrumb-item active">Edit Permintaan Pembelian</li>
        </ol>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">Daftar barang yang perlu dibeli. Harga diisi saat Purchase Order.</p>
        <a href="{{ route('permintaan-pembelian.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger"><strong>Periksa kembali input Anda.</strong>
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form id="pp-form" method="POST" action="{{ route('permintaan-pembelian.update', $pp) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-xl-9">
                <div class="card">
                    <div class="card-header"><h4 class="card-title mb-0">Informasi Permintaan</h4></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Permintaan</label>
                                <input class="form-control bg-light" value="{{ $pp->nomor }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggal" class="form-label">Tanggal Permintaan <span class="text-danger">*</span></label>
                                <input type="date" id="tanggal" name="tanggal" class="form-control" required value="{{ old('tanggal', $pp->tanggal->format('Y-m-d')) }}">
                            </div>
                            <div class="col-12">
                                <label for="keperluan" class="form-label">Keperluan <span class="text-danger">*</span></label>
                                <textarea id="keperluan" name="keperluan" class="form-control" rows="3" required placeholder="Masukkan Keperluan">{{ old('keperluan', $pp->keperluan) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Detail Barang</h4>
                        <button type="button" id="add-item" class="btn btn-sm btn-outline-primary">+ Tambah Barang</button>
                    </div>
                    <div class="card-body">
                        @if ($barang->isEmpty())
                            <div class="alert alert-warning">Belum ada data di Master Barang.</div>
                        @endif
                        <div class="table-responsive">
                            <table class="table align-middle mb-0" style="min-width: 850px">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px">No.</th>
                                        <th style="width: 30%">Nama Barang</th>
                                        <th style="width: 110px">Stok <br>(saat ini)</th>
                                        <th>Satuan</th>
                                        <th style="width: 120px">QTY</th>
                                        <th>Keterangan</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="item-list">
                                    @foreach ($rows as $n => $row)
                                        <tr>
                                            <td class="nomor">{{ $n + 1 }}</td>
                                            <td>
                                                <select name="items[{{ $n }}][item_id]" class="form-select" required>
                                                    <option value="">Pilih Barang</option>
                                                    @foreach ($barang as $b)
                                                        <option value="{{ $b->id }}" data-stok="{{ $b->stock ?? 0 }}" data-satuan="{{ $b->unit?->name ?? '-' }}"
                                                            @selected(($row['item_id'] ?? null) == $b->id)>{{ $b->name ? $b->name . ' - ' : '' }}{{ $b->sku }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td><input class="form-control bg-light stok" value="0" readonly tabindex="-1" aria-label="Stok <br>saat ini"></td>
                                            <td class="satuan">-</td>
                                            <td><input type="number" name="items[{{ $n }}][qty]" class="form-control" min="0.01" step="0.01" required value="{{ $row['qty'] ?? '' }}" aria-label="QTY"></td>
                                            <td><input name="items[{{ $n }}][keterangan]" class="form-control" maxlength="255" value="{{ $row['keterangan'] ?? '' }}" placeholder="Masukkan Keterangan"></td>
                                            <td><button type="button" class="btn btn-sm btn-soft-danger remove-item" aria-label="Hapus barang"><iconify-icon icon="solar:trash-bin-trash-linear" class="fs-18"></iconify-icon></button></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <label for="catatan" class="form-label mt-3">Catatan <span class="text-danger">*</span></label>
                        <textarea id="catatan" name="catatan" class="form-control" rows="3" required placeholder="Masukkan Catatan">{{ old('catatan', $pp->catatan) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="col-xl-3">
                <div class="card sticky-top" style="top: 90px; z-index: 1;">
                    <div class="card-header"><h4 class="card-title mb-0">Aksi</h4></div>
                    <div class="card-body">
                        <p class="small text-muted">Hanya permintaan Pending yang bisa diubah.</p>
                        <div class="d-grid gap-2">
                            <button id="save-pp" type="submit" class="btn btn-primary">Simpan Permintaan</button>
                            <a href="{{ route('permintaan-pembelian.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('pp-form');
            const list = document.getElementById('item-list');
            let next = list.rows.length;
            function fill(row) {
                const option = row.querySelector('select').selectedOptions[0];
                row.querySelector('.stok').value = option.dataset.stok || 0;
                row.querySelector('.satuan').textContent = option.dataset.satuan || '-';
            }
            function renumber() {
                [...list.rows].forEach((row, i) => row.querySelector('.nomor').textContent = i + 1);
            }
            document.getElementById('add-item').addEventListener('click', () => {
                const row = list.rows[0].cloneNode(true);
                row.querySelectorAll('[name]').forEach(el => {
                    el.name = el.name.replace(/items\[\d+\]/, `items[${next}]`);
                    el.value = '';
                });
                next++;
                list.append(row);
                fill(row);
                renumber();
            });
            list.addEventListener('change', e => { if (e.target.matches('select')) fill(e.target.closest('tr')); });
            list.addEventListener('click', e => {
                if (!e.target.closest('.remove-item') || list.rows.length === 1) return;
                e.target.closest('tr').remove();
                renumber();
            });
            [...list.rows].forEach(fill);
            const save = document.getElementById('save-pp');
            form.addEventListener('submit', () => { save.disabled = true; save.textContent = 'Menyimpan...'; });
            window.addEventListener('pageshow', () => { save.disabled = false; save.textContent = 'Simpan Permintaan'; });
        });
    </script>
@endpush
