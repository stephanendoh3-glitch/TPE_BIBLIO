<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\Penalite;
use App\Models\Reservation;
use App\Models\User;
use App\Services\ReglesEmprunt;
use Illuminate\Http\Request;

class EmpruntController extends Controller
{
    public function index(Request $request)
    {
        // RG-08 : met à jour les retards avant l'affichage
        ReglesEmprunt::marquerRetards();

        $requete = Emprunt::with(['livre', 'utilisateur', 'penalite']);

        // filtre facultatif par statut
        $statut = $request->query('statut');
        if ($statut) {
            $requete->where('statut', $statut);
        }

        return view('emprunts.index', [
            'emprunts' => $requete->orderByDesc('date_emprunt')->get(),
            'statut'   => $statut,
        ]);
    }

    public function creer()
    {
        return view('emprunts.create', [
            // Seuls les étudiants empruntent (le personnel gère).
            'utilisateurs' => User::where('role', 'etudiant')->orderBy('nom')->get(),
            // RG-07 : seulement les livres disponibles
            'livres'       => Livre::where('exemplaires_disponibles', '>', 0)
                                   ->with('categorie')->orderBy('titre')->get(),
        ]);
    }

    public function enregistrer(Request $request)
    {
        $donnees = $request->validate([
            'user_id'  => ['required', 'exists:users,id'],
            'livre_id' => ['required', 'exists:livres,id'],
        ]);

        $utilisateur = User::findOrFail($donnees['user_id']);
        $livre       = Livre::findOrFail($donnees['livre_id']);

        // vérifications RG dans le service ReglesEmprunt
        $erreur = ReglesEmprunt::verifier($utilisateur, $livre);
        if ($erreur) {
            return back()->with('erreur', $erreur);
        }

        $emprunt = ReglesEmprunt::creer($utilisateur, $livre);

        return redirect()->route('emprunts.index')->with(
            'succes',
            'Emprunt enregistré. Retour prévu le '.$emprunt->date_retour_prevue->format('d/m/Y').'.'
        );
    }

    // retour + pénalité RG-03 + réservation RF-16
    public function retourner(Emprunt $emprunt)
    {
        if ($emprunt->statut === 'retourne') {
            return back()->with('erreur', 'Cet emprunt a déjà été retourné.');
        }

        // l'exemplaire retourne au stock
        $emprunt->update([
            'date_retour_reelle' => now(),
            'statut'             => 'retourne',
        ]);
        $livre = $emprunt->livre;
        $livre->increment('exemplaires_disponibles');

        // RG-03 : calcul du retard
        $messagePenalite = '';
        if (now()->gt($emprunt->date_retour_prevue)) {
            $joursRetard = (int) now()->diffInDays($emprunt->date_retour_prevue);

            Penalite::create([
                'emprunt_id'      => $emprunt->id,
                'jours_retard'    => $joursRetard,
                'montant'         => $joursRetard * ReglesEmprunt::TARIF_PENALITE_JOUR,
                'statut_paiement' => 'en_attente', // sera réglée sur la page Pénalités (RF-19)
            ]);

            $messagePenalite = " Retard de {$joursRetard} jour(s) : pénalité de "
                .number_format($joursRetard * ReglesEmprunt::TARIF_PENALITE_JOUR, 2).' enregistrée.';
        }

        // RF-16 : réveille la réservation la plus ancienne
        $reservation = Reservation::where('livre_id', $livre->id)
            ->where('statut', 'en_attente')
            ->orderBy('date') // la plus ancienne d'abord
            ->first();
        if ($reservation) {
            $reservation->update(['statut' => 'disponible']);
            $messagePenalite .= ' Réservation de '
                .$reservation->utilisateur->nom.' mise à « disponible » (RF-16).';
        }

        return redirect()->route('emprunts.index')->with(
            'succes',
            'Retour de « '.$livre->titre.' » enregistré.'.$messagePenalite
        );
    }
}
