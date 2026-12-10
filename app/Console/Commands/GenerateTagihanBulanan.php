<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\Pengaturan;
use App\Models\Tagihan;
use App\Models\Warga;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateTagihanBulanan extends Command
{
    protected $signature = 'app:generate-tagihan-bulanan {--periode= : Periode format YYYY-MM}';

    protected $description = 'Membuat tagihan iuran bulanan untuk semua warga aktif';

    public function handle(): int
    {
        $pengaturan = Pengaturan::ambil();
        $periode = $this->option('periode') ?: Carbon::now()->format('Y-m');

        [$tahun, $bulan] = explode('-', $periode);
        $jatuhTempoDay = min((int) $pengaturan->tanggal_jatuh_tempo, 28);
        $jatuhTempo = Carbon::create((int) $tahun, (int) $bulan, $jatuhTempoDay)->toDateString();

        $wargaAktif = Warga::aktif()->get();
        $totalDibuat = 0;

        foreach ($wargaAktif as $warga) {
            $tagihan = Tagihan::firstOrCreate(
                [
                    'warga_id' => $warga->id,
                    'periode' => $periode,
                ],
                [
                    'jumlah' => $pengaturan->nominal_iuran,
                    'terbayar' => 0,
                    'status' => 'belum_bayar',
                    'jatuh_tempo' => $jatuhTempo,
                    'keterangan' => 'Tagihan Iuran Periode '.$periode,
                ]
            );

            if ($tagihan->wasRecentlyCreated) {
                $totalDibuat++;
            }
        }

        ActivityLog::create([
            'user_id' => null,
            'aksi' => 'Generate Tagihan Bulanan',
            'objek' => 'Periode '.$periode,
            'keterangan' => "Berhasil membuat {$totalDibuat} tagihan untuk warga aktif.",
            'waktu' => Carbon::now(),
        ]);

        $this->info("Berhasil membuat {$totalDibuat} tagihan baru untuk periode {$periode}.");

        return self::SUCCESS;
    }
}
