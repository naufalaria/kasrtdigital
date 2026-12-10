<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kuitansi Pembayaran Iuran #{{ str_pad($pembayaran->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #047857;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #065f46;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0 0 0;
            font-size: 11px;
            color: #64748b;
        }
        .title-box {
            text-align: right;
            float: right;
        }
        .title-box h2 {
            margin: 0;
            color: #0f172a;
            font-size: 16px;
            letter-spacing: 1px;
        }
        .table-info {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }
        .table-info td {
            padding: 6px 4px;
            vertical-align: top;
        }
        .label {
            width: 28%;
            color: #475569;
            font-weight: normal;
        }
        .separator {
            width: 3%;
        }
        .value {
            width: 69%;
            font-weight: bold;
            color: #0f172a;
        }
        .amount-box {
            margin-top: 15px;
            padding: 10px 14px;
            background-color: #f1f5f9;
            border-left: 4px solid #047857;
            font-size: 14px;
            font-weight: bold;
            color: #047857;
        }
        .signature-table {
            width: 100%;
            margin-top: 35px;
        }
        .signature-box {
            text-align: center;
            width: 40%;
            float: right;
        }
        .signature-space {
            height: 50px;
        }
        .footer {
            margin-top: 25px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 6px;
            font-size: 9px;
            color: #94a3b8;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title-box">
            <h2>KUITANSI RESMI</h2>
            <p>No: KAS/{{ date('Ym', strtotime($pembayaran->tanggal)) }}/{{ str_pad($pembayaran->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>
        <h1>{{ $pengaturan->nama_rt }}</h1>
        <p>Sistem Kas & Iuran Warga Digital</p>
        <div style="clear: both;"></div>
    </div>

    <table class="table-info">
        <tr>
            <td class="label">Telah Diterima Dari</td>
            <td class="separator">:</td>
            <td class="value">{{ $pembayaran->tagihan->warga->nama_kk }} ({{ $pembayaran->tagihan->warga->alamat }})</td>
        </tr>
        <tr>
            <td class="label">Untuk Pembayaran</td>
            <td class="separator">:</td>
            <td class="value">Iuran RT Periode {{ $pembayaran->tagihan->periode }}</td>
        </tr>
        <tr>
            <td class="label">Metode Pembayaran</td>
            <td class="separator">:</td>
            <td class="value">{{ strtoupper($pembayaran->metode) }} (Dikonfirmasi Sistem)</td>
        </tr>
        <tr>
            <td class="label">Tanggal Pembayaran</td>
            <td class="separator">:</td>
            <td class="value">{{ $pembayaran->tanggal->translatedFormat('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td class="label">Status Tagihan</td>
            <td class="separator">:</td>
            <td class="value">{{ strtoupper($pembayaran->tagihan->status_label) }} (Sisa: Rp {{ number_format($pembayaran->tagihan->sisa, 0, ',', '.') }})</td>
        </tr>
    </table>

    <div class="amount-box">
        JUMLAH: Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }},-
    </div>

    <table class="signature-table">
        <tr>
            <td style="width: 60%;"></td>
            <td class="signature-box">
                <div>Dikonfirmasi oleh,</div>
                <div style="font-weight: bold; margin-top: 3px;">Bendahara {{ $pengaturan->nama_rt }}</div>
                <div class="signature-space"></div>
                <div style="font-weight: bold; text-decoration: underline;">{{ $pembayaran->dikonfirmasiOleh->name ?? 'Bendahara RT' }}</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Kuitansi ini dibuat dan diterbitkan secara digital oleh {{ $pengaturan->nama_rt }}. Dokumen ini merupakan bukti pembayaran yang sah.
    </div>
</body>
</html>
