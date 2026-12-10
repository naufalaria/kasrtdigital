@extends('layouts.app', ['title' => 'Dashboard Bendahara'])

@section('content')
<div class="dashboard" data-screen="bendahara">
    <header class="dashboard__heading">
        <div>
            <h1>Dashboard bendahara</h1>
            <p>Kelola penerimaan kas, verifikasi bukti transfer, dan pengeluaran RT</p>
        </div>
        <div class="dashboard__actions">
            <a href="{{ route('pembayaran.catat-langsung') }}" class="button-primary">Catat pembayaran tunai</a>
            <a href="{{ route('pengeluaran.create') }}" class="button-secondary">Ajukan pengeluaran</a>
            <a href="{{ route('donasi.create') }}" class="button-secondary">Catat donasi</a>
        </div>
    </header>

    <section class="stat-flow" aria-label="Ringkasan kas">
        <div class="balance-panel">
            <div>
                <span class="balance-panel__label">Total saldo kas RT</span>
                <p class="balance-panel__amount">Rp {{ number_format($saldoKas, 0, ',', '.') }}</p>
                <p class="balance-panel__note">Transaksi yang telah disetujui.</p>
            </div>
        </div>

        <div class="summary-row">
            <div class="summary-item">
                <span class="summary-item__label">Pemasukan bulan ini</span>
                <span class="summary-item__value">+Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</span>
                <span class="summary-item__note">Iuran dan donasi terverifikasi</span>
            </div>
            <div class="summary-item">
                <span class="summary-item__label">Pengeluaran bulan ini</span>
                <span class="summary-item__value">-Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</span>
                <span class="summary-item__note">Disetujui Ketua RT</span>
            </div>
            <div class="summary-item">
                <span class="summary-item__label">Tagihan menunggak</span>
                <span class="summary-item__value">{{ $tagihanMenunggakCount }} tagihan</span>
                <a href="{{ route('tagihan.index', ['status' => 'menunggak']) }}" class="section-link">Lihat daftar penunggak</a>
            </div>
        </div>
    </section>

    <section class="dashboard__section" aria-labelledby="transfer-title">
        <div class="section-heading">
            <div>
                <h2 id="transfer-title">Antrean verifikasi bukti transfer warga</h2>
            </div>
            <div class="flex items-center gap-3">
                <span class="status-pill status-pill--warning">{{ $antreanTransfer->count() }} menunggu</span>
                <a href="{{ route('pembayaran.antrean') }}" class="section-link">Buka antrean</a>
            </div>
        </div>

        @if($antreanTransfer->isEmpty())
            <div class="empty-state data-surface">Tidak ada pembayaran transfer yang menunggu verifikasi saat ini.</div>
        @else
            <div class="data-surface table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Warga</th>
                            <th scope="col">Periode tagihan</th>
                            <th scope="col">Nominal</th>
                            <th scope="col">Bukti transfer</th>
                            <th scope="col" class="text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($antreanTransfer->take(5) as $bayar)
                            <tr>
                                <td>{{ $bayar->tanggal->format('d/m/Y H:i') }}</td>
                                <td class="table-primary">{{ $bayar->tagihan->warga->nama_kk }}</td>
                                <td>Periode {{ $bayar->tagihan->periode }}</td>
                                <td class="table-primary">Rp {{ number_format($bayar->jumlah, 0, ',', '.') }}</td>
                                <td>
                                    @if($bayar->bukti)
                                        <a href="{{ route('bukti.show', ['path' => $bayar->bukti]) }}" target="_blank" rel="noopener" class="section-link">Lihat foto bukti</a>
                                    @else
                                        <span>Tidak ada file</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <form action="{{ route('pembayaran.konfirmasi', $bayar) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" onclick="return confirm('Konfirmasi bukti transfer ini dan masukkan ke kas?')" class="button-primary">Konfirmasi</button>
                                        </form>
                                        <button type="button" aria-haspopup="dialog" aria-controls="modal-tolak-{{ $bayar->id }}" onclick="document.getElementById('modal-tolak-{{ $bayar->id }}').classList.remove('hidden')" class="button-danger">Tolak</button>
                                    </div>

                                    <div id="modal-tolak-{{ $bayar->id }}" class="modal-overlay hidden" role="dialog" aria-modal="true" aria-labelledby="modal-title-{{ $bayar->id }}">
                                        <div class="modal-panel">
                                            <h2 id="modal-title-{{ $bayar->id }}">Tolak pembayaran transfer</h2>
                                            <p>Tuliskan alasan penolakan agar warga dapat memperbaikinya.</p>
                                            <form action="{{ route('pembayaran.tolak', $bayar) }}" method="POST">
                                                @csrf
                                                <label for="catatan-penolakan-{{ $bayar->id }}" class="mb-1 block text-sm font-medium">Alasan penolakan</label>
                                                <input id="catatan-penolakan-{{ $bayar->id }}" type="text" name="catatan_penolakan" required placeholder="Contoh: Bukti buram / nominal tidak sesuai">
                                                <div class="table-actions">
                                                    <button type="button" onclick="document.getElementById('modal-tolak-{{ $bayar->id }}').classList.add('hidden')" class="button-secondary">Batal</button>
                                                    <button type="submit" class="button-danger">Simpan penolakan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="dashboard__section" aria-labelledby="transactions-title">
        <div class="section-heading">
            <div>
                <h2 id="transactions-title">Aktivitas transaksi kas terbaru</h2>
                <p>Daftar transaksi yang telah disetujui dan memengaruhi saldo kas</p>
            </div>
            <a href="{{ route('laporan.bulanan') }}" class="section-link">Buku kas lengkap</a>
        </div>

        @if($transaksiTerakhir->isEmpty())
            <div class="empty-state data-surface">Belum ada transaksi kas yang tercatat.</div>
        @else
            <div class="data-surface table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Keterangan</th>
                            <th scope="col" class="text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksiTerakhir as $transaksi)
                            <tr>
                                <td>{{ $transaksi->tanggal->format('d/m/Y') }}</td>
                                <td>
                                    @if($transaksi->jenis === 'iuran')
                                        <span class="status-pill status-pill--success">Iuran</span>
                                    @elseif($transaksi->jenis === 'donasi')
                                        <span class="status-pill status-pill--accent">Donasi</span>
                                    @else
                                        <span class="status-pill status-pill--danger">Pengeluaran</span>
                                    @endif
                                </td>
                                <td class="table-primary">{{ $transaksi->keterangan }}</td>
                                <td class="text-right font-semibold {{ $transaksi->pengaruhKeSaldo() > 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $transaksi->pengaruhKeSaldo() > 0 ? '+' : '-' }}Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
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
