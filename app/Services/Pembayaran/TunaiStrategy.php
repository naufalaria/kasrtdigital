<?php

namespace App\Services\Pembayaran;

use App\Models\Pembayaran;
use InvalidArgumentException;

class TunaiStrategy implements MetodeBayarInterface
{
    public function getMetode(): string
    {
        return 'tunai';
    }

    public function wajibBukti(): bool
    {
        return false;
    }

    public function statusAwal(bool $isDicatatBendahara): string
    {
        return 'dikonfirmasi';
    }

    public function validasi(array $data): void
    {
        if (empty($data['jumlah']) || $data['jumlah'] <= 0) {
            throw new InvalidArgumentException('Nominal pembayaran tunai tidak valid.');
        }
    }

    public function proses(Pembayaran $pembayaran): void
    {
        $pembayaran->status = 'dikonfirmasi';
    }
}
