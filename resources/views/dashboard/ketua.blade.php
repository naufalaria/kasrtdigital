@extends('layouts.app', ['title' => 'Dashboard Ketua RT'])

@section('content')
<div class="dashboard" data-screen="ketua">
    <header class="dashboard__heading">
        <div>
            <h1>Dashboard Ketua RT</h1>
            <p>Otorisasi pengeluaran kas, pantau transparansi keuangan, dan daftar penunggak iuran</p>
        </div>
        <a href="{{ route('laporan.bulanan') }}" class="button-primary">Lihat laporan bulanan</a>
    </header>

    <section class="stat-flow" aria-label="Ringkasan kas">
        <div class="balance-panel">
            <div>
                <span class="balance-panel__label">Total saldo kas RT</span>
                <p class="balance-panel__amount">Rp {{ number_format($saldoKas, 0, ',', '.') }}</p>
                <p class="balance-panel__note">Berdasarkan transaksi yang disetujui.</p>
            </div>
        </div>

        <div class="summary-row">
            <div class="summary-item">
                <span class="summary-item__label">Pemasukan bulan ini</span>
                <span class="summary-item__value">+Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</span>
                <span class="summary-item__note">Iuran dan donasi warga</span>
            </div>
            <div class="summary-item">
                <span class="summary-item__label">Pengeluaran bulan ini</span>
                <span class="summary-item__value">-Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</span>
                <span class="summary-item__note">Total pengeluaran terotorisasi</span>
            </div>
        </div>
    </section>

    <section class="dashboard__section" aria-labelledby="approval-title">
        <div class="section-heading">
            <div>
                <h2 id="approval-title">Pengajuan pengeluaran menunggu persetujuan Ketua RT</h2>
            </div>
            <div class="flex items-center gap-3">
                <span class="status-pill status-pill--warning">{{ $antreanPersetujuan->count() }} menunggu</span>
                <a href="{{ route('pengeluaran.index') }}" class="section-link">Daftar semua</a>
            </div>
        </div>

        @if($antreanPersetujuan->isEmpty())
            <div class="empty-state data-surface">Tidak ada pengajuan pengeluaran kas yang menunggu persetujuan saat ini.</div>
        @else
            <div class="data-surface table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Diajukan oleh</th>
                            <th scope="col">Keterangan</th>
                            <th scope="col">Nominal</th>
                            <th scope="col">Nota fisik</th>
                            <th scope="col" class="text-right">Keputusan ketua</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($antreanPersetujuan as $pengeluaran)
                            <tr>
                                <td>{{ $pengeluaran->tanggal->format('d/m/Y') }}</td>
                                <td class="table-primary">{{ $pengeluaran->pembuat->name }}</td>
                                <td>{{ $pengeluaran->keterangan }}</td>
                                <td class="table-primary">Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</td>
                                <td>
                                    @if($pengeluaran->bukti)
                                        <a href="{{ route('bukti.show', ['path' => $pengeluaran->bukti]) }}" target="_blank" rel="noopener" class="section-link">Lihat foto nota</a>
                                    @else
                                        <span>Tanpa nota</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <form action="{{ route('pengeluaran.setujui', $pengeluaran) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" onclick="return confirm('Apakah Anda menyetujui pengeluaran kas sebesar Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}?')" class="button-primary">Setujui</button>
                                        </form>
                                        <button type="button" aria-haspopup="dialog" aria-controls="modal-tolak-pengeluaran-{{ $pengeluaran->id }}" onclick="document.getElementById('modal-tolak-pengeluaran-{{ $pengeluaran->id }}').classList.remove('hidden')" class="button-danger">Tolak</button>
                                    </div>

                                    <div id="modal-tolak-pengeluaran-{{ $pengeluaran->id }}" class="modal-overlay hidden" role="dialog" aria-modal="true" aria-labelledby="modal-pengeluaran-title-{{ $pengeluaran->id }}">
                                        <div class="modal-panel">
                                            <h2 id="modal-pengeluaran-title-{{ $pengeluaran->id }}">Tolak pengajuan pengeluaran</h2>
                                            <p>Tuliskan catatan alasan penolakan untuk bendahara.</p>
                                            <form action="{{ route('pengeluaran.tolak', $pengeluaran) }}" method="POST">
                                                @csrf
                                                <label for="catatan-pengeluaran-{{ $pengeluaran->id }}" class="mb-1 block text-sm font-medium">Alasan penolakan</label>
                                                <input id="catatan-pengeluaran-{{ $pengeluaran->id }}" type="text" name="catatan" required placeholder="Contoh: Nota tidak jelas / pengeluaran ditunda">
                                                <div class="table-actions">
                                                    <button type="button" onclick="document.getElementById('modal-tolak-pengeluaran-{{ $pengeluaran->id }}').classList.add('hidden')" class="button-secondary">Batal</button>
                                                    <button type="submit" class="button-danger">Tolak pengeluaran</button>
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

    <section class="dashboard__section" aria-labelledby="overdue-title">
        <div class="section-heading">
            <div>
                <h2 id="overdue-title">Daftar warga menunggak iuran</h2>
                <p>Warga yang memiliki iuran belum lunas melewati tanggal jatuh tempo</p>
            </div>
            <span class="status-pill status-pill--warning">{{ $penunggak->count() }} tagihan menunggak</span>
        </div>

        @if($penunggak->isEmpty())
            <div class="empty-state data-surface">Luar biasa! Tidak ada warga yang menunggak iuran saat ini.</div>
        @else
            <div class="data-surface table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Warga (kepala keluarga)</th>
                            <th scope="col">No. HP</th>
                            <th scope="col">Periode</th>
                            <th scope="col">Jatuh tempo</th>
                            <th scope="col">Sisa tagihan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penunggak->take(8) as $item)
                            <tr>
                                <td class="table-primary">{{ $item->warga->nama_kk }}</td>
                                <td>{{ $item->warga->no_hp }}</td>
                                <td>{{ $item->periode }}</td>
                                <td><span class="status-pill status-pill--danger">{{ $item->jatuh_tempo->format('d/m/Y') }}</span></td>
                                <td class="table-primary">Rp {{ number_format($item->sisa, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
