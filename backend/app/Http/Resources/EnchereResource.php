<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnchereResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'description' => $this->description,
            'dateDebut' => $this->date_debut,
            'dateFin' => $this->date_fin,
            'prixDepart' => $this->prix_depart,
            'statut' => $this->statut,
            'vendeur' => new UserResource($this->whenLoaded('vendeur')),
            'categorie' => new CategorieResource($this->whenLoaded('categorie')),
            'highest_offer' => new OffreResource($this->whenLoaded('highestOffer')),
            'winner' => new OffreResource($this->whenLoaded('winner')),
            'offres_count' => $this->whenCounted('offres'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
