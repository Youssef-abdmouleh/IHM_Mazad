<?php

namespace App\Events;

use App\Models\Enchere;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AuctionUpdated implements ShouldBroadcast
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
        return [
            'enchere_id' => $this->enchere->id,
            'statut' => $this->enchere->statut,
            'updatedAt' => $this->enchere->updated_at->toIso8601String(),
        ];
    }

    public function broadcastAs(): string
    {
        return 'auction.updated';
    }
}
