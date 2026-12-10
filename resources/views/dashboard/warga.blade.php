@extends('layouts.app', ['title' => 'Dashboard Warga'])

@section('content')
@php
    $tagihanMenunggu = $tagihanAktif->filter(fn ($tagihan) => !$tagihan->isLunas());
    $tagihanTerbaru = $tagihanMenunggu->first();
@endphp

<div class="warga-dashboard">
    <section class="resident-overview" aria-labelledby="resident-title">
        <div class="resident-overview__details">
            <h1 id="resident-title">Selamat datang, {{ auth()->user()->name }}</h1>
            @if($warga)
                <div class="resident-overview__meta">
                    <span>Keluarga {{ $warga->nama_kk }}</span>
                    <span>{{ $warga->alamat }}</span>
                    <span>{{ $warga->jumlah_anggota }} anggota keluarga</span>
                </div>
            @else
                <p>Akun ini belum terhubung ke data warga. Silakan hubungi bendahara RT agar dibantu.</p>
            @endif
        </div>

        <div class="balance-panel">
            <div>
                <span class="balance-panel__label">Sisa iuran yang perlu dibayar</span>
                <p class="balance-panel__amount">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</p>
                <p class="balance-panel__note">
                    @if($tagihanMenunggu->isNotEmpty())
                        {{ $tagihanMenunggu->count() }} tagihan belum lunas
                    @else
                        Tidak ada iuran tertunggak
                    @endif
                </p>
            </div>
            @if($tagihanTerbaru)
                <a href="{{ route('pembayaran.upload.form', $tagihanTerbaru) }}" class="button-primary w-fit">Bayar sekarang</a>
            @endif
        </div>
    </section>

    @if($tagihanMenunggu->isNotEmpty() && $tagihanTerbaru)
        <aside class="payment-callout" aria-label="Tagihan yang belum lunas">
            <p class="payment-callout__copy">
                Ada {{ $tagihanMenunggu->count() }} tagihan yang belum lunas, sejumlah
                <strong>Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</strong>.
                Tagihan terbaru untuk periode <strong>{{ $tagihanTerbaru->periode }}</strong>, jatuh tempo
                <strong>{{ $tagihanTerbaru->jatuh_tempo->format('d/m/Y') }}</strong>.
            </p>
            <a href="{{ route('tagihan.saya') }}" class="button-secondary">Lihat semua</a>
        </aside>
    @endif

    <section class="dashboard__section" aria-labelledby="cash-title">
        <div class="section-heading">
            <div>
                <h2 id="cash-title">Uang kas RT bulan ini</h2>
                <p>Catatan pemasukan dan pengeluaran dapat dilihat semua warga.</p>
            </div>
            <a href="{{ route('laporan.bulanan') }}" class="section-link">Buka laporan lengkap</a>
        </div>

        <div class="summary-row">
            <div class="summary-item">
                <span class="summary-item__label">Saldo kas saat ini</span>
                <span class="summary-item__value">Rp {{ number_format($saldoKas, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-item__label">Uang masuk bulan ini</span>
                <span class="summary-item__value">+Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-item__label">Uang keluar bulan ini</span>
                <span class="summary-item__value">-Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</span>
            </div>
        </div>
    </section>

    <section class="dashboard__section" aria-labelledby="dues-title">
        <div class="section-heading">
            <div>
                <h2 id="dues-title">Tagihan iuran keluarga</h2>
                <p>Jumlah yang harus dibayar dan status setiap bulan.</p>
            </div>
            <a href="{{ route('tagihan.saya') }}" class="section-link">Lihat semua tagihan</a>
        </div>

        @if($tagihanAktif->isEmpty())
            <div class="empty-state data-surface">Belum ada data tagihan yang tercatat untuk akun Anda.</div>
        @else
            <div class="data-surface table-scroll">
                <table class="readable-table data-table">
                    <thead>
                        <tr>
                            <th scope="col">Bulan</th>
                            <th scope="col">Batas pembayaran</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Terbayar</th>
                            <th scope="col">Sisa</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tagihanAktif->take(5) as $tagihan)
                            <tr>
                                <td data-label="Bulan">
                                    {{ $tagihan->periode }}
                                </td>
                                <td data-label="Batas pembayaran">{{ $tagihan->jatuh_tempo->format('d/m/Y') }}</td>
                                <td data-label="Jumlah iuran">Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</td>
                                <td data-label="Sudah dibayar">Rp {{ number_format($tagihan->terbayar, 0, ',', '.') }}</td>
                                <td data-label="Sisa pembayaran" class="font-semibold text-slate-900">Rp {{ number_format($tagihan->sisa, 0, ',', '.') }}</td>
                                <td data-label="Status">
                                    @if($tagihan->status === 'lunas')
                                        <span class="status-pill status-pill--success">{{ $tagihan->status_label }}</span>
                                    @elseif($tagihan->status === 'menunggak')
                                        <span class="status-pill status-pill--danger">{{ $tagihan->status_label }}</span>
                                    @else
                                        <span class="status-pill status-pill--warning">{{ $tagihan->status_label }}</span>
                                    @endif
                                </td>
                                <td data-label="Tindakan" class="text-right">
                                    <div class="table-actions">
                                        <a href="{{ route('tagihan.show', $tagihan) }}" class="section-link">Detail</a>
                                        @if(!$tagihan->isLunas())
                                            <a href="{{ route('pembayaran.upload.form', $tagihan) }}" class="button-primary">Cara membayar</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="dashboard__section" aria-labelledby="history-title">
        <div class="section-heading">
            <div>
                <h2 id="history-title">Riwayat pembayaran</h2>
                <p>Periksa apakah pembayaran sudah diterima bendahara.</p>
            </div>
        </div>

        @if($riwayatPembayaran->isEmpty())
            <div class="empty-state data-surface">Belum ada riwayat pembayaran yang tercatat.</div>
        @else
            <div class="data-surface table-scroll">
                <table class="readable-table data-table">
                    <thead>
                        <tr>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Tagihan</th>
                            <th scope="col">Metode</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Status verifikasi</th>
                            <th scope="col" class="text-right">Kuitansi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayatPembayaran as $bayar)
                            <tr>
                                <td data-label="Tanggal pembayaran">{{ $bayar->tanggal->format('d/m/Y H:i') }}</td>
                                <td data-label="Tagihan">Periode {{ $bayar->tagihan->periode }}</td>
                                <td data-label="Metode pembayaran">{{ $bayar->metode }}</td>
                                <td data-label="Jumlah">Rp {{ number_format($bayar->jumlah, 0, ',', '.') }}</td>
                                <td data-label="Status pembayaran">
                                    @if($bayar->status === 'menunggu')
                                        <span class="status-pill status-pill--warning">Menunggu verifikasi</span>
                                    @elseif($bayar->status === 'dikonfirmasi')
                                        <span class="status-pill status-pill--success">Dikonfirmasi bendahara</span>
                                    @else
                                        <span class="status-pill status-pill--danger" title="{{ $bayar->catatan_penolakan }}">Ditolak</span>
                                    @endif
                                </td>
                                <td data-label="Kuitansi" class="text-right">
                                    @if($bayar->status === 'dikonfirmasi')
                                        <a href="{{ route('pembayaran.kuitansi', $bayar) }}" target="_blank" rel="noopener" class="section-link">Unduh PDF</a>
                                    @else
                                        <span aria-label="Kuitansi belum tersedia">Belum tersedia</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
