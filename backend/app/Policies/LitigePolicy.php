<?php

namespace App\Policies;

use App\Models\Litige;
use App\Models\Enchere;
use App\Models\User;

class LitigePolicy
{
    public function create(User $user, Enchere $enchere): bool
    {
        if (!$user->isAcheteur()) {
            return false;
        }

        return $enchere->offres()->where('acheteur_id', $user->id)->exists();
    }

    public function view(User $user, Litige $litige): bool
    {
        return $user->id === $litige->acheteur_id || $user->isAdmin();
    }

    public function update(User $user, Litige $litige): bool
    {
        return $user->isAdmin();
    }
}
