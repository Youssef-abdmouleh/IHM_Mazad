<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnchereRequest;
use App\Http\Requests\UpdateEnchereRequest;
use App\Http\Resources\EnchereResource;
use App\Models\Enchere;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnchereController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Enchere::with(['vendeur', 'categorie', 'highestOffer']);

        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        } else {
            $query->where('statut', 'active');
        }

        if ($request->has('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }

        $encheres = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json(EnchereResource::collection($encheres));
    }

    public function show(Enchere $enchere): JsonResponse
    {
        $enchere->load(['vendeur', 'categorie', 'offres.acheteur', 'highestOffer', 'winner']);

        return response()->json(new EnchereResource($enchere));
    }

    public function store(StoreEnchereRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['vendeur_id'] = $request->user()->id;
        $data['statut'] = 'pending';

        $enchere = Enchere::create($data);
        $enchere->load(['vendeur', 'categorie']);

        return response()->json(new EnchereResource($enchere), 201);
    }

    public function update(UpdateEnchereRequest $request, Enchere $enchere): JsonResponse
    {
        $this->authorize('update', $enchere);

        $enchere->update($request->validated());
        $enchere->load(['vendeur', 'categorie', 'highestOffer']);

        return response()->json([
            'message' => 'Enchère mise à jour.',
            'enchere' => new EnchereResource($enchere),
        ]);
    }

    public function destroy(Enchere $enchere): JsonResponse
    {
        $this->authorize('delete', $enchere);

        $enchere->delete();

        return response()->json(['message' => 'Enchère supprimée.']);
    }

    public function mesEncheres(Request $request): JsonResponse
    {
        $encheres = Enchere::where('vendeur_id', $request->user()->id)
            ->with(['categorie', 'highestOffer'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json(EnchereResource::collection($encheres));
    }
}
