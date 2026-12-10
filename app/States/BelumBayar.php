<?php

namespace App\States;

class BelumBayar extends TagihanState
{
    public function getStatus(): string
    {
        return 'belum_bayar';
    }

    public function getLabel(): string
    {
        return 'Belum Bayar';
    }

    public function getBadgeClass(): string
    {
        return 'bg-amber-100 text-amber-800 border-amber-200';
    }
}
