<?php

namespace App\Policies;

use App\Models\Tagihan;
use App\Models\User;

class TagihanPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Tagihan $tagihan): bool
    {
        if ($user->isBendahara() || $user->isKetua()) {
            return true;
        }

        if ($user->isWarga()) {
            return $user->warga && $user->warga->id === $tagihan->warga_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isBendahara();
    }

    public function bayar(User $user, Tagihan $tagihan): bool
    {
        if ($user->isBendahara()) {
            return true;
        }

        if ($user->isWarga()) {
            return $user->warga && $user->warga->id === $tagihan->warga_id;
        }

        return false;
    }
}
