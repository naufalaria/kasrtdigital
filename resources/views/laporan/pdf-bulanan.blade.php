<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kas Bulanan - {{ $dataLaporan['periode'] }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #0f172a;
            font-size: 11px;
            line-height: 1.4;
            margin: 0;
            padding: 10px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #047857;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #065f46;
            font-size: 16px;
            text-transform: uppercase;
        }
        .header h2 {
            margin: 3px 0;
            font-size: 13px;
            color: #334155;
        }
        .header p {
            margin: 0;
            font-size: 10px;
            color: #64748b;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .summary-box {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: center;
            width: 25%;
        }
        .summary-box .title {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
        }
        .summary-box .amount {
            font-size: 12px;
            font-weight: bold;
            margin-top: 3px;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #065f46;
            margin: 15px 0 6px 0;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 3px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .data-table th {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 5px;
            text-align: left;
            font-size: 10px;
        }
        .data-table td {
            border: 1px solid #cbd5e1;
            padding: 5px;
            font-size: 10px;
        }
        .text-right {
            text-align: right;
        }
        .signatures {
            margin-top: 25px;
            width: 100%;
        }
        .signatures td {
            width: 50%;
            text-align: center;
        }
        .sig-space {
            height: 45px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $dataLaporan['pengaturan']->nama_rt }}</h1>
        <h2>LAPORAN REKAPITULASI KAS & IURAN BULANAN</h2>
        <p>Periode: {{ $dataLaporan['periode'] }}</p>
    </div>

    <table class="summary-table">
        <tr>
            <td class="summary-box">
                <div class="title">Saldo Awal</div>
                <div class="amount">Rp {{ number_format($dataLaporan['saldo_awal'], 0, ',', '.') }}</div>
            </td>
            <td class="summary-box">
                <div class="title">Total Pemasukan</div>
                <div class="amount" style="color: #047857;">+Rp {{ number_format($dataLaporan['total_pemasukan'], 0, ',', '.') }}</div>
            </td>
            <td class="summary-box">
                <div class="title">Total Pengeluaran</div>
                <div class="amount" style="color: #be123c;">-Rp {{ number_format($dataLaporan['total_pengeluaran'], 0, ',', '.') }}</div>
            </td>
            <td class="summary-box" style="background-color: #ecfdf5; border-color: #a7f3d0;">
                <div class="title" style="color: #065f46;">Saldo Akhir Kas</div>
                <div class="amount" style="color: #065f46;">Rp {{ number_format($dataLaporan['saldo_akhir'], 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">1. Rincian Pemasukan Kas</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 15%;">Jenis</th>
                <th style="width: 55%;">Keterangan</th>
                <th style="width: 20%;" class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataLaporan['pemasukan'] as $item)
            <tr>
                <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                <td style="text-transform: uppercase;">{{ $item->jenis }}</td>
                <td>{{ $item->keterangan }}</td>
                <td class="text-right">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; color: #94a3b8;">Tidak ada pemasukan kas pada periode ini.</td>
            </tr>
            @endforelse
            <tr>
                <td colspan="3" style="font-weight: bold; text-align: right;">Total Pemasukan:</td>
                <td class="text-right" style="font-weight: bold;">Rp {{ number_format($dataLaporan['total_pemasukan'], 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">2. Rincian Pengeluaran Kas (Disetujui Ketua RT)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 50%;">Keterangan</th>
                <th style="width: 20%;">Penyetuju</th>
                <th style="width: 20%;" class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataLaporan['pengeluaran'] as $item)
            <tr>
                <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                <td>{{ $item->keterangan }}</td>
                <td>{{ $item->penyetuju->name ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; color: #94a3b8;">Tidak ada pengeluaran kas pada periode ini.</td>
            </tr>
            @endforelse
            <tr>
                <td colspan="3" style="font-weight: bold; text-align: right;">Total Pengeluaran:</td>
                <td class="text-right" style="font-weight: bold;">Rp {{ number_format($dataLaporan['total_pengeluaran'], 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">3. Daftar Warga Menunggak Iuran Periode Ini</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 45%;">Nama Kepala Keluarga</th>
                <th style="width: 25%;">No. WhatsApp</th>
                <th style="width: 15%;">Status</th>
                <th style="width: 15%;" class="text-right">Sisa Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataLaporan['penunggak'] as $penunggak)
            <tr>
                <td>{{ $penunggak->warga->nama_kk }}</td>
                <td>{{ $penunggak->warga->no_hp }}</td>
                <td>{{ $penunggak->status_label }}</td>
                <td class="text-right">Rp {{ number_format($penunggak->sisa, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; color: #94a3b8;">Nihil (Seluruh warga telah melunasi iuran periode ini).</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table class="signatures">
        <tr>
            <td>
                <div>Mengetahui,</div>
                <div style="font-weight: bold; margin-top: 3px;">Ketua {{ $dataLaporan['pengaturan']->nama_rt }}</div>
                <div class="sig-space"></div>
                <div style="text-decoration: underline; font-weight: bold;">Ketua RT</div>
            </td>
            <td>
                <div>Dibuat oleh,</div>
                <div style="font-weight: bold; margin-top: 3px;">Bendahara {{ $dataLaporan['pengaturan']->nama_rt }}</div>
                <div class="sig-space"></div>
                <div style="text-decoration: underline; font-weight: bold;">Bendahara RT</div>
            </td>
        </tr>
    </table>
</body>
</html>
