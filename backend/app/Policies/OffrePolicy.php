<?php

namespace App\Policies;

use App\Models\Enchere;
use App\Models\User;

class OffrePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user, Enchere $enchere): bool
    {
        if (!$user->isAcheteur()) {
            return false;
        }

        if ($user->id === $enchere->vendeur_id) {
            return false;
        }

        return $enchere->statut === 'active';
    }
}
