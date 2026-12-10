<?php

namespace App\Services\Pembayaran;

use InvalidArgumentException;

class MetodeBayarFactory
{
    public static function create(string $metode): MetodeBayarInterface
    {
        return match (strtolower($metode)) {
            'tunai' => new TunaiStrategy,
            'transfer' => new TransferStrategy,
            default => throw new InvalidArgumentException("Metode pembayaran '{$metode}' tidak didukung."),
        };
    }
}
