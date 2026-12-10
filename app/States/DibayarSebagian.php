<?php

namespace App\States;

class DibayarSebagian extends TagihanState
{
    public function getStatus(): string
    {
        return 'dibayar_sebagian';
    }

    public function getLabel(): string
    {
        return 'Dibayar Sebagian';
    }

    public function getBadgeClass(): string
    {
        return 'bg-blue-100 text-blue-800 border-blue-200';
    }
}
