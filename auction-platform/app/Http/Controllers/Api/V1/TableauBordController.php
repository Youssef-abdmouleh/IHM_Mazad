<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\EnchereResource;
use App\Http\Resources\OffreResource;
use App\Models\Enchere;
use App\Models\Offre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TableauBordController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $totalOffres = $user->offres()->count();
        $encheresGagnees = $this->getWonAuctions($user)->count();
        $totalDepense = $user->offres()
            ->whereIn('id', function ($query) use ($user) {
                $query->selectRaw('MAX(id)')
                    ->from('offres')
                    ->where('acheteur_id', $user->id)
                    ->groupBy('enchere_id');
            })
            ->sum('montant');

        $encheresActives = Enchere::whereHas('offres', function ($q) use ($user) {
            $q->where('acheteur_id', $user->id);
        })->where('statut', 'active')->count();

        return response()->json([
            'total_offres' => $totalOffres,
            'encheres_gagnees' => $encheresGagnees,
            'encheres_actives' => $encheresActives,
            'total_depense' => $totalDepense,
        ]);
    }

    public function mesOffres(Request $request): JsonResponse
    {
        $offres = Offre::where('acheteur_id', $request->user()->id)
            ->with(['enchere.categorie', 'enchere.highestOffer'])
            ->orderBy('date_offre', 'desc')
            ->paginate(15);

        return response()->json(OffreResource::collection($offres));
    }

    public function gagne(Request $request): JsonResponse
    {
        $won = $this->getWonAuctions($request->user())
            ->with(['categorie', 'winner.acheteur'])
            ->orderBy('date_fin', 'desc')
            ->paginate(15);

        return response()->json(EnchereResource::collection($won));
    }

    private function getWonAuctions($user)
    {
        return Enchere::where('statut', 'ended')
            ->whereHas('winner', function ($q) use ($user) {
                $q->where('acheteur_id', $user->id);
            });
    }
}
