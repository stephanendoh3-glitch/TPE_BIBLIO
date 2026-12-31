<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use App\Models\Reservation;
use App\Services\ReglesEmprunt;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $requete = Livre::with('categorie');

        // pour réafficher la recherche dans le champ
        $recherche = $request->query('recherche', '');
        if ($recherche) {
            $requete->where(function ($q) use ($recherche) {
                $q->where('titre', 'like', "%{$recherche}%")
                  ->orWhere('auteur', 'like', "%{$recherche}%")
                  ->orWhereHas('categorie', function ($c) use ($recherche) {
                      $c->where('libelle', 'like', "%{$recherche}%");
                  });
            });
        }

        return view('catalogue.index', [
            'livres'    => $requete->orderBy('titre')->get(),
            'recherche' => $recherche,
        ]);
    }

    // l'étudiant emprunte pour lui-même
    public function emprunter(Request $request, Livre $livre)
    {
        $utilisateur = $request->user();

        $erreur = ReglesEmprunt::verifier($utilisateur, $livre);
        if ($erreur) {
            return back()->with('erreur', $erreur);
        }

        $emprunt = ReglesEmprunt::creer($utilisateur, $livre);

        return redirect()->route('accueil')->with(
            'succes',
            "« {$livre->titre} » vous est prêté ! Retour prévu le "
            .$emprunt->date_retour_prevue->format('d/m/Y').'.'
        );
    }

    // réservation si le livre est indisponible
    public function reserver(Request $request, Livre $livre)
    {
        $utilisateur = $request->user();

        // RF-14 : réservation seulement si aucun exemplaire dispo
        if ($livre->exemplaires_disponibles > 0) {
            return back()->with(
                'erreur',
                "« {$livre->titre} » est disponible : utilisez le bouton « Emprunter »."
            );
        }

        // pas de doublon de réservation active
        $existeDeja = Reservation::where('user_id', $utilisateur->id)
            ->where('livre_id', $livre->id)
            ->whereIn('statut', ['en_attente', 'disponible'])
            ->exists();
        if ($existeDeja) {
            return back()->with(
                'erreur',
                "Vous avez déjà une réservation active sur « {$livre->titre} »."
            );
        }

        Reservation::create([
            'user_id'  => $utilisateur->id,
            'livre_id' => $livre->id,
            'date'     => now(),
            'statut'   => 'en_attente',
        ]);

        return back()->with(
            'succes',
            "Réservation enregistrée pour « {$livre->titre} » : vous serez servi dès qu'un exemplaire sera rendu."
        );
    }
}
