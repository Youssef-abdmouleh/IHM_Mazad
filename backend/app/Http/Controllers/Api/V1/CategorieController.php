<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategorieRequest;
use App\Http\Requests\UpdateCategorieRequest;
use App\Http\Resources\CategorieResource;
use App\Models\Categorie;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $categories = Categorie::withCount('encheres')->paginate(20);

        return response()->json(CategorieResource::collection($categories));
    }

    public function show(Categorie $categorie): JsonResponse
    {
        $categorie->loadCount('encheres');

        return response()->json(new CategorieResource($categorie));
    }

    public function store(StoreCategorieRequest $request): JsonResponse
    {
        $categorie = Categorie::create($request->validated());

        return response()->json(new CategorieResource($categorie), 201);
    }

    public function update(UpdateCategorieRequest $request, Categorie $categorie): JsonResponse
    {
        $categorie->update($request->validated());

        return response()->json([
            'message' => 'Catégorie mise à jour.',
            'categorie' => new CategorieResource($categorie),
        ]);
    }

    public function destroy(Categorie $categorie): JsonResponse
    {
        $categorie->delete();

        return response()->json(['message' => 'Catégorie supprimée.']);
    }
}
