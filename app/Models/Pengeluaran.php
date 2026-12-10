<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Pengeluaran extends Transaksi
{
    protected $attributes = [
        'jenis' => 'pengeluaran',
        'status' => 'menunggu',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('jenis', function (Builder $builder) {
            $builder->where('jenis', 'pengeluaran');
        });
    }

    public function pengaruhKeSaldo(): int
    {
        return -(int) $this->jumlah;
    }
}
