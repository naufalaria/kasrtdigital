<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Donasi extends Transaksi
{
    protected $attributes = [
        'jenis' => 'donasi',
        'status' => 'disetujui',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('jenis', function (Builder $builder) {
            $builder->where('jenis', 'donasi');
        });
    }

    public function pengaruhKeSaldo(): int
    {
        return (int) $this->jumlah;
    }
}
