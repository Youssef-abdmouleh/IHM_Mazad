<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRapportRequest;
use App\Http\Requests\UpdateCommissionRequest;
use App\Http\Resources\RapportResource;
use App\Models\Rapport;
use App\Models\Systeme;
use App\Models\Enchere;
use App\Models\User;
use App\Models\Offre;
use App\Models\Litige;
use Illuminate\Http\JsonResponse;

class RapportController extends Controller
{
    public function index(): JsonResponse
    {
        $rapports = Rapport::with('admin')
            ->orderBy('date_generation', 'desc')
            ->paginate(15);

        return response()->json(RapportResource::collection($rapports));
    }

    public function store(StoreRapportRequest $request): JsonResponse
    {
        $contenu = $this->generateReportContent($request->type_rapport);

        $rapport = Rapport::create([
            'type_rapport' => $request->type_rapport,
            'date_generation' => now(),
            'contenu' => $request->contenu ?? $contenu,
            'admin_id' => $request->user()->id,
        ]);

        $rapport->load('admin');

        return response()->json(new RapportResource($rapport), 201);
    }

    public function show(Rapport $rapport): JsonResponse
    {
        $rapport->load('admin');

        return response()->json(new RapportResource($rapport));
    }

    public function updateCommission(UpdateCommissionRequest $request): JsonResponse
    {
        $systeme = Systeme::first();

        if (!$systeme) {
            $systeme = Systeme::create($request->validated());
        } else {
            $systeme->update($request->validated());
        }

        return response()->json([
            'message' => 'Commission mise à jour.',
            'commission_pourcentage' => $systeme->commission_pourcentage,
        ]);
    }

    private function generateReportContent(string $type): string
    {
        return match ($type) {
            'ventes' => json_encode([
                'encheres_terminees' => Enchere::where('statut', 'ended')->count(),
                'montant_total' => Offre::sum('montant'),
                'periode' => now()->format('Y-m-d'),
            ]),
            'utilisateurs' => json_encode([
                'total' => User::count(),
                'acheteurs' => User::where('role', 'acheteur')->count(),
                'vendeurs' => User::where('role', 'vendeur')->count(),
                'actifs' => User::where('estActif', true)->count(),
            ]),
            'litiges' => json_encode([
                'total' => Litige::count(),
                'ouverts' => Litige::where('statut', 'ouvert')->count(),
                'resolus' => Litige::where('statut', 'resolu')->count(),
            ]),
            default => json_encode(['type' => $type, 'generated_at' => now()->toIso8601String()]),
        };
    }
}
