<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pp->nomor }}</title>

    <style>
        /* =====================================
           PENGATURAN KERTAS A4
        ===================================== */
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #000;
            margin: 0;
            padding: 0;
            background: #fff;
        }

        .page {
            width: 100%;
            margin: 0 auto;
        }

        /* =====================================
           KOP SURAT PERUSAHAAN
        ===================================== */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin: 0;
        }

        .kop-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .kop-logo {
            width: 25%;
            text-align: center;
            padding-right: 8px !important;
        }

        .kop-logo img {
            display: block;
            width: auto;
            height: auto;
            max-width: 100%;
            max-height: 75px;
            margin: 0 auto;
            object-fit: contain;
        }

        .kop-identitas {
            width: 75%;
            text-align: center;
            padding: 0 5px !important;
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

        /* =====================================
           JUDUL DOKUMEN
        ===================================== */
        .judul-dokumen {
            text-align: center;
            margin-bottom: 12px;
        }

        .judul-dokumen h3 {
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
            margin: 0 0 5px;
        }

        .judul-dokumen .nomor {
            font-size: 13px;
        }

        /* =====================================
           INFORMASI DOKUMEN
        ===================================== */
        .info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            table-layout: fixed;
        }

        .info td {
            border: none;
            padding: 3px 2px;
            vertical-align: top;
            line-height: 1.4;
        }

        .info .label {
            width: 115px;
        }

        .info .separator {
            width: 12px;
            text-align: center;
        }

        /* =====================================
           TABEL BARANG
        ===================================== */
        .barang {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            table-layout: fixed;
        }

        .barang th,
        .barang td {
            border: 1px solid #000;
            padding: 7px 6px;
            vertical-align: top;
            overflow-wrap: break-word;
        }

        .barang th {
            text-align: center;
            font-weight: bold;
            background: #ffff00;
        }

        .barang td {
            line-height: 1.4;
        }

        .barang .nomor {
            width: 7%;
            text-align: center;
        }

        .barang .nama {
            width: 35%;
        }

        .barang .qty {
            width: 12%;
            text-align: right;
        }

        .barang .satuan {
            width: 16%;
            text-align: center;
        }

        .barang .keterangan {
            width: 30%;
        }

        /* =====================================
           CATATAN
        ===================================== */
        .catatan {
            margin-top: 15px;
            line-height: 1.5;
            overflow-wrap: break-word;
        }

        /* =====================================
           TANDA TANGAN
        ===================================== */
        .ttd {
            width: 100%;
            border-collapse: collapse;
            margin-top: 35px;
            page-break-inside: avoid;
        }

        .ttd td {
            width: 50%;
            border: none;
            text-align: center;
            vertical-align: top;
            padding: 0 10px;
        }

        .ttd-space {
            height: 75px;
        }

        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
        }

        /* =====================================
           PRINT
        ===================================== */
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

            .page {
                width: 100%;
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

        {{-- TOMBOL CETAK --}}
        <div class="no-print">
            <button type="button" onclick="window.print()">
                Cetak Dokumen
            </button>
        </div>

        {{-- =====================================
        KOP SURAT PERUSAHAAN
        ====================================== --}}
        <table class="kop-table">
            <tr>

                {{-- LOGO --}}
                <td class="kop-logo">
                    @if ($setting?->website_logo)
                        <img src="{{ asset('storage/' . $setting->website_logo) }}" alt="Logo Perusahaan">
                    @endif
                </td>

                {{-- IDENTITAS PERUSAHAAN --}}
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
                            E-mail: {{ $setting->email }}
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
        <div class="judul-dokumen">
            <h3>PERMINTAAN PEMBELIAN</h3>

            <div class="nomor">
                {{ $pp->nomor }}
            </div>
        </div>


        {{-- =====================================
        INFORMASI PERMINTAAN PEMBELIAN
        ====================================== --}}
        <table class="info">

            <tr>
                <td class="label">Tanggal</td>
                <td class="separator">:</td>
                <td>{{ $pp->tanggal->format('d/m/Y') }}</td>
            </tr>

            <tr>
                <td class="label">Pemohon</td>
                <td class="separator">:</td>
                <td>{{ $pp->pemohon?->name ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label">Status</td>
                <td class="separator">:</td>
                <td>
                    {{ \App\Models\PermintaanPembelian::STATUS[$pp->status][0] ?? $pp->status }}
                </td>
            </tr>

            <tr>
                <td class="label">Keperluan</td>
                <td class="separator">:</td>
                <td>{{ $pp->keperluan }}</td>
            </tr>

        </table>


        {{-- =====================================
        DETAIL BARANG
        ====================================== --}}
        <table class="barang">

            <thead>
                <tr>
                    <th class="nomor">No.</th>
                    <th class="nama">Nama Barang</th>
                    <th class="qty">QTY</th>
                    <th class="satuan">Satuan</th>
                    <th class="keterangan">Keterangan</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($pp->detail as $d)

                    <tr>
                        <td class="nomor">
                            {{ $loop->iteration }}
                        </td>

                        <td class="nama">
                            {{ $d->item?->name ?? '-' }}
                        </td>

                        <td class="qty">
                            {{ number_format((float) $d->qty, 2, ',', '.') }}
                        </td>

                        <td class="satuan">
                            {{ $d->satuan }}
                        </td>

                        <td class="keterangan">
                            {{ $d->keterangan ?? '-' }}
                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>


        {{-- =====================================
        CATATAN DAN ALASAN APPROVAL
        ====================================== --}}
        <div class="catatan">
            <b>Catatan:</b>
            {{ $pp->catatan ?? '-' }}
        </div>

        @if ($pp->alasan)

            <div class="catatan">
                <b>
                    Keterangan
                    {{ $pp->status === 'rejected' ? 'Reject' : 'Approval' }}:
                </b>

                {{ $pp->alasan }}
            </div>

        @endif


        {{-- =====================================
        TANDA TANGAN
        ====================================== --}}
        <table class="ttd">

            <tr>
                <td>
                    Pemohon,
                    <div class="ttd-space"></div>

                    <span class="ttd-name">
                        {{ $pp->pemohon?->name ?? '........................' }}
                    </span>
                </td>

                <td>
                    {{ $pp->status === 'rejected' ? 'Ditolak oleh,' : 'Disetujui oleh,' }}

                    <div class="ttd-space"></div>

                    <span class="ttd-name">
                        {{ $pp->pemroses?->name ?? '........................' }}
                    </span>
                </td>
            </tr>

        </table>

    </div>

</body>

</html>