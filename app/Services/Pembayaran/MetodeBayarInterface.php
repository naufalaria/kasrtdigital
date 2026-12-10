<?php

namespace App\Services\Pembayaran;

use App\Models\Pembayaran;

/** ABSTRAKSI: menetapkan kontrak yang wajib dipenuhi setiap metode pembayaran. */
interface MetodeBayarInterface
{
    public function getMetode(): string;

    public function wajibBukti(): bool;

    public function statusAwal(bool $isDicatatBendahara): string;

    public function validasi(array $data): void;

    public function proses(Pembayaran $pembayaran): void;
}
