<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $purchaseOrder->nomor }}</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #000;
            margin: 0;
            padding: 0;
            background: #fff;
        }

        .page {
            width: 100%;
            margin: 0 auto;
        }

        /* KOP SURAT */
        .kop {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .kop td {
            border: none;
            vertical-align: middle;
            padding: 0;
        }

        .kop-logo {
            width: 35%;
            text-align: left;
            padding-right: 15px !important;
        }

        .kop-logo img {
            max-width: 100%;
            max-height: 65px;
            object-fit: contain;
        }

        .kop-identitas {
            width: 65%;
            text-align: center;
        }

        .kop-nama {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1px;
            line-height: 1.2;
            margin: 0 0 3px;
            text-transform: uppercase;
        }

        .kop-alamat {
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
        }

        .kop-garis {
            border: 0;
            border-top: 2px solid #000;
            border-bottom: 1px solid #000;
            height: 3px;
            margin: 9px 0 13px;
        }

        /* JUDUL */
        .judul {
            text-align: center;
            margin-bottom: 12px;
        }

        .judul h3 {
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
            margin: 0 0 5px;
        }

        .judul .nomor {
            font-size: 13px;
        }

        /* INFORMASI */
        .informasi {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .informasi td {
            border: none;
            padding: 3px 0;
            vertical-align: top;
            font-size: 10px;
        }

        .informasi .kolom-kiri {
            width: 50%;
        }

        .informasi .kolom-kanan {
            width: 50%;
        }

        .informasi .label {
            display: inline-block;
            width: 82px;
        }

        .informasi .separator {
            display: inline-block;
            width: 10px;
        }

        /* PEMBUKA */
        .pembuka {
            line-height: 1.6;
            margin-bottom: 8px;
        }

        /* TABEL BARANG */
        .barang {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 8px;
        }

        .barang th,
        .barang td {
            border: 1px solid #000;
            padding: 6px 7px;
            vertical-align: middle;
            overflow-wrap: break-word;
        }

        .barang th {
            background: #ffff00;
            text-align: center;
            font-weight: bold;
        }

        .barang td {
            line-height: 1.4;
        }

        .barang .nomor {
            width: 7%;
            text-align: center;
        }

        .barang .nama {
            width: 27%;
        }


        .barang .satuan {
            width: 15%;
        }

        .barang .qty {
            width: 10%;
            text-align: center;
        }

        .barang .harga {
            width: 17%;
            text-align: right;
        }

        .barang .jumlah {
            width: 19%;
            text-align: right;
        }

        .barang .keterangan {
            width: 20%;
        }

        .barang .baris-total td {
            background: #ffff00;
            font-weight: bold;
        }

        .barang .baris-total .label-total {
            text-align: center;
        }

        .barang .baris-total .qty-total {
            text-align: center;
        }

        .barang .baris-total .jumlah-total {
            text-align: right;
        }

        /* CATATAN DAN PENUTUP */
        .catatan {
            margin-top: 10px;
            line-height: 1.6;
        }

        .penutup {
            margin-top: 5px;
            line-height: 1.6;
        }

        /* TANDA TANGAN */
        .ttd {
            width: 100%;
            margin-top: 40px;
            border-collapse: collapse;
        }

        .ttd td {
            border: none;
            padding: 0;
        }

        .ttd-kanan {
            width: 50%;
            text-align: center;
            margin-left: auto;
        }

        .ttd-space {
            height: 65px;
        }

        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
        }

        .ttd-jabatan {
            margin-top: 5px;
        }

        /* TOMBOL CETAK */
        .no-print {
            margin-bottom: 15px;
        }

        .no-print button {
            padding: 7px 18px;
            cursor: pointer;
        }

        @media print {
            body {
                background: #fff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            .barang th,
            .barang .baris-total td {
                background: #ffff00 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .barang tr,
            .ttd {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="page">

        <div class="no-print">
            <button type="button" onclick="window.print()">
                Cetak Dokumen
            </button>
        </div>

        {{-- KOP SURAT --}}
        <table class="kop">
            <tr>
                <td class="kop-logo">
                    @if ($setting?->website_logo)
                        <img src="{{ asset('storage/' . $setting->website_logo) }}" alt="Logo Perusahaan">
                    @endif
                </td>

                <td class="kop-identitas">
                    <div class="kop-nama">
                        {{ $setting?->name ?? config('app.name') }}
                    </div>

                    @if ($setting?->address)
                        <div class="kop-alamat">
                            {{ $setting->address }}
                        </div>
                    @endif

                    <div class="kop-alamat">
                        @if ($setting?->email)
                            {{ $setting->email }}
                        @endif

                        @if ($setting?->email && $setting?->phone)
                            &nbsp; | &nbsp;
                        @endif

                        @if ($setting?->phone)
                            Telp. {{ $setting->phone }}
                        @endif
                    </div>
                </td>
            </tr>
        </table>
        {{-- GARIS PEMBATAS KOP --}}
        <hr class="kop-garis">

        {{-- JUDUL DOKUMEN --}}
        <div class="judul">
            <h3>PURCHASE ORDER</h3>

            <div class="nomor">
                {{ $purchaseOrder->nomor }}
            </div>
        </div>

        {{-- INFORMASI PO --}}
        <table class="informasi">
            <tr>
                <td class="kolom-kiri">
                    <span class="label">Tanggal</span>
                    <span class="separator">:</span>
                    {{ $purchaseOrder->tanggal
    ->locale('id')
    ->translatedFormat('j F Y') }}
                </td>

                <td class="kolom-kanan">
                    <span class="label">Kepada Yth.</span>
                    <span class="separator">:</span>
                    <strong>
                        {{ $purchaseOrder->supplier?->supplier_name ?? '-' }}
                    </strong>
                </td>
            </tr>
        </table>

        {{-- PEMBUKA --}}
        <div class="pembuka">
            Dengan Hormat,<br>

            Bersama ini kami menyatakan setuju dengan penawaran yang telah
            disepakati untuk pembelian :
        </div>

        {{-- DETAIL BARANG --}}
        <table class="barang">
            <thead>
                <tr>
                    <th class="nomor">No.</th>
                    <th class="nama">Nama Barang</th>
                    <th class="satuan">Satuan</th>
                    <th class="qty">QTY</th>
                    <th class="harga">Harga</th>
                    <th class="jumlah">Jumlah</th>
                    <th class="keterangan">Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($purchaseOrder->details as $d)
                    <tr>
                        <td class="nomor">
                            {{ $loop->iteration }}
                        </td>

                        <td class="nama">
                            {{ $d->item?->name ?? '-' }}
                        </td>
                        <td class="satuan">
                            {{ $d->satuan ?? '-' }}
                        </td>

                        <td class="qty">
                            {{ number_format((float) $d->qty, 0, ',', '.') }}
                        </td>

                        <td class="harga">
                            {{ number_format((float) $d->harga, 0, ',', '.') }}
                        </td>

                        <td class="jumlah">
                            {{ number_format((float) $d->jumlah, 0, ',', '.') }}
                        </td>

                        <td class="keterangan">
                            {{ $d->keterangan ?: '-' }}
                        </td>
                    </tr>
                @endforeach

                {{-- TOTAL --}}
                <tr class="baris-total">
                    <td colspan="3" class="label-total">
                        Total
                    </td>

                    <td class="qty-total">
                        {{ number_format(
    (float) $purchaseOrder->details->sum('qty'),
    0,
    ',',
    '.'
) }}
                    </td>

                    <td></td>

                    <td class="jumlah-total">
                        {{ number_format((float) $purchaseOrder->total, 0, ',', '.') }}
                    </td>

                    <td></td>
                </tr>
            </tbody>
        </table>

        {{-- KETERANGAN --}}
        <div class="catatan">
            Keterangan :<br>
            {{ $purchaseOrder->keterangan ?: '-' }}
        </div>

        {{-- PENUTUP --}}
        <div class="penutup">
            Demikian Purchase Order ini dibuat sesuai dengan kesepakatan
            yang sudah disepakati.<br>

            Terima Kasih atas perhatian dan kerja samanya.
        </div>

        {{-- TANDA TANGAN --}}
        <table class="ttd">
            <tr>
                <td style="width: 50%;"></td>

                <td style="width: 50%; text-align: center;">
                    <div>Hormat Kami,</div>

                    <div class="ttd-space"></div>

                    <div class="ttd-nama">
                        {{ $purchaseOrder->creator?->name ?? '........................' }}
                    </div>

                    <div class="ttd-jabatan">
                        PURCHASING
                    </div>
                </td>
            </tr>
        </table>

    </div>

</body>

</html>