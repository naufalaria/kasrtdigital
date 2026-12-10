<?php

namespace App\States;

use App\Models\Tagihan;
use Carbon\Carbon;
use DomainException;

abstract class TagihanState
{
    abstract public function getStatus(): string;

    abstract public function getLabel(): string;

    abstract public function getBadgeClass(): string;

    public function bayar(Tagihan $tagihan, int $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new DomainException('Jumlah pembayaran harus lebih dari nol.');
        }

        $sisa = $tagihan->jumlah - $tagihan->terbayar;
        if ($jumlah > $sisa) {
            throw new DomainException('Jumlah pembayaran melebihi sisa tagihan.');
        }

        $tagihan->terbayar += $jumlah;

        if ($tagihan->terbayar >= $tagihan->jumlah) {
            $tagihan->status = 'lunas';
        } else {
            $tagihan->status = 'dibayar_sebagian';
        }

        $tagihan->save();
    }

    public function cekJatuhTempo(Tagihan $tagihan): void
    {
        if ($tagihan->status === 'lunas') {
            return;
        }

        $today = Carbon::today();
        if ($today->isAfter($tagihan->jatuh_tempo) && $tagihan->status !== 'menunggak') {
            $tagihan->status = 'menunggak';
            $tagihan->save();
        }
    }

    public static function create(string $status): self
    {
        return match ($status) {
            'belum_bayar' => new BelumBayar,
            'dibayar_sebagian' => new DibayarSebagian,
            'lunas' => new Lunas,
            'menunggak' => new Menunggak,
            default => new BelumBayar,
        };
    }
}
