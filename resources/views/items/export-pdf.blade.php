<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Master Barang</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 7px;
        }

        th {
            background-color: #eee;
            text-align: center;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }
    </style>
</head>

<body>

    <h2>MASTER BARANG</h2>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="15%">SKU</th>
                <th>Nama Barang</th>
                <th>Kriteria</th>

                <th width="12%">Satuan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($items as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->criteria?->name ?? '-' }}</td>

                    <td class="center">{{ $item->unit?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Tidak ada data barang.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>