<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAvisRequest;
use App\Http\Resources\AvisResource;
use App\Models\Avis;
use App\Models\Enchere;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AvisController extends Controller
{
    public function index(Enchere $enchere): JsonResponse
    {
        $avis = $enchere->avis()->with('acheteur')->paginate(15);

        return response()->json(AvisResource::collection($avis));
    }

    public function store(StoreAvisRequest $request, Enchere $enchere): JsonResponse
    {
        $this->authorize('create', [Avis::class, $enchere]);

        $avis = Avis::create([
            'note' => $request->note,
            'commentaire' => $request->commentaire,
            'date_avis' => now(),
            'acheteur_id' => $request->user()->id,
            'enchere_id' => $enchere->id,
        ]);

        $avis->load('acheteur');

        return response()->json(new AvisResource($avis), 201);
    }

    public function destroy(Avis $avi): JsonResponse
    {
        $this->authorize('delete', $avi);

        $avi->delete();

        return response()->json(['message' => 'Avis supprimé.']);
    }

    public function vendeurAvis(User $vendeur): JsonResponse
    {
        $enchereIds = $vendeur->encheres()->pluck('id');
        $avis = Avis::whereIn('enchere_id', $enchereIds)
            ->with('acheteur')
            ->orderBy('date_avis', 'desc')
            ->paginate(15);

        return response()->json(AvisResource::collection($avis));
    }
}
