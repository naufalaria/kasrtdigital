<?php

namespace App\Policies;

use App\Models\Pembayaran;
use App\Models\User;

class PembayaranPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isBendahara() || $user->isKetua();
    }

    public function view(User $user, Pembayaran $pembayaran): bool
    {
        if ($user->isBendahara() || $user->isKetua()) {
            return true;
        }

        if ($user->isWarga()) {
            return $user->warga && $user->warga->id === $pembayaran->tagihan->warga_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isBendahara();
    }

    public function konfirmasi(User $user, ?Pembayaran $pembayaran = null): bool
    {
        return $user->isBendahara();
    }

    public function tolak(User $user, ?Pembayaran $pembayaran = null): bool
    {
        return $user->isBendahara();
    }
}
