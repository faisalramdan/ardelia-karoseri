<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Job Order - {{ $jobOrder->job_order_number }}
    </title>

    <style>
        /* ==========================================
           RESET
        ========================================== */

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: #e9ecef;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #222;
        }

        /* ==========================================
           PRINT TOOLBAR
        ========================================== */

        .print-toolbar {
            width: 210mm;
            max-width: calc(100% - 30px);
            margin: 20px auto 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .toolbar-title {
            font-size: 14px;
            font-weight: 600;
            color: #495057;
        }

        .toolbar-actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            display: inline-block;
            padding: 9px 16px;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: #405189;
            color: #fff;
        }

        .btn-secondary {
            background: #fff;
            color: #495057;
            border: 1px solid #ced4da;
        }

        /* ==========================================
           A4 PAPER
        ========================================== */

        .paper {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 30px;
            padding: 12mm;
            background: #fff;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .08);
        }

        /* ==========================================
           COMPANY HEADER
        ========================================== */

        .company-header {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 12px;
            border-bottom: 3px double #222;
        }

        .company-logo {
            max-width: 120px;
            max-height: 65px;
            object-fit: contain;
        }

        .company-info {
            flex: 1;
        }

        .company-name {
            font-size: 21px;
            font-weight: 700;
            letter-spacing: .5px;
            margin: 0 0 3px;
            text-transform: uppercase;
        }

        .company-address {
            font-size: 10px;
            line-height: 1.5;
            color: #555;
            white-space: pre-line;
        }

        /* ==========================================
           DOCUMENT TITLE
        ========================================== */

        .document-title {
            text-align: center;
            margin: 15px 0 14px;
        }

        .document-title h1 {
            margin: 0;
            font-size: 23px;
            letter-spacing: 2px;
            line-height: 1.3;
        }

        .document-number {
            font-size: 13px;
            font-weight: 600;
            margin-top: 3px;
        }

        .status {
            display: inline-block;
            border: 1px solid #777;
            border-radius: 3px;
            padding: 2px 9px;
            margin-top: 6px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-cancelled {
            color: #b91c1c;
            border-color: #b91c1c;
        }

        .status-completed {
            color: #166534;
            border-color: #166534;
        }

        /* ==========================================
           SECTION
        ========================================== */

        .section {
            margin-top: 13px;
        }

        .section-title {
            margin: 0 0 6px;
            padding: 5px 8px;
            background: #f0f0f0;
            border-top: 1px solid #bdbdbd;
            border-bottom: 1px solid #bdbdbd;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .3px;
            text-transform: uppercase;
            break-after: avoid;
            page-break-after: avoid;
        }

        /* ==========================================
           INFORMATION TABLE
        ========================================== */

        .info-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .info-table td {
            padding: 4px 3px;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        .info-table .label {
            width: 19%;
            color: #555;
        }

        .info-table .separator {
            width: 2%;
            text-align: center;
        }

        .info-table .value {
            width: 29%;
            font-weight: 600;
            padding-right: 10px;
        }

        .info-table tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        /* ==========================================
           PROJECT PRICE
        ========================================== */

        .price-box {
            margin-top: 10px;
            border: 1px solid #aaa;
            padding: 8px 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            break-inside: avoid;
        }

        .price-label {
            font-size: 11px;
            font-weight: 600;
        }

        .price-value {
            font-size: 15px;
            font-weight: 700;
        }

        /* ==========================================
           SPECIFICATION
        ========================================== */

        .specification {
            min-height: 65px;
            padding: 8px 4px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            line-height: 1.6;
        }

        /* ==========================================
           STATUS INFORMATION
        ========================================== */

        .status-information {
            margin-top: 12px;
            padding: 9px 10px;
            border: 1px solid #999;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .status-information-title {
            font-weight: 700;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .status-information.cancelled {
            border-color: #b91c1c;
        }

        .status-notes {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        /* ==========================================
           SIGNATURE
        ========================================== */

        .signature-section {
            margin-top: 22px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .signature-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .signature-table td {
            width: 33.333%;
            text-align: center;
            vertical-align: top;
            padding: 0 14px;
        }

        .signature-title {
            font-size: 11px;
            font-weight: 600;
        }

        .signature-space {
            height: 65px;
        }

        .signature-name {
            border-top: 1px solid #555;
            padding-top: 5px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        /* ==========================================
           FOOTER
        ========================================== */

        .document-footer {
            margin-top: 20px;
            padding-top: 6px;
            border-top: 1px solid #aaa;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 9px;
            color: #777;
        }

        /* ==========================================
           PRINT SETTINGS
        ========================================== */

        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @media print {

            html,
            body {
                background: #fff;
                margin: 0;
                padding: 0;
                width: auto;
                height: auto;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            .paper {
                width: auto;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .section-title {
                background: #f0f0f0 !important;
            }

        }
    </style>

</head>

<body>

    @php

        $formatDate = fn($date) => $date
            ? \Carbon\Carbon::parse($date)->format('d/m/Y')
            : '-';

        $formatDateTime = fn($date) => $date
            ? \Carbon\Carbon::parse($date)->format('d/m/Y H:i')
            : '-';

        $projectTypeLabel = $jobOrder->project_type_label
            ?? $jobOrder->project_type
            ?? '-';

        $statusLabels = [
            'active' => 'Active',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ];

        $statusLabel = $statusLabels[$jobOrder->status]
            ?? ucfirst($jobOrder->status);

        $companyName = $websiteSetting?->website_name
            ?: 'Ardelia Karoseri';

        $companyLogo = $websiteSetting?->website_logo;

    @endphp

    {{-- ==========================================
    PRINT TOOLBAR
    ========================================== --}}

    <div class="print-toolbar no-print">

        <div class="toolbar-title">
            Print Preview - Job Order
        </div>

        <div class="toolbar-actions">

            @can('job-orders.detail')

                <a href="{{ route('job-orders.show', $jobOrder) }}" class="btn btn-secondary">
                    Kembali
                </a>

            @elsecan('job-orders.view')

                <a href="{{ route('job-orders.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            @endcan

            <button type="button" class="btn btn-primary" onclick="window.print()">
                Print / Save PDF
            </button>

        </div>

    </div>

    {{-- ==========================================
    A4 DOCUMENT
    ========================================== --}}

    <main class="paper">

        {{-- ==========================================
        COMPANY HEADER
        ========================================== --}}

        <header class="company-header">

            @if ($companyLogo)

                <img src="{{ \Illuminate\Support\Facades\Storage::url($companyLogo) }}" alt="Logo Perusahaan"
                    class="company-logo">

            @endif

            <div class="company-info">

                <h2 class="company-name">
                    {{ $companyName }}
                </h2>

                @if ($websiteSetting?->company_address)

                    <div class="company-address">{{ $websiteSetting->company_address }}</div>

                @endif

                @if ($websiteSetting?->company_phone)

                    <div class="company-address">
                        Telp: {{ $websiteSetting->company_phone }}
                    </div>

                @endif

            </div>

        </header>

        {{-- ==========================================
        DOCUMENT TITLE
        ========================================== --}}

        <div class="document-title">

            <h1>JOB ORDER</h1>

            <div class="document-number">
                {{ $jobOrder->job_order_number }}
            </div>

            <div class="status
                {{ $jobOrder->status === 'cancelled' ? 'status-cancelled' : '' }}
                {{ $jobOrder->status === 'completed' ? 'status-completed' : '' }}">

                {{ $statusLabel }}

            </div>

        </div>

        {{-- ==========================================
        INFORMASI JOB ORDER
        ========================================== --}}

        <section class="section">

            <h3 class="section-title">
                Informasi Job Order
            </h3>

            <table class="info-table">

                <tr>
                    <td class="label">Tanggal JO</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $formatDate($jobOrder->job_order_date) }}
                    </td>

                    <td class="label">Jenis Project</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $projectTypeLabel }}
                    </td>
                </tr>

                <tr>
                    <td class="label">Nomor Order</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->order_number ?? '-' }}
                    </td>

                    <td class="label">Sales</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->sales_name ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <td class="label">Customer</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->customer?->customer_name ?? '-' }}
                    </td>

                    <td class="label">Telp. Customer</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->customer?->phone ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <td class="label">Nama Konsumen</td>
                    <td class="separator">:</td>
                    <td class="value">{{ $jobOrder->consumer_name ?: '-' }}</td>

                    <td class="label">Status Pajak</td>
                    <td class="separator">:</td>
                    <td class="value">{{ $jobOrder->ppn_status_label }}</td>
                </tr>

                <tr>
                    <td class="label">Alamat Customer</td>
                    <td class="separator">:</td>
                    <td class="value" colspan="4">
                        {{ $jobOrder->customer?->address ?? '-' }}
                    </td>
                </tr>

            </table>

        </section>

        {{-- ==========================================
        INFORMASI KENDARAAN
        ========================================== --}}

        <section class="section">

            <h3 class="section-title">
                Informasi Kendaraan
            </h3>

            <table class="info-table">

                <tr>
                    <td class="label">Merk Kendaraan</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->vehicle_brand ?? '-' }}
                    </td>

                    <td class="label">Tipe Kendaraan</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->vehicle_type ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <td class="label">Tahun</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->vehicle_year ?? '-' }}
                    </td>

                    <td class="label">Nomor Polisi</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->plate_number ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <td class="label">Nomor Rangka</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->chassis_number ?? '-' }}
                    </td>

                    <td class="label">Nomor Mesin</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->engine_number ?? '-' }}
                    </td>
                </tr>

            </table>

        </section>

        {{-- ==========================================
        INFORMASI PROJECT
        ========================================== --}}

        <section class="section">

            <h3 class="section-title">
                Informasi Project
            </h3>

            <table class="info-table">

                <tr>
                    <td class="label">Nama Project</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->project?->project_name ?? '-' }}
                    </td>

                    <td class="label">PIC</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->pic?->pic_name ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <td class="label">Unit Masuk</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $formatDate($jobOrder->unit_arrival_date) }}
                    </td>

                    <td class="label">Request Date</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $formatDate($jobOrder->request_date) }}
                    </td>
                </tr>

                <tr>
                    <td class="label">Target Selesai</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $formatDate($jobOrder->target_completion_date) }}
                    </td>

                    <td class="label">Telp. PIC</td>
                    <td class="separator">:</td>
                    <td class="value">
                        {{ $jobOrder->pic?->phone ?? '-' }}
                    </td>
                </tr>

            </table>

            {{-- Harga Project --}}

            @if ($canViewPrice)

                <div class="price-box">

                    <div class="price-label">
                        Harga Project
                    </div>

                    <div class="price-value">

                        @if (!is_null($jobOrder->project_price))

                                        Rp {{ number_format(
                                $jobOrder->project_price,
                                0,
                                ',',
                                '.'
                            ) }}

                        @else

                            -

                        @endif

                    </div>

                </div>

            @endif

        </section>

        {{-- ==========================================
        SPESIFIKASI PENGERJAAN
        ========================================== --}}
        <section class="section">
            <h3 class="section-title">Deskripsi Pekerjaan</h3>
            <div class="specification">{{ $jobOrder->job_description ?: '-' }}</div>
        </section>
        <section class="section">

            <h3 class="section-title">
                Spesifikasi Pengerjaan
            </h3>

            <div class="specification">{{ $jobOrder->specification ?: '-' }}</div>

        </section>

        {{-- ==========================================
        INFORMASI COMPLETED
        ========================================== --}}

        @if ($jobOrder->status === 'completed')

            <div class="status-information">

                <div class="status-information-title">
                    Informasi Penyelesaian
                </div>

                <table class="info-table">

                    <tr>
                        <td class="label">Tanggal Selesai</td>
                        <td class="separator">:</td>
                        <td class="value">
                            {{ $formatDate($jobOrder->completion_date) }}
                        </td>

                        <td class="label">Completed By</td>
                        <td class="separator">:</td>
                        <td class="value">
                            {{ $jobOrder->completedBy?->name ?? '-' }}
                        </td>
                    </tr>

                </table>

                <div style="margin-top: 5px;">
                    Catatan Penyelesaian:
                </div>

                <div class="status-notes">{{ $jobOrder->completion_notes ?: '-' }}</div>

            </div>

        @endif

        {{-- ==========================================
        INFORMASI CANCELLED
        ========================================== --}}

        @if ($jobOrder->status === 'cancelled')

            <div class="status-information cancelled">

                <div class="status-information-title" style="color: #b91c1c;">
                    Job Order Dibatalkan
                </div>

                <table class="info-table">

                    <tr>
                        <td class="label">Cancelled At</td>
                        <td class="separator">:</td>
                        <td class="value">
                            {{ $formatDateTime($jobOrder->cancelled_at) }}
                        </td>

                        <td class="label">Cancelled By</td>
                        <td class="separator">:</td>
                        <td class="value">
                            {{ $jobOrder->cancelledBy?->name ?? '-' }}
                        </td>
                    </tr>

                </table>

                <div style="margin-top: 5px;">
                    Alasan Pembatalan:
                </div>

                <div class="status-notes">{{ $jobOrder->cancellation_reason ?: '-' }}</div>

            </div>

        @endif

        {{-- ==========================================
        SIGNATURE
        ========================================== --}}

        @if ($jobOrder->status !== 'cancelled')

            <section class="signature-section">

                <table class="signature-table">

                    <tr>

                        <td>

                            <div class="signature-title">
                                Dibuat Oleh
                            </div>

                            <div class="signature-space"></div>

                            <div class="signature-name">
                                {{ $jobOrder->creator?->name ?? '........................' }}
                            </div>

                        </td>

                        <td>

                            <div class="signature-title">
                                PIC
                            </div>

                            <div class="signature-space"></div>

                            <div class="signature-name">
                                {{ $jobOrder->pic?->pic_name ?? '........................' }}
                            </div>

                        </td>

                        <td>

                            <div class="signature-title">
                                Disetujui Oleh
                            </div>

                            <div class="signature-space"></div>

                            <div class="signature-name">
                                &nbsp;
                            </div>

                        </td>

                    </tr>

                </table>

            </section>

        @endif

        {{-- ==========================================
        DOCUMENT FOOTER
        ========================================== --}}

        <footer class="document-footer">

            <div>
                {{ $companyName }} |
                {{ $jobOrder->job_order_number }}
            </div>

            <div>
                Dicetak oleh:
                {{ auth()->user()?->name ?? '-' }}
                |
                {{ now()->format('d/m/Y H:i') }}
            </div>

        </footer>

    </main>

</body>

</html>