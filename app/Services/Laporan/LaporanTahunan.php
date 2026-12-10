<?php

namespace App\Services\Laporan;

use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class LaporanTahunan extends LaporanKas
{
    protected Carbon $startDate;

    protected Carbon $endDate;

    public function __construct(public int $tahun)
    {
        $this->startDate = Carbon::create($this->tahun, 1, 1)->startOfYear();
        $this->endDate = (clone $this->startDate)->endOfYear();
    }

    public function getJudul(): string
    {
        return 'Laporan Kas Tahunan';
    }

    public function getPeriodeLabel(): string
    {
        return (string) $this->tahun;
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
        $sebelumTahunIni = Transaksi::where('status', 'disetujui')
            ->where('tanggal', '<', $this->startDate->toDateString())
            ->get();

        $saldoAwal = $sebelumTahunIni->sum(fn (Transaksi $t) => $t->pengaruhKeSaldo());
        $totalPemasukan = $pemasukan->sum('jumlah');
        $totalPengeluaran = $pengeluaran->sum('jumlah');
        $saldoAkhir = $saldoAwal + $totalPemasukan - $totalPengeluaran;

        $rekapBulanan = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthStart = Carbon::create($this->tahun, $m, 1)->startOfMonth();
            $monthEnd = (clone $monthStart)->endOfMonth();

            $pemasukanBulan = $pemasukan->filter(function (Transaksi $t) use ($monthStart, $monthEnd) {
                return $t->tanggal->between($monthStart, $monthEnd);
            })->sum('jumlah');

            $pengeluaranBulan = $pengeluaran->filter(function (Transaksi $t) use ($monthStart, $monthEnd) {
                return $t->tanggal->between($monthStart, $monthEnd);
            })->sum('jumlah');

            $rekapBulanan[] = [
                'bulan' => $monthStart->translatedFormat('F'),
                'pemasukan' => $pemasukanBulan,
                'pengeluaran' => $pengeluaranBulan,
                'selisih' => $pemasukanBulan - $pengeluaranBulan,
            ];
        }

        return [
            'saldo_awal' => $saldoAwal,
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'saldo_akhir' => $saldoAkhir,
            'rekap_bulanan' => $rekapBulanan,
        ];
    }

    protected function formatLaporan(Collection $pemasukan, Collection $pengeluaran, array $ringkasan): array
    {
        return [
            'judul' => $this->getJudul(),
            'periode' => $this->getPeriodeLabel(),
            'tahun' => $this->tahun,
            'pengaturan' => $this->getPengaturan(),
            'saldo_awal' => $ringkasan['saldo_awal'],
            'total_pemasukan' => $ringkasan['total_pemasukan'],
            'total_pengeluaran' => $ringkasan['total_pengeluaran'],
            'saldo_akhir' => $ringkasan['saldo_akhir'],
            'rekap_bulanan' => $ringkasan['rekap_bulanan'],
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
        ];
    }
}
