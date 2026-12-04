<?php

namespace App\Policies;

use App\Models\Dokumen;
use App\Models\User;

class DokumenPolicy
{
    public function view(User $user, Dokumen $dokumen): bool
    {
        return $dokumen->penerbit_id === $user->id;
    }

    public function cabut(User $user, Dokumen $dokumen): bool
    {
        return $dokumen->penerbit_id === $user->id && ! $dokumen->dicabut();
    }
}
