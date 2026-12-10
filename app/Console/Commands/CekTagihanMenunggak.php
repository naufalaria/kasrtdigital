<?php

namespace App\Console\Commands;

use App\Models\Tagihan;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CekTagihanMenunggak extends Command
{
    protected $signature = 'app:cek-tagihan-menunggak';

    protected $description = 'Memeriksa tagihan yang melewati jatuh tempo dan mengubah status menjadi menunggak';

    public function handle(): int
    {
        $tagihanMenunggak = Tagihan::whereIn('status', ['belum_bayar', 'dibayar_sebagian'])
            ->where('jatuh_tempo', '<', Carbon::today())
            ->get();

        $jumlahDiupdate = 0;

        foreach ($tagihanMenunggak as $tagihan) {
            $tagihan->cekJatuhTempo();
            $jumlahDiupdate++;
        }

        $this->info("Pemeriksaan selesai. {$jumlahDiupdate} tagihan diperbarui menjadi menunggak.");

        return self::SUCCESS;
    }
}
