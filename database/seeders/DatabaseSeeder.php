<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Donasi;
use App\Models\Iuran;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\Pengeluaran;
use App\Models\Tagihan;
use App\Models\User;
use App\Models\Warga;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pengaturan = Pengaturan::firstOrCreate([], [
            'nominal_iuran' => 20000,
            'tanggal_jatuh_tempo' => 10,
            'nama_rt' => 'RT 05 / RW 02 Kelurahan Sukamaju',
        ]);

        $bendahara = User::create([
            'name' => 'Siti Aminah (Bendahara)',
            'no_hp' => '081234567890',
            'email' => 'bendahara@kasrt.local',
            'password' => Hash::make('password'),
            'role' => 'bendahara',
            'aktif' => true,
            'wajib_ganti_password' => false,
        ]);

        $ketua = User::create([
            'name' => 'Bambang Sutrisno (Ketua RT)',
            'no_hp' => '081234567891',
            'email' => 'ketua@kasrt.local',
            'password' => Hash::make('password'),
            'role' => 'ketua',
            'aktif' => true,
            'wajib_ganti_password' => false,
        ]);

        $userWarga1 = User::create([
            'name' => 'Ahmad Dahlan',
            'no_hp' => '081234567892',
            'email' => 'ahmad@warga.local',
            'password' => Hash::make('password'),
            'role' => 'warga',
            'aktif' => true,
            'wajib_ganti_password' => false,
        ]);

        $warga1 = Warga::create([
            'user_id' => $userWarga1->id,
            'nama_kk' => 'Ahmad Dahlan',
            'no_hp' => '081234567892',
            'alamat' => 'Jl. Mawar No. 1 Blok A',
            'jumlah_anggota' => 4,
            'aktif' => true,
        ]);

        $userWarga2 = User::create([
            'name' => 'Budi Santoso',
            'no_hp' => '081234567893',
            'email' => 'budi@warga.local',
            'password' => Hash::make('password'),
            'role' => 'warga',
            'aktif' => true,
            'wajib_ganti_password' => false,
        ]);

        $warga2 = Warga::create([
            'user_id' => $userWarga2->id,
            'nama_kk' => 'Budi Santoso',
            'no_hp' => '081234567893',
            'alamat' => 'Jl. Mawar No. 3 Blok A',
            'jumlah_anggota' => 3,
            'aktif' => true,
        ]);

        $warga3 = Warga::create([
            'user_id' => null,
            'nama_kk' => 'Cahyo Wibowo',
            'no_hp' => '081234567894',
            'alamat' => 'Jl. Melati No. 5 Blok B',
            'jumlah_anggota' => 2,
            'aktif' => true,
        ]);

        $warga4 = Warga::create([
            'user_id' => null,
            'nama_kk' => 'Dedi Kurniawan',
            'no_hp' => '081234567895',
            'alamat' => 'Jl. Melati No. 7 Blok B',
            'jumlah_anggota' => 5,
            'aktif' => true,
        ]);

        $periodeIni = Carbon::now()->format('Y-m');
        $jatuhTempoIni = Carbon::now()->startOfMonth()->addDays(9)->toDateString();

        $tagihan1 = Tagihan::create([
            'warga_id' => $warga1->id,
            'periode' => $periodeIni,
            'jumlah' => 20000,
            'terbayar' => 20000,
            'status' => 'lunas',
            'jatuh_tempo' => $jatuhTempoIni,
            'keterangan' => 'Tagihan Iuran Periode '.$periodeIni,
        ]);

        $bayar1 = Pembayaran::create([
            'tagihan_id' => $tagihan1->id,
            'jumlah' => 20000,
            'metode' => 'transfer',
            'bukti' => null,
            'status' => 'dikonfirmasi',
            'diajukan_oleh' => $userWarga1->id,
            'dikonfirmasi_oleh' => $bendahara->id,
            'tanggal' => Carbon::now()->subDays(2),
        ]);

        Iuran::create([
            'pembayaran_id' => $bayar1->id,
            'jumlah' => 20000,
            'tanggal' => Carbon::now()->subDays(2)->toDateString(),
            'keterangan' => 'Iuran Periode '.$periodeIni.' - Ahmad Dahlan (Transfer dikonfirmasi)',
            'status' => 'disetujui',
            'dibuat_oleh' => $bendahara->id,
            'disetujui_oleh' => $bendahara->id,
        ]);

        $tagihan2 = Tagihan::create([
            'warga_id' => $warga2->id,
            'periode' => $periodeIni,
            'jumlah' => 20000,
            'terbayar' => 10000,
            'status' => 'dibayar_sebagian',
            'jatuh_tempo' => $jatuhTempoIni,
            'keterangan' => 'Tagihan Iuran Periode '.$periodeIni,
        ]);

        $bayar2 = Pembayaran::create([
            'tagihan_id' => $tagihan2->id,
            'jumlah' => 10000,
            'metode' => 'tunai',
            'bukti' => null,
            'status' => 'dikonfirmasi',
            'diajukan_oleh' => null,
            'dikonfirmasi_oleh' => $bendahara->id,
            'tanggal' => Carbon::now()->subDays(1),
        ]);

        Iuran::create([
            'pembayaran_id' => $bayar2->id,
            'jumlah' => 10000,
            'tanggal' => Carbon::now()->subDays(1)->toDateString(),
            'keterangan' => 'Iuran Periode '.$periodeIni.' - Budi Santoso (Cicilan Tunai)',
            'status' => 'disetujui',
            'dibuat_oleh' => $bendahara->id,
            'disetujui_oleh' => $bendahara->id,
        ]);

        $tagihan3 = Tagihan::create([
            'warga_id' => $warga3->id,
            'periode' => $periodeIni,
            'jumlah' => 20000,
            'terbayar' => 0,
            'status' => 'belum_bayar',
            'jatuh_tempo' => $jatuhTempoIni,
            'keterangan' => 'Tagihan Iuran Periode '.$periodeIni,
        ]);

        $tagihan4 = Tagihan::create([
            'warga_id' => $warga4->id,
            'periode' => $periodeIni,
            'jumlah' => 20000,
            'terbayar' => 0,
            'status' => 'menunggak',
            'jatuh_tempo' => Carbon::now()->subDays(5)->toDateString(),
            'keterangan' => 'Tagihan Iuran Periode '.$periodeIni,
        ]);

        Donasi::create([
            'jumlah' => 300000,
            'tanggal' => Carbon::now()->subDays(3)->toDateString(),
            'keterangan' => 'Sumbangan sukarela warga untuk kebersihan lingkungan',
            'status' => 'disetujui',
            'dibuat_oleh' => $bendahara->id,
            'disetujui_oleh' => $bendahara->id,
        ]);

        Pengeluaran::create([
            'jumlah' => 50000,
            'tanggal' => Carbon::now()->subDays(2)->toDateString(),
            'keterangan' => 'Pembelian kantong sampah dan cairan pembersih pos ronda',
            'status' => 'disetujui',
            'dibuat_oleh' => $bendahara->id,
            'disetujui_oleh' => $ketua->id,
            'catatan_persetujuan' => 'Disetujui untuk operasional pos',
        ]);

        Pengeluaran::create([
            'jumlah' => 75000,
            'tanggal' => Carbon::now()->toDateString(),
            'keterangan' => 'Pembelian lampu penerangan jalan gang 2',
            'status' => 'menunggu',
            'dibuat_oleh' => $bendahara->id,
            'disetujui_oleh' => null,
        ]);

        ActivityLog::create([
            'user_id' => $bendahara->id,
            'aksi' => 'Inisialisasi Sistem',
            'objek' => 'Master Data RT',
            'keterangan' => 'Database awal kas RT berhasil diinisialisasi melalui seeder.',
            'waktu' => Carbon::now(),
        ]);
    }
}
