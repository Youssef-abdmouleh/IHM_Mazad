<?php

namespace App\Policies;

use App\Models\Avis;
use App\Models\Enchere;
use App\Models\User;

class AvisPolicy
{
    public function create(User $user, Enchere $enchere): bool
    {
        if (!$user->isAcheteur()) {
            return false;
        }

        if ($enchere->statut !== 'ended') {
            return false;
        }

        $winner = $enchere->winner;

        return $winner && $winner->acheteur_id === $user->id;
    }

    public function delete(User $user, Avis $avis): bool
    {
        return $user->id === $avis->acheteur_id || $user->isAdmin();
    }
}
