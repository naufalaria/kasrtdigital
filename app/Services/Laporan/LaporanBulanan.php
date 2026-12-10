<?php

namespace App\Services\Laporan;

use App\Models\Tagihan;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class LaporanBulanan extends LaporanKas
{
    protected Carbon $startDate;

    protected Carbon $endDate;

    public function __construct(public int $bulan, public int $tahun)
    {
        $this->startDate = Carbon::create($this->tahun, $this->bulan, 1)->startOfMonth();
        $this->endDate = (clone $this->startDate)->endOfMonth();
    }

    public function getJudul(): string
    {
        return 'Laporan Kas Bulanan';
    }

    public function getPeriodeLabel(): string
    {
        return $this->startDate->translatedFormat('F Y');
    }

    protected function ambilPemasukan(): Collection
    {
        return Transaksi::whereIn('jenis', ['iuran', 'donasi'])
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$this->startDate->toDateString(), $this->endDate->toDateString()])
            ->with(['pembuat', 'pembayaran.tagihan.warga'])
            ->orderBy('tanggal')
            ->get();
    }

    protected function ambilPengeluaran(): Collection
    {
        return Transaksi::where('jenis', 'pengeluaran')
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$this->startDate->toDateString(), $this->endDate->toDateString()])
            ->with(['pembuat', 'penyetuju'])
            ->orderBy('tanggal')
            ->get();
    }

    protected function hitungRingkasan(Collection $pemasukan, Collection $pengeluaran): array
    {
        $sebelumBulanIni = Transaksi::where('status', 'disetujui')
            ->where('tanggal', '<', $this->startDate->toDateString())
            ->get();

        $saldoAwal = $sebelumBulanIni->sum(fn (Transaksi $t) => $t->pengaruhKeSaldo());
        $totalPemasukan = $pemasukan->sum('jumlah');
        $totalPengeluaran = $pengeluaran->sum('jumlah');
        $saldoAkhir = $saldoAwal + $totalPemasukan - $totalPengeluaran;

        $periodeString = $this->startDate->format('Y-m');
        $penunggak = Tagihan::where('periode', $periodeString)
            ->whereIn('status', ['belum_bayar', 'dibayar_sebagian', 'menunggak'])
            ->with('warga')
            ->get();

        return [
            'saldo_awal' => $saldoAwal,
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'saldo_akhir' => $saldoAkhir,
            'penunggak' => $penunggak,
        ];
    }

    protected function formatLaporan(Collection $pemasukan, Collection $pengeluaran, array $ringkasan): array
    {
        return [
            'judul' => $this->getJudul(),
            'periode' => $this->getPeriodeLabel(),
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
            'pengaturan' => $this->getPengaturan(),
            'saldo_awal' => $ringkasan['saldo_awal'],
            'total_pemasukan' => $ringkasan['total_pemasukan'],
            'total_pengeluaran' => $ringkasan['total_pengeluaran'],
            'saldo_akhir' => $ringkasan['saldo_akhir'],
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'penunggak' => $ringkasan['penunggak'],
        ];
    }
}
