<?php

namespace App\Events;

use App\Models\Litige;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewLitigeCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Litige $litige;

    public function __construct(Litige $litige)
    {
        $this->litige = $litige;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('admin'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'litige_id' => $this->litige->id,
            'motif' => $this->litige->motif,
            'acheteur_nom' => $this->litige->acheteur->nom,
            'enchere_id' => $this->litige->enchere_id,
        ];
    }

    public function broadcastAs(): string
    {
        return 'new.litige';
    }
}
