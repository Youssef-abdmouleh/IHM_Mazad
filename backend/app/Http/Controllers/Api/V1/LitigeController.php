<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLitigeRequest;
use App\Http\Requests\UpdateLitigeRequest;
use App\Http\Resources\LitigeResource;
use App\Models\Litige;
use App\Models\Enchere;
use App\Events\NewLitigeCreated;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LitigeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $litiges = Litige::with(['acheteur', 'enchere'])
            ->orderBy('date_litige', 'desc')
            ->paginate(15);

        return response()->json(LitigeResource::collection($litiges));
    }

    public function show(Litige $litige): JsonResponse
    {
        $this->authorize('view', $litige);
        $litige->load(['acheteur', 'enchere']);

        return response()->json(new LitigeResource($litige));
    }

    public function store(StoreLitigeRequest $request): JsonResponse
    {
        $enchere = Enchere::findOrFail($request->enchere_id);

        $this->authorize('create', [Litige::class, $enchere]);

        $litige = Litige::create([
            'motif' => $request->motif,
            'date_litige' => now(),
            'statut' => 'ouvert',
            'acheteur_id' => $request->user()->id,
            'enchere_id' => $enchere->id,
        ]);

        broadcast(new NewLitigeCreated($litige));

        $litige->load(['acheteur', 'enchere']);

        return response()->json(new LitigeResource($litige), 201);
    }

    public function update(UpdateLitigeRequest $request, Litige $litige): JsonResponse
    {
        $this->authorize('update', $litige);

        $litige->update($request->validated());
        $litige->load(['acheteur', 'enchere']);

        return response()->json([
            'message' => 'Litige mis à jour.',
            'litige' => new LitigeResource($litige),
        ]);
    }

    public function mesLitiges(Request $request): JsonResponse
    {
        $litiges = Litige::where('acheteur_id', $request->user()->id)
            ->with(['enchere'])
            ->orderBy('date_litige', 'desc')
            ->paginate(15);

        return response()->json(LitigeResource::collection($litiges));
    }
}
