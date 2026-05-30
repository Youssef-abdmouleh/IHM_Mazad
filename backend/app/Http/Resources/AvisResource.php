<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AvisResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'note' => $this->note,
            'commentaire' => $this->commentaire,
            'dateAvis' => $this->date_avis,
            'acheteur' => new UserResource($this->whenLoaded('acheteur')),
            'created_at' => $this->created_at,
        ];
    }
}
