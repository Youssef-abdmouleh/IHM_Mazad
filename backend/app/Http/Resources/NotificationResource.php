<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'message' => $this->message,
            'dateEnvoi' => $this->date_envoi,
            'type' => $this->type,
            'lu' => $this->lu,
            'created_at' => $this->created_at,
        ];
    }
}
