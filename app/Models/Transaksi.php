<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    /** ENKAPSULASI: hanya atribut yang diizinkan ini dapat diisi lewat mass assignment Eloquent. */
    protected $fillable = [
        'pembayaran_id',
        'jenis',
        'jumlah',
        'tanggal',
        'keterangan',
        'bukti',
        'status',
        'dibuat_oleh',
        'disetujui_oleh',
        'catatan_persetujuan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'tanggal' => 'date',
        ];
    }

    abstract public function pengaruhKeSaldo(): int;

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(Pembayaran::class);
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function isMenunggu(): bool
    {
        return $this->status === 'menunggu';
    }

    public function isDisetujui(): bool
    {
        return $this->status === 'disetujui';
    }

    public function isDitolak(): bool
    {
        return $this->status === 'ditolak';
    }

    public function newFromBuilder($attributes = [], $connection = null)
    {
        $attributesArray = (array) $attributes;
        $jenis = $attributesArray['jenis'] ?? null;

        $targetClass = match ($jenis) {
            'iuran' => Iuran::class,
            'donasi' => Donasi::class,
            'pengeluaran' => Pengeluaran::class,
            default => static::class === self::class ? Iuran::class : static::class,
        };

        $model = (new $targetClass)->newInstance([], true);
        $model->setRawAttributes($attributesArray, true);
        $model->setConnection($connection ?: $this->getConnectionName());
        $model->fireModelEvent('retrieved', false);

        return $model;
    }

    public static function query(): Builder
    {
        if (static::class === self::class) {
            $instance = new class extends Transaksi
            {
                public function pengaruhKeSaldo(): int
                {
                    return match ($this->jenis) {
                        'iuran', 'donasi' => (int) $this->jumlah,
                        'pengeluaran' => -(int) $this->jumlah,
                        default => 0,
                    };
                }
            };

            return $instance->newQuery();
        }

        return (new static)->newQuery();
    }

    public static function __callStatic($method, $parameters)
    {
        return static::query()->$method(...$parameters);
    }
}
