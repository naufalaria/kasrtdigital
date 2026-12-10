<?php

namespace App\Models;

use App\States\TagihanState;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tagihan extends Model
{
    use HasFactory;

    protected $table = 'tagihan';

    protected $fillable = [
        'warga_id',
        'periode',
        'jumlah',
        'terbayar',
        'status',
        'jatuh_tempo',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'terbayar' => 'integer',
            'jatuh_tempo' => 'date',
        ];
    }

    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function getState(): TagihanState
    {
        return TagihanState::create($this->status);
    }

    public function bayar(int $jumlah): void
    {
        $this->getState()->bayar($this, $jumlah);
    }

    public function cekJatuhTempo(): void
    {
        $this->getState()->cekJatuhTempo($this);
    }

    public function getSisaAttribute(): int
    {
        return max(0, $this->jumlah - $this->terbayar);
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->getState()->getLabel();
    }

    public function getBadgeClassAttribute(): string
    {
        return $this->getState()->getBadgeClass();
    }

    public function isLunas(): bool
    {
        return $this->status === 'lunas';
    }

    public function isMenunggak(): bool
    {
        return $this->status === 'menunggak';
    }
}
