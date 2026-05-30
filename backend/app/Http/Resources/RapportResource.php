<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RapportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'typeRapport' => $this->type_rapport,
            'dateGeneration' => $this->date_generation,
            'contenu' => $this->contenu,
            'admin' => new UserResource($this->whenLoaded('admin')),
            'created_at' => $this->created_at,
        ];
    }
}
