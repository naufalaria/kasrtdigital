<div>
    <!-- Knowing is not enough; we must apply. Being willing is not enough; we must do. - Leonardo da Vinci -->
</div>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $dataLaporan['judul'] }} - {{ $tahun }}</title>
    <style>
        @page {
            margin: 28px 32px;
        }

        body {
            margin: 0;
            color: #1e293b;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.45;
        }

        .header {
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid #047857;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            color: #065f46;
            font-size: 17px;
        }

        .header p {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 10px;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
            border-spacing: 6px 0;
            table-layout: fixed;
        }

        .summary td {
            width: 25%;
            padding: 9px 7px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            vertical-align: top;
        }

        .summary-label {
            display: block;
            color: #64748b;
            font-size: 8px;
        }

        .summary-value {
            display: block;
            margin-top: 4px;
            color: #0f172a;
            font-size: 11px;
            font-weight: bold;
        }

        h2 {
            margin: 0 0 8px;
            color: #065f46;
            font-size: 12px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th,
        .report-table td {
            padding: 7px 8px;
            border: 1px solid #cbd5e1;
        }

        .report-table th {
            background: #f1f5f9;
            color: #334155;
            font-size: 9px;
            text-align: left;
        }

        .report-table td {
            font-size: 9px;
        }

        .report-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .right {
            text-align: right !important;
            white-space: nowrap;
        }

        .total-row td {
            background: #ecfdf5;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>{{ $dataLaporan['judul'] }}</h1>
        <p>{{ $dataLaporan['pengaturan']->nama_rt }} · Tahun {{ $tahun }}</p>
    </header>

    <table class="summary">
        <tr>
            <td>
                <span class="summary-label">Saldo awal tahun</span>
                <span class="summary-value">Rp {{ number_format($dataLaporan['saldo_awal'], 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="summary-label">Total pemasukan</span>
                <span class="summary-value">Rp {{ number_format($dataLaporan['total_pemasukan'], 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="summary-label">Total pengeluaran</span>
                <span class="summary-value">Rp {{ number_format($dataLaporan['total_pengeluaran'], 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="summary-label">Saldo akhir tahun</span>
                <span class="summary-value">Rp {{ number_format($dataLaporan['saldo_akhir'], 0, ',', '.') }}</span>
            </td>
        </tr>
    </table>

    <h2>Rekapitulasi arus kas per bulan</h2>
    <table class="report-table">
        <thead>
            <tr>
                <th>Bulan</th>
                <th class="right">Pemasukan</th>
                <th class="right">Pengeluaran</th>
                <th class="right">Selisih (net)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataLaporan['rekap_bulanan'] as $item)
                <tr>
                    <td>{{ $item['bulan'] }}</td>
                    <td class="right">Rp {{ number_format($item['pemasukan'], 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($item['pengeluaran'], 0, ',', '.') }}</td>
                    <td class="right">{{ $item['selisih'] < 0 ? '-' : '' }}Rp {{ number_format(abs($item['selisih']), 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td>Total setahun</td>
                <td class="right">Rp {{ number_format($dataLaporan['total_pemasukan'], 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($dataLaporan['total_pengeluaran'], 0, ',', '.') }}</td>
                <td class="right">{{ $dataLaporan['total_pemasukan'] < $dataLaporan['total_pengeluaran'] ? '-' : '' }}Rp {{ number_format(abs($dataLaporan['total_pemasukan'] - $dataLaporan['total_pengeluaran']), 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
