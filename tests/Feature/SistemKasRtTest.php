<?php

namespace Tests\Feature;

use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\Pengeluaran;
use App\Models\Tagihan;
use App\Models\User;
use App\Models\Warga;
use App\Services\KasService;
use App\Services\Laporan\LaporanBulanan;
use Carbon\Carbon;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SistemKasRtTest extends TestCase
{
    use RefreshDatabase;

    protected User $bendahara;

    protected User $ketua;

    protected User $wargaUser1;

    protected Warga $warga1;

    protected User $wargaUser2;

    protected Warga $warga2;

    protected KasService $kasService;

    protected function setUp(): void
    {
        parent::setUp();

        Pengaturan::create([
            'nominal_iuran' => 20000,
            'tanggal_jatuh_tempo' => 10,
            'nama_rt' => 'RT 05 / RW 02',
        ]);

        $this->bendahara = User::create([
            'name' => 'Siti Aminah',
            'no_hp' => '081234567890',
            'password' => bcrypt('password'),
            'role' => 'bendahara',
            'aktif' => true,
        ]);

        $this->ketua = User::create([
            'name' => 'Bambang Sutrisno',
            'no_hp' => '081234567891',
            'password' => bcrypt('password'),
            'role' => 'ketua',
            'aktif' => true,
        ]);

        $this->wargaUser1 = User::create([
            'name' => 'Ahmad Dahlan',
            'no_hp' => '081234567892',
            'password' => bcrypt('password'),
            'role' => 'warga',
            'aktif' => true,
        ]);

        $this->warga1 = Warga::create([
            'user_id' => $this->wargaUser1->id,
            'nama_kk' => 'Ahmad Dahlan',
            'no_hp' => '081234567892',
            'alamat' => 'Jl. Mawar No. 1',
            'jumlah_anggota' => 4,
            'aktif' => true,
        ]);

        $this->wargaUser2 = User::create([
            'name' => 'Budi Santoso',
            'no_hp' => '081234567893',
            'password' => bcrypt('password'),
            'role' => 'warga',
            'aktif' => true,
        ]);

        $this->warga2 = Warga::create([
            'user_id' => $this->wargaUser2->id,
            'nama_kk' => 'Budi Santoso',
            'no_hp' => '081234567893',
            'alamat' => 'Jl. Melati No. 2',
            'jumlah_anggota' => 3,
            'aktif' => true,
        ]);

        $this->kasService = app(KasService::class);
    }

    public function test_bendahara_mengonfirmasi_bukti_transfer_penuh_tagihan_lunas_dan_saldo_bertambah(): void
    {
        $tagihan = Tagihan::create([
            'warga_id' => $this->warga1->id,
            'periode' => '2026-11',
            'jumlah' => 20000,
            'terbayar' => 0,
            'status' => 'belum_bayar',
            'jatuh_tempo' => '2026-11-10',
        ]);

        $saldoAwal = $this->kasService->hitungSaldo();
        $this->assertEquals(0, $saldoAwal);

        $pembayaran = Pembayaran::create([
            'tagihan_id' => $tagihan->id,
            'jumlah' => 20000,
            'metode' => 'transfer',
            'bukti' => 'bukti-transfer/struk.jpg',
            'status' => 'menunggu',
            'diajukan_oleh' => $this->wargaUser1->id,
            'tanggal' => Carbon::now(),
        ]);

        $response = $this->actingAs($this->bendahara)
            ->post("/pembayaran/{$pembayaran->id}/konfirmasi");

        $response->assertRedirect();
        $tagihan->refresh();
        $pembayaran->refresh();

        $this->assertEquals('lunas', $tagihan->status);
        $this->assertEquals(20000, $tagihan->terbayar);
        $this->assertEquals('dikonfirmasi', $pembayaran->status);
        $this->assertEquals(20000, $this->kasService->hitungSaldo());
    }

    public function test_bendahara_mengonfirmasi_bukti_transfer_sebagian_tagihan_dibayar_sebagian(): void
    {
        $tagihan = Tagihan::create([
            'warga_id' => $this->warga1->id,
            'periode' => '2026-11',
            'jumlah' => 20000,
            'terbayar' => 0,
            'status' => 'belum_bayar',
            'jatuh_tempo' => '2026-11-10',
        ]);

        $pembayaran = Pembayaran::create([
            'tagihan_id' => $tagihan->id,
            'jumlah' => 10000,
            'metode' => 'transfer',
            'bukti' => 'bukti-transfer/struk.jpg',
            'status' => 'menunggu',
            'diajukan_oleh' => $this->wargaUser1->id,
            'tanggal' => Carbon::now(),
        ]);

        $this->actingAs($this->bendahara)
            ->post("/pembayaran/{$pembayaran->id}/konfirmasi");

        $tagihan->refresh();
        $this->assertEquals('dibayar_sebagian', $tagihan->status);
        $this->assertEquals(10000, $tagihan->terbayar);
        $this->assertEquals(10000, $tagihan->sisa);
    }

    public function test_pembayaran_pada_tagihan_lunas_ditolak(): void
    {
        $tagihan = Tagihan::create([
            'warga_id' => $this->warga1->id,
            'periode' => '2026-11',
            'jumlah' => 20000,
            'terbayar' => 20000,
            'status' => 'lunas',
            'jatuh_tempo' => '2026-11-10',
        ]);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Tagihan sudah lunas');

        $this->kasService->catatPembayaranLangsung(
            $this->bendahara,
            $tagihan,
            5000,
            'tunai'
        );
    }

    public function test_pengeluaran_melebihi_saldo_ditolak(): void
    {
        $pengeluaran = Pengeluaran::create([
            'jumlah' => 50000,
            'tanggal' => Carbon::today()->toDateString(),
            'keterangan' => 'Beli cat pos ronda',
            'status' => 'menunggu',
            'dibuat_oleh' => $this->bendahara->id,
        ]);

        $this->assertEquals(0, $this->kasService->hitungSaldo());

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Saldo kas tidak cukup.');

        $this->kasService->setujuiPengeluaran($this->ketua, $pengeluaran);
    }

    public function test_bendahara_mencoba_menyetujui_pengeluaran_ditolak_policy(): void
    {
        $pengeluaran = Pengeluaran::create([
            'jumlah' => 20000,
            'tanggal' => Carbon::today()->toDateString(),
            'keterangan' => 'Beli sapu',
            'status' => 'menunggu',
            'dibuat_oleh' => $this->bendahara->id,
        ]);

        $response = $this->actingAs($this->bendahara)
            ->post("/pengeluaran/{$pengeluaran->id}/setujui");

        $response->assertStatus(403);
    }

    public function test_pembuat_pengeluaran_mencoba_menyetujui_pengeluaran_sendiri_ditolak_policy(): void
    {
        $pengeluaranDibuatKetua = Pengeluaran::create([
            'jumlah' => 20000,
            'tanggal' => Carbon::today()->toDateString(),
            'keterangan' => 'Pengeluaran Ketua',
            'status' => 'menunggu',
            'dibuat_oleh' => $this->ketua->id,
        ]);

        $response = $this->actingAs($this->ketua)
            ->post("/pengeluaran/{$pengeluaranDibuatKetua->id}/setujui");

        $response->assertStatus(403);
    }

    public function test_tagihan_lewat_jatuh_tempo_berubah_menjadi_menunggak(): void
    {
        $tagihan = Tagihan::create([
            'warga_id' => $this->warga1->id,
            'periode' => '2026-10',
            'jumlah' => 20000,
            'terbayar' => 0,
            'status' => 'belum_bayar',
            'jatuh_tempo' => Carbon::yesterday()->toDateString(),
        ]);

        $this->artisan('app:cek-tagihan-menunggak')
            ->assertSuccessful();

        $tagihan->refresh();
        $this->assertEquals('menunggak', $tagihan->status);
    }

    public function test_warga_membuka_data_tagihan_warga_lain_ditolak_403(): void
    {
        $tagihanWarga2 = Tagihan::create([
            'warga_id' => $this->warga2->id,
            'periode' => '2026-11',
            'jumlah' => 20000,
            'terbayar' => 0,
            'status' => 'belum_bayar',
            'jatuh_tempo' => '2026-11-10',
        ]);

        $response = $this->actingAs($this->wargaUser1)
            ->get("/tagihan/{$tagihanWarga2->id}");

        $response->assertStatus(403);
    }

    public function test_laporan_bulanan_saldo_akhir_sama_dengan_pemasukan_kurang_pengeluaran(): void
    {
        $this->kasService->catatDonasi($this->bendahara, [
            'jumlah' => 100000,
            'tanggal' => '2026-11-05',
            'keterangan' => 'Donasi warga',
        ]);

        $tagihan = Tagihan::create([
            'warga_id' => $this->warga1->id,
            'periode' => '2026-11',
            'jumlah' => 20000,
            'terbayar' => 0,
            'status' => 'belum_bayar',
            'jatuh_tempo' => '2026-11-10',
        ]);

        $this->kasService->catatPembayaranLangsung(
            $this->bendahara,
            $tagihan,
            20000,
            'tunai'
        );

        $pengeluaran = $this->kasService->ajukanPengeluaran($this->bendahara, [
            'jumlah' => 30000,
            'tanggal' => '2026-11-06',
            'keterangan' => 'Beli perlengkapan',
        ]);

        $this->kasService->setujuiPengeluaran($this->ketua, $pengeluaran);

        $laporanService = new LaporanBulanan(11, 2026);
        $hasil = $laporanService->generate();

        $this->assertEquals(0, $hasil['saldo_awal']);
        $this->assertEquals(120000, $hasil['total_pemasukan']);
        $this->assertEquals(30000, $hasil['total_pengeluaran']);
        $this->assertEquals(90000, $hasil['saldo_akhir']);
        $this->assertEquals($hasil['saldo_awal'] + $hasil['total_pemasukan'] - $hasil['total_pengeluaran'], $hasil['saldo_akhir']);
    }

    public function test_bendahara_dapat_mengakses_halaman_catat_langsung(): void
    {
        $response = $this->actingAs($this->bendahara)
            ->get('/pembayaran/catat-langsung');

        $response->assertStatus(200);
        $response->assertSee('Catat Pembayaran Langsung');
    }

    public function test_bendahara_dapat_mencatat_pembayaran_langsung_secara_berhasil(): void
    {
        $tagihan = Tagihan::create([
            'warga_id' => $this->warga1->id,
            'periode' => '2026-11',
            'jumlah' => 20000,
            'terbayar' => 0,
            'status' => 'belum_bayar',
            'jatuh_tempo' => '2026-11-10',
        ]);

        $response = $this->actingAs($this->bendahara)
            ->post('/pembayaran/catat-langsung', [
                'tagihan_id' => $tagihan->id,
                'jumlah' => 20000,
                'metode' => 'tunai',
                'keterangan' => 'Bayar tunai di pos',
            ]);

        $response->assertRedirect("/tagihan/{$tagihan->id}");
        $response->assertSessionHas('success');

        $tagihan->refresh();
        $this->assertEquals('lunas', $tagihan->status);
        $this->assertEquals(20000, $tagihan->terbayar);
    }

    public function test_selain_bendahara_tidak_bisa_mengakses_halaman_catat_langsung(): void
    {
        $responseKetua = $this->actingAs($this->ketua)
            ->get('/pembayaran/catat-langsung');
        $responseKetua->assertStatus(403);

        $responseWarga = $this->actingAs($this->wargaUser1)
            ->get('/pembayaran/catat-langsung');
        $responseWarga->assertStatus(403);
    }
}
