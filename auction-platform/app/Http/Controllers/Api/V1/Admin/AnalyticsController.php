<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enchere;
use App\Models\Offre;
use App\Models\User;
use App\Models\Litige;
use App\Models\Systeme;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends Controller
{
    public function analytics(): JsonResponse
    {
        $totalUsers = User::count();
        $totalAcheteurs = User::where('role', 'acheteur')->count();
        $totalVendeurs = User::where('role', 'vendeur')->count();

        $totalEncheres = Enchere::count();
        $encheresActives = Enchere::where('statut', 'active')->count();
        $encheresTerminees = Enchere::where('statut', 'ended')->count();
        $encheresEnAttente = Enchere::where('statut', 'pending')->count();

        $totalOffres = Offre::count();
        $montantTotal = Offre::sum('montant');

        $litigesOuverts = Litige::where('statut', 'ouvert')->count();
        $litigesEnCours = Litige::where('statut', 'en_cours')->count();

        $systeme = Systeme::first();
        $commission = $systeme ? $systeme->commission_pourcentage : 5.0;

        $revenuCommissions = Enchere::where('statut', 'ended')
            ->whereHas('winner')
            ->get()
            ->sum(function ($enchere) use ($commission) {
                return $enchere->winner ? $enchere->winner->montant * ($commission / 100) : 0;
            });

        return response()->json([
            'utilisateurs' => [
                'total' => $totalUsers,
                'acheteurs' => $totalAcheteurs,
                'vendeurs' => $totalVendeurs,
            ],
            'encheres' => [
                'total' => $totalEncheres,
                'actives' => $encheresActives,
                'terminees' => $encheresTerminees,
                'en_attente' => $encheresEnAttente,
            ],
            'offres' => [
                'total' => $totalOffres,
                'montant_total' => $montantTotal,
            ],
            'litiges' => [
                'ouverts' => $litigesOuverts,
                'en_cours' => $litigesEnCours,
            ],
            'revenus' => [
                'commission_pourcentage' => $commission,
                'revenu_commissions' => $revenuCommissions,
            ],
        ]);
    }

    public function tableauBord(): JsonResponse
    {
        $encheresParStatut = Enchere::selectRaw('statut, count(*) as count')
            ->groupBy('statut')
            ->pluck('count', 'statut');

        $offresParMois = Offre::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as mois, count(*) as count, sum(montant) as total')
            ->groupBy('mois')
            ->orderBy('mois', 'desc')
            ->limit(12)
            ->get();

        $topVendeurs = User::where('role', 'vendeur')
            ->withCount('encheres')
            ->orderBy('encheres_count', 'desc')
            ->limit(10)
            ->get();

        $topAcheteurs = User::where('role', 'acheteur')
            ->withCount('offres')
            ->orderBy('offres_count', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'encheres_par_statut' => $encheresParStatut,
            'offres_par_mois' => $offresParMois,
            'top_vendeurs' => $topVendeurs,
            'top_acheteurs' => $topAcheteurs,
        ]);
    }
}
