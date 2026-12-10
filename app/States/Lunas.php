<?php

namespace App\States;

use App\Models\Tagihan;
use DomainException;

class Lunas extends TagihanState
{
    public function getStatus(): string
    {
        return 'lunas';
    }

    public function getLabel(): string
    {
        return 'Lunas';
    }

    public function getBadgeClass(): string
    {
        return 'bg-emerald-100 text-emerald-800 border-emerald-200';
    }

    public function bayar(Tagihan $tagihan, int $jumlah): void
    {
        throw new DomainException('Tagihan sudah lunas dan tidak dapat menerima pembayaran tambahan.');
    }

    public function cekJatuhTempo(Tagihan $tagihan): void
    {
        // Lunas bills do not transition to overdue
    }
}
