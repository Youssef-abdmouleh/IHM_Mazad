<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\EnchereResource;
use App\Models\Enchere;
use App\Models\Notification;
use App\Events\AuctionUpdated;
use Illuminate\Http\JsonResponse;

class EnchereController extends Controller
{
    public function pending(): JsonResponse
    {
        $encheres = Enchere::where('statut', 'pending')
            ->with(['vendeur', 'categorie'])
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        return response()->json(EnchereResource::collection($encheres));
    }

    public function validateEnchere(Enchere $enchere): JsonResponse
    {
        if ($enchere->statut !== 'pending') {
            return response()->json(['message' => 'Cette enchère ne peut pas être validée.'], 422);
        }

        $enchere->update(['statut' => 'active']);

        broadcast(new AuctionUpdated($enchere));

        Notification::create([
            'message' => 'Votre enchère "' . $enchere->titre . '" a été validée et est maintenant active.',
            'date_envoi' => now(),
            'type' => 'auction_validated',
            'user_id' => $enchere->vendeur_id,
        ]);

        $enchere->load(['vendeur', 'categorie']);

        return response()->json([
            'message' => 'Enchère validée.',
            'enchere' => new EnchereResource($enchere),
        ]);
    }

    public function reject(Enchere $enchere): JsonResponse
    {
        if ($enchere->statut !== 'pending') {
            return response()->json(['message' => 'Cette enchère ne peut pas être rejetée.'], 422);
        }

        $enchere->update(['statut' => 'cancelled']);

        broadcast(new AuctionUpdated($enchere));

        Notification::create([
            'message' => 'Votre enchère "' . $enchere->titre . '" a été rejetée par l\'administration.',
            'date_envoi' => now(),
            'type' => 'auction_rejected',
            'user_id' => $enchere->vendeur_id,
        ]);

        $enchere->load(['vendeur', 'categorie']);

        return response()->json([
            'message' => 'Enchère rejetée.',
            'enchere' => new EnchereResource($enchere),
        ]);
    }

    public function destroy(Enchere $enchere): JsonResponse
    {
        $enchere->delete();

        return response()->json(['message' => 'Enchère supprimée par l\'administration.']);
    }
}
