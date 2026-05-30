<?php

namespace App\Policies;

use App\Models\Enchere;
use App\Models\User;

class EncherePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Enchere $enchere): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isVendeur();
    }

    public function update(User $user, Enchere $enchere): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $enchere->vendeur_id && in_array($enchere->statut, ['draft', 'pending']);
    }

    public function delete(User $user, Enchere $enchere): bool
    {
        return $user->id === $enchere->vendeur_id || $user->isAdmin();
    }
}
