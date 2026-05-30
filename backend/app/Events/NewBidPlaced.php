<?php

namespace App\Events;

use App\Models\Offre;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewBidPlaced implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Offre $offre;

    public function __construct(Offre $offre)
    {
        $this->offre = $offre;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('enchere.' . $this->offre->enchere_id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'enchere_id' => $this->offre->enchere_id,
            'montant' => $this->offre->montant,
            'acheteur_nom' => $this->offre->acheteur->nom,
            'dateOffre' => $this->offre->date_offre->toIso8601String(),
            'offre_id' => $this->offre->id,
        ];
    }

    public function broadcastAs(): string
    {
        return 'new.bid';
    }
}
