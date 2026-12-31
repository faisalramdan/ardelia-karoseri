@extends('layouts.larkon')
@section('title', 'Buat Purchase Order')
@section('content')
    <div class="page-title-box">
        <h4 class="mb-1">Buat Purchase Order</h4>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('purchase-orders.index') }}">Purchase Order</a></li>
            <li class="breadcrumb-item active">Buat</li>
        </ol>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">Tambah pesanan pembelian.</p>
        <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $error)
            <li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form id="po-form" method="POST" action="{{ route('purchase-orders.store') }}">
        @csrf
        <div class="row">
            <div class="col-xl-9">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Informasi Pesanan Pembelian</h4>
                    </div>
                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label">No. PO</label>
                            <input class="form-control bg-light" value="Auto Generate" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Pesanan <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control" required
                                value="{{ old('tanggal', now()->toDateString()) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Permintaan / Pemohon <span class="text-danger">*</span></label>
                            <select name="permintaan_pembelian_id" id="permintaan" class="form-select" required>
                                <option value="">Pilih No. Permintaan</option>
                                @foreach ($permintaan as $pp)
                                    <option value="{{ $pp['id'] }}" @selected(old('permintaan_pembelian_id') == $pp['id'])>
                                        {{ $pp['label'] }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($permintaan->isEmpty())
                                <small class="text-warning">Belum ada permintaan berstatus Approved.</small>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Keperluan</label>
                            <textarea id="keperluan" class="form-control bg-light" rows="3" readonly
                                placeholder="Silakan pilih No. Permintaan"></textarea>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Informasi Supplier</h4>
                    </div>
                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Supplier <span class="text-danger">*</span></label>
                            <select name="supplier_id" id="supplier" class="form-select" required>
                                <option value="">Pilih Supplier</option>
                                @foreach ($suppliers as $s)
                                    <option value="{{ $s->id }}" data-phone="{{ $s->phone }}" data-address="{{ $s->address }}"
                                        @selected(old('supplier_id') == $s->id)>{{ $s->supplier_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon</label>
                            <input id="phone" class="form-control bg-light" readonly placeholder="Silahkan pilih Supplier">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Referensi / Penawaran</label>
                            <input name="referensi" class="form-control" maxlength="255" value="{{ old('referensi') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alamat</label>
                            <textarea id="address" class="form-control bg-light" rows="3" readonly
                                placeholder="Silahkan pilih Supplier"></textarea>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Detail Barang</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0" style="min-width: 900px">
                                <thead class="table-light">
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Barang</th>
                                        <th>QTY Permintaan</th>
                                        <th>Satuan</th>
                                        <th style="width: 110px">QTY Pesanan</th>
                                        <th style="width: 150px">Harga</th>
                                        <th class="text-end">Jumlah</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody id="items"></tbody>
                            </table>
                        </div>
                        <small class="text-muted">Isi QTY 0 untuk barang yang tidak dipesan.</small>
                        <div class="mt-3">
                            <label class="form-label">Keterangan <span class="text-danger">*</span></label>
                            <textarea name="keterangan" class="form-control" rows="3" required maxlength="2000"
                                placeholder="Masukkan Keterangan Pembelian">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3">
                <div class="sticky-top" style="top: 90px; z-index: 1;">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Aksi</h4>
                        </div>
                        <div class="card-body d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Simpan PO</button>
                            <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Ringkasan</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2"><span>Sub Total</span><span id="subtotal">Rp
                                    0</span></div>
                            @foreach (['diskon' => 'Diskon', 'ongkir' => 'Ongkir'] as $field => $label)
                                <div class="mb-2">
                                    <label class="form-label mb-1">{{ $label }}</label>
                                    <input type="number" id="{{ $field }}" name="{{ $field }}" class="form-control text-end"
                                        min="0" step="0.01" value="{{ old($field, 0) }}">
                                </div>
                            @endforeach
                            <hr>
                            <div class="d-flex justify-content-between fw-bold fs-16"><span>Total</span><span id="total">Rp
                                    0</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <template id="row">
        <tr>
            <td data-no></td>
            <td data-nama></td>
            <td data-diminta></td>
            <td data-satuan></td>
            <td><input type="number" class="form-control" data-qty min="0" step="0.01" required></td>
            <td><input type="number" class="form-control text-end" data-harga min="0" step="0.01" required></td>
            <td class="text-end text-nowrap" data-jumlah></td>
            <td data-ket></td>
        </tr>
    </template>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const data = @json($permintaan);
            const old = @json((object) old('items', []));
            const $ = id => document.getElementById(id);
            const rupiah = n => 'Rp ' + n.toLocaleString('id-ID');

            function hitung() {
                let subtotal = 0;
                [...$('items').rows].forEach(tr => {
                    const qty = Number(tr.querySelector('[data-qty]')?.value);
                    const harga = Number(tr.querySelector('[data-harga]')?.value);
                    const jumlah = qty * harga;
                    subtotal += jumlah;
                    tr.querySelector('[data-jumlah]').textContent = rupiah(jumlah);
                });
                $('subtotal').textContent = rupiah(subtotal);
                $('total').textContent = rupiah(subtotal - Number($('diskon').value) + Number($('ongkir').value));
            }

            function tampilkan(useOld) {
                const pp = data.find(p => p.id == $('permintaan').value);
                $('keperluan').value = pp?.keperluan || '';
                $('items').replaceChildren();
                (pp?.detail || []).forEach((d, i) => {
                    const tr = $('row').content.firstElementChild.cloneNode(true);
                    const set = (key, value) => tr.querySelector(`[data-${key}]`).textContent = value;
                    set('no', i + 1);
                    set('nama', d.nama);
                    set('diminta', d.qty);
                    set('satuan', d.satuan);
                    set('ket', d.keterangan || '-');
                    const qty = tr.querySelector('[data-qty]');
                    const harga = tr.querySelector('[data-harga]');
                    qty.name = `items[${d.id}][qty]`;
                    harga.name = `items[${d.id}][harga]`;
                    qty.value = (useOld && old[d.id]?.qty) || d.qty;
                    harga.value = (useOld && old[d.id]?.harga) || '';
                    $('items').append(tr);
                });
                hitung();
            }

            function supplier() {
                const o = $('supplier').selectedOptions[0];
                $('phone').value = o.dataset.phone || '';
                $('address').value = o.dataset.address || '';
            }

            $('permintaan').addEventListener('change', () => tampilkan(false));
            $('supplier').addEventListener('change', supplier);
            $('po-form').addEventListener('input', hitung);
            tampilkan(true);
            supplier();
        });
    </script>
@endpush