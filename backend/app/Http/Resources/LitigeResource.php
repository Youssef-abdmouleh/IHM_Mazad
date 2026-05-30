<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LitigeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'motif' => $this->motif,
            'dateLitige' => $this->date_litige,
            'statut' => $this->statut,
            'acheteur' => new UserResource($this->whenLoaded('acheteur')),
            'enchere' => new EnchereResource($this->whenLoaded('enchere')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
