
@extends('layouts.larkon')

@section('title', 'Edit Purchase Order')

@section('content')
    <div class="page-title-box">
        <h4 class="mb-1">Edit Purchase Order</h4>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('purchase-orders.index') }}">Purchase Order</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">Ubah pesanan pembelian.</p>
        <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="po-form" method="POST" action="{{ route('purchase-orders.update', $purchaseOrder) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-xl-9">

                {{-- INFORMASI PURCHASE ORDER --}}
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Informasi Pesanan Pembelian</h4>
                    </div>

                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label">No. PO</label>
                            <input class="form-control bg-light"
                                value="{{ $purchaseOrder->nomor }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Pesanan <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control" required
                                value="{{ old('tanggal', $purchaseOrder->tanggal->format('Y-m-d')) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No. Permintaan / Pemohon</label>
                            <input class="form-control bg-light"
                                value="{{ $purchaseOrder->permintaan?->nomor ?? '-' }} / {{ $purchaseOrder->permintaan?->pemohon?->name ?? '-' }}"
                                readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Keperluan</label>
                            <textarea class="form-control bg-light" rows="3" readonly>{{ $purchaseOrder->permintaan?->keperluan ?? '-' }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- INFORMASI SUPPLIER --}}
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
                                    <option value="{{ $s->id }}"
                                        data-phone="{{ $s->phone }}"
                                        data-address="{{ $s->address }}"
                                        @selected(old('supplier_id', $purchaseOrder->supplier_id) == $s->id)>
                                        {{ $s->supplier_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No. Telepon</label>
                            <input id="phone" class="form-control bg-light" readonly
                                placeholder="Silakan pilih Supplier">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No. Referensi / Penawaran</label>
                            <input name="referensi" class="form-control" maxlength="255"
                                value="{{ old('referensi', $purchaseOrder->referensi) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Alamat</label>
                            <textarea id="address" class="form-control bg-light" rows="3" readonly
                                placeholder="Silakan pilih Supplier"></textarea>
                        </div>
                    </div>
                </div>

                {{-- DETAIL BARANG --}}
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

                                <tbody id="items">
                                    @foreach ($purchaseOrder->details as $i => $detail)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $detail->item?->name ?? '-' }}</td>
                                            <td>{{ number_format((float) $detail->qty_permintaan, 2, ',', '.') }}</td>
                                            <td>{{ $detail->satuan }}</td>

                                            <td>
                                                <input type="number"
                                                    name="items[{{ $detail->id }}][qty]"
                                                    class="form-control"
                                                    data-qty
                                                    min="0"
                                                    step="0.01"
                                                    required
                                                    value="{{ old('items.' . $detail->id . '.qty', $detail->qty) }}">
                                            </td>

                                            <td>
                                                <input type="number"
                                                    name="items[{{ $detail->id }}][harga]"
                                                    class="form-control text-end"
                                                    data-harga
                                                    min="0"
                                                    step="0.01"
                                                    required
                                                    value="{{ old('items.' . $detail->id . '.harga', $detail->harga) }}">
                                            </td>

                                            <td class="text-end text-nowrap" data-jumlah>
                                                Rp {{ number_format((float) $detail->jumlah, 0, ',', '.') }}
                                            </td>

                                            <td>{{ $detail->keterangan ?: '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <small class="text-muted">
                            Isi QTY 0 untuk barang yang tidak dipesan.
                        </small>

                        <div class="mt-3">
                            <label class="form-label">Keterangan <span class="text-danger">*</span></label>
                            <textarea name="keterangan" class="form-control" rows="3" required maxlength="2000"
                                placeholder="Masukkan Keterangan Pembelian">{{ old('keterangan', $purchaseOrder->keterangan) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PANEL KANAN --}}
            <div class="col-xl-3">
                <div class="sticky-top" style="top: 90px; z-index: 1;">

                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Aksi</h4>
                        </div>

                        <div class="card-body d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                Update PO
                            </button>

                            <a href="{{ route('purchase-orders.index') }}"
                                class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Ringkasan</h4>
                        </div>

                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Sub Total</span>
                                <span id="subtotal">Rp 0</span>
                            </div>

                            @foreach (['diskon' => 'Diskon', 'ongkir' => 'Ongkir'] as $field => $label)
                                <div class="mb-2">
                                    <label class="form-label mb-1">{{ $label }}</label>
                                    <input type="number"
                                        id="{{ $field }}"
                                        name="{{ $field }}"
                                        class="form-control text-end"
                                        min="0"
                                        step="0.01"
                                        value="{{ old($field, $purchaseOrder->$field) }}">
                                </div>
                            @endforeach

                            <hr>

                            <div class="d-flex justify-content-between fw-bold fs-16">
                                <span>Total</span>
                                <span id="total">Rp 0</span>
                            </div>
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
            const $ = id => document.getElementById(id);
            const rupiah = n => 'Rp ' + n.toLocaleString('id-ID');

            function hitung() {
                let subtotal = 0;

                [...$('items').rows].forEach(tr => {
                    const qty = Number(tr.querySelector('[data-qty]')?.value || 0);
                    const harga = Number(tr.querySelector('[data-harga]')?.value || 0);
                    const jumlah = qty * harga;

                    subtotal += jumlah;

                    tr.querySelector('[data-jumlah]').textContent = rupiah(jumlah);
                });

                $('subtotal').textContent = rupiah(subtotal);

                const diskon = Number($('diskon').value || 0);
                const ongkir = Number($('ongkir').value || 0);

                $('total').textContent = rupiah(subtotal - diskon + ongkir);
            }

            function supplier() {
                const option = $('supplier').selectedOptions[0];

                $('phone').value = option?.dataset.phone || '';
                $('address').value = option?.dataset.address || '';
            }

            $('supplier').addEventListener('change', supplier);
            $('po-form').addEventListener('input', hitung);

            supplier();
            hitung();
        });
    </script>
@endpush
