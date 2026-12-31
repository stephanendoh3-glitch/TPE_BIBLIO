<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\Penalite;
use App\Models\Reservation;
use App\Models\User;
use App\Services\ReglesEmprunt;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // RG-08 : rafraîchit les retards avant les compteurs
        ReglesEmprunt::marquerRetards();

        $utilisateur = $request->user();

        if ($utilisateur->estPersonnel()) {
            // vue personnel : statistiques globales (RF-22)
            $statistiques = [
                'titres'            => Livre::count(),                    // nb de livres différents
                'exemplaires'       => (int) Livre::sum('nombre_exemplaires'),
                'etudiants'         => User::where('role', 'etudiant')->count(),
                'emprunts_actifs'   => Emprunt::whereIn('statut', ['en_cours', 'en_retard'])->count(),
                'retards'           => Emprunt::where('statut', 'en_retard')->count(),
                'penalites_impayees'=> Penalite::where('statut_paiement', 'en_attente')->count(),
            ];

            $emprunts = Emprunt::with(['livre', 'utilisateur'])
                ->orderByDesc('date_emprunt')
                ->limit(8)
                ->get();

            // RF-22 : les 5 livres les plus empruntés
            $livresDemandes = Emprunt::with('livre')
                ->selectRaw('livre_id, COUNT(*) AS total')
                ->groupBy('livre_id')
                ->orderByDesc('total')
                ->limit(5)
                ->get();

            return view('dashboard', [
                'statistiques'   => $statistiques,
                'emprunts'       => $emprunts,
                'livresDemandes' => $livresDemandes,
                'vueEtudiant'    => false,
            ]);
        }

        $emprunts = Emprunt::with(['livre', 'penalite'])
            ->where('user_id', $utilisateur->id)
            ->orderByDesc('date_emprunt')
            ->limit(10)
            ->get();

        $reservations = Reservation::with('livre')
            ->where('user_id', $utilisateur->id)
            ->orderByDesc('date')
            ->get();

        return view('dashboard', [
            'statistiques' => [],   // pas de statistiques globales pour un étudiant
            'emprunts'     => $emprunts,
            'reservations' => $reservations,
            'vueEtudiant'  => true,
        ]);
    }
}
