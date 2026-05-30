<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OffreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'montant' => $this->montant,
            'dateOffre' => $this->date_offre,
            'acheteur' => new UserResource($this->whenLoaded('acheteur')),
            'acheteur_nom' => $this->when($this->relationLoaded('acheteur'), fn() => $this->acheteur?->nom),
            'created_at' => $this->created_at,
        ];
    }
}
