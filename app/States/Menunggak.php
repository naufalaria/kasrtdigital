<?php

namespace App\States;

class Menunggak extends TagihanState
{
    public function getStatus(): string
    {
        return 'menunggak';
    }

    public function getLabel(): string
    {
        return 'Menunggak';
    }

    public function getBadgeClass(): string
    {
        return 'bg-rose-100 text-rose-800 border-rose-200';
    }
}
