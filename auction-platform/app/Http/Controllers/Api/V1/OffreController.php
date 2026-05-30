<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBidRequest;
use App\Http\Resources\OffreResource;
use App\Models\Enchere;
use App\Models\Offre;
use App\Models\Notification;
use App\Events\NewBidPlaced;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OffreController extends Controller
{
    public function store(StoreBidRequest $request, Enchere $enchere): JsonResponse
    {
        $this->authorize('create', [Offre::class, $enchere]);

        $offre = Offre::create([
            'montant' => $request->montant,
            'date_offre' => now(),
            'acheteur_id' => $request->user()->id,
            'enchere_id' => $enchere->id,
        ]);

        broadcast(new NewBidPlaced($offre))->toOthers();

        Notification::create([
            'message' => 'Nouvelle offre de ' . $request->montant . '€ sur votre enchère "' . $enchere->titre . '"',
            'date_envoi' => now(),
            'type' => 'new_bid',
            'user_id' => $enchere->vendeur_id,
        ]);

        $offre->load('acheteur');

        return response()->json(new OffreResource($offre), 201);
    }

    public function index(Request $request, Enchere $enchere): JsonResponse
    {
        $offres = $enchere->offres()
            ->with('acheteur')
            ->orderBy('montant', 'desc')
            ->paginate(20);

        return response()->json(OffreResource::collection($offres));
    }
}
