<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'email' => $this->email,
            'role' => $this->role,
            'estActif' => $this->estActif,
            'adresse_livraison' => $this->adresse_livraison,
            'rib' => $this->rib,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
