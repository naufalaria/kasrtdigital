<?php

namespace App\Services\Pembayaran;

use App\Models\Pembayaran;
use InvalidArgumentException;

class TransferStrategy implements MetodeBayarInterface
{
    public function getMetode(): string
    {
        return 'transfer';
    }

    public function wajibBukti(): bool
    {
        return true;
    }

    public function statusAwal(bool $isDicatatBendahara): string
    {
        return $isDicatatBendahara ? 'dikonfirmasi' : 'menunggu';
    }

    public function validasi(array $data): void
    {
        if (empty($data['jumlah']) || $data['jumlah'] <= 0) {
            throw new InvalidArgumentException('Nominal pembayaran transfer tidak valid.');
        }

        $isDicatatBendahara = ! empty($data['dicatat_langsung_bendahara']);
        if (! $isDicatatBendahara && empty($data['bukti'])) {
            throw new InvalidArgumentException('Bukti transfer wajib diunggah.');
        }
    }

    public function proses(Pembayaran $pembayaran): void
    {
        $isDicatatBendahara = is_null($pembayaran->diajukan_oleh);
        $pembayaran->status = $this->statusAwal($isDicatatBendahara);
    }
}
