<?php

namespace App\Events;

use App\Models\Enchere;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AuctionEnded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Enchere $enchere;

    public function __construct(Enchere $enchere)
    {
        $this->enchere = $enchere;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('enchere.' . $this->enchere->id),
        ];
    }

    public function broadcastWith(): array
    {
        $winner = $this->enchere->winner;
        return [
            'enchere_id' => $this->enchere->id,
            'winner_nom' => $winner ? $winner->acheteur->nom : null,
            'montant_final' => $winner ? $winner->montant : null,
            'offre_id' => $winner ? $winner->id : null,
        ];
    }

    public function broadcastAs(): string
    {
        return 'auction.ended';
    }
}
