<?php

namespace App\Http\Controllers;

use App\Models\Penalite;
use Illuminate\Http\Request;

class PenaliteController extends Controller
{
    public function index()
    {
        return view('penalites.index', [
            'penalites' => Penalite::with(['emprunt.livre', 'emprunt.utilisateur'])
                ->orderByDesc('created_at')
                ->get(),
        ]);
    }

    public function marquerReglee(Penalite $penalite)
    {
        if ($penalite->statut_paiement === 'reglee') {
            return back()->with('erreur', 'Cette pénalité est déjà réglée.');
        }

        $penalite->update(['statut_paiement' => 'reglee']);

        // RG-06 : l'étudiant peut de nouveau emprunter
        return back()->with(
            'succes',
            'Pénalité de '.number_format((float) $penalite->montant, 2).' marquée réglée : l\'étudiant peut de nouveau emprunter.'
        );
    }
}
