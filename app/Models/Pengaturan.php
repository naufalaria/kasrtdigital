<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'nominal_iuran',
        'tanggal_jatuh_tempo',
        'nama_rt',
    ];

    protected function casts(): array
    {
        return [
            'nominal_iuran' => 'integer',
            'tanggal_jatuh_tempo' => 'integer',
        ];
    }

    public static function ambil(): self
    {
        return static::firstOrCreate([], [
            'nominal_iuran' => 20000,
            'tanggal_jatuh_tempo' => 10,
            'nama_rt' => 'RT 05 / RW 02',
        ]);
    }
}
