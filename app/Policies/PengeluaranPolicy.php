<?php

namespace App\Policies;

use App\Models\Pengeluaran;
use App\Models\User;

class PengeluaranPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isBendahara() || $user->isKetua();
    }

    public function view(User $user, Pengeluaran $pengeluaran): bool
    {
        return $user->isBendahara() || $user->isKetua();
    }

    public function create(User $user): bool
    {
        return $user->isBendahara();
    }

    public function setujui(User $user, Pengeluaran $pengeluaran): bool
    {
        return $user->isKetua() && $user->id !== $pengeluaran->dibuat_oleh;
    }

    public function tolak(User $user, Pengeluaran $pengeluaran): bool
    {
        return $user->isKetua() && $user->id !== $pengeluaran->dibuat_oleh;
    }
}
