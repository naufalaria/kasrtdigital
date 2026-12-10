<?php

namespace App\Services\Laporan;

use App\Models\Pengaturan;
use Illuminate\Support\Collection;

abstract class LaporanKas
{
    abstract public function getJudul(): string;

    abstract public function getPeriodeLabel(): string;

    abstract protected function ambilPemasukan(): Collection;

    abstract protected function ambilPengeluaran(): Collection;

    abstract protected function hitungRingkasan(Collection $pemasukan, Collection $pengeluaran): array;

    abstract protected function formatLaporan(Collection $pemasukan, Collection $pengeluaran, array $ringkasan): array;

    final public function generate(): array
    {
        $pemasukan = $this->ambilPemasukan();
        $pengeluaran = $this->ambilPengeluaran();
        $ringkasan = $this->hitungRingkasan($pemasukan, $pengeluaran);

        return $this->formatLaporan($pemasukan, $pengeluaran, $ringkasan);
    }

    protected function getPengaturan(): Pengaturan
    {
        return Pengaturan::ambil();
    }
}
