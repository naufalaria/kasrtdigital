<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

/** PEWARISAN: Iuran mewarisi atribut dan relasi umum dari model Transaksi. */
class Iuran extends Transaksi
{
    protected $attributes = [
        'jenis' => 'iuran',
        'status' => 'disetujui',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('jenis', function (Builder $builder) {
            $builder->where('jenis', 'iuran');
        });
    }

    public function pengaruhKeSaldo(): int
    {
        return (int) $this->jumlah;
    }
}
