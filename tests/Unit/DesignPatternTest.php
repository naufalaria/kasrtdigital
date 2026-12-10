<?php

namespace Tests\Unit;

use App\Models\Donasi;
use App\Models\Iuran;
use App\Models\Pengeluaran;
use App\Models\Tagihan;
use App\Services\Pembayaran\MetodeBayarFactory;
use App\Services\Pembayaran\TransferStrategy;
use App\Services\Pembayaran\TunaiStrategy;
use App\States\BelumBayar;
use App\States\DibayarSebagian;
use App\States\Lunas;
use App\States\Menunggak;
use DomainException;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class DesignPatternTest extends TestCase
{
    public function test_polymorphism_pengaruh_ke_saldo(): void
    {
        $iuran = new Iuran(['jumlah' => 25000]);
        $donasi = new Donasi(['jumlah' => 50000]);
        $pengeluaran = new Pengeluaran(['jumlah' => 30000]);

        $this->assertEquals(25000, $iuran->pengaruhKeSaldo());
        $this->assertEquals(50000, $donasi->pengaruhKeSaldo());
        $this->assertEquals(-30000, $pengeluaran->pengaruhKeSaldo());
    }

    public function test_strategy_factory_resolves_correct_strategies(): void
    {
        $tunai = MetodeBayarFactory::create('tunai');
        $transfer = MetodeBayarFactory::create('transfer');

        $this->assertInstanceOf(TunaiStrategy::class, $tunai);
        $this->assertInstanceOf(TransferStrategy::class, $transfer);
        $this->assertFalse($tunai->wajibBukti());
        $this->assertTrue($transfer->wajibBukti());
    }

    public function test_strategy_factory_throws_on_invalid_method(): void
    {
        $this->expectException(InvalidArgumentException::class);
        MetodeBayarFactory::create('crypto');
    }

    public function test_state_pattern_resolves_appropriate_state(): void
    {
        $belumBayar = new Tagihan(['status' => 'belum_bayar']);
        $dibayarSebagian = new Tagihan(['status' => 'dibayar_sebagian']);
        $lunas = new Tagihan(['status' => 'lunas']);
        $menunggak = new Tagihan(['status' => 'menunggak']);

        $this->assertInstanceOf(BelumBayar::class, $belumBayar->getState());
        $this->assertInstanceOf(DibayarSebagian::class, $dibayarSebagian->getState());
        $this->assertInstanceOf(Lunas::class, $lunas->getState());
        $this->assertInstanceOf(Menunggak::class, $menunggak->getState());
    }

    public function test_lunas_state_rejects_further_payments(): void
    {
        $tagihan = new Tagihan(['status' => 'lunas', 'jumlah' => 20000, 'terbayar' => 20000]);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Tagihan sudah lunas');

        $tagihan->bayar(5000);
    }
}
