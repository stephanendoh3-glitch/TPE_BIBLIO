<?php

namespace App\Services;

use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\Penalite;
use App\Models\User;

class ReglesEmprunt
{
    const DUREE_EMPRUNT_JOURS = 14;   // RG-01
    const MAX_EMPRUNTS = 3;           // RG-02
    const TARIF_PENALITE_JOUR = 0.25; // RG-03

    // vérifie RG-07 (stock), RG-02 (quota) et RG-06 (pénalités)
    public static function verifier(User $utilisateur, Livre $livre): ?string
    {
        // au cas où le stock aurait changé entre-temps
        if ($livre->exemplaires_disponibles < 1) {
            return "Aucun exemplaire disponible pour « {$livre->titre} » (RG-07).";
        }

        // RG-02 : quota de 3 emprunts actifs par étudiant.
        $actifs = Emprunt::where('user_id', $utilisateur->id)
            ->whereIn('statut', ['en_cours', 'en_retard'])
            ->count();
        if ($actifs >= self::MAX_EMPRUNTS) {
            return "{$utilisateur->nom} a déjà {$actifs} emprunts actifs : maximum ".self::MAX_EMPRUNTS." (RG-02).";
        }

        // RG-06 : une pénalité impayée bloque l'emprunt
        $impayees = Penalite::where('statut_paiement', 'en_attente')
            ->whereHas('emprunt', function ($q) use ($utilisateur) {
                $q->where('user_id', $utilisateur->id);
            })
            ->count();
        if ($impayees > 0) {
            return "{$utilisateur->nom} a {$impayees} pénalité(s) impayée(s) : emprunt bloqué (RG-06).";
        }

        return null; // aucune règle violée : l'emprunt est autorisé
    }

    // à appeler après un verifier() réussi
    public static function creer(User $utilisateur, Livre $livre): Emprunt
    {
        $emprunt = Emprunt::create([
            'user_id'            => $utilisateur->id,
            'livre_id'           => $livre->id,
            'date_emprunt'       => now(),
            'date_retour_prevue' => now()->addDays(self::DUREE_EMPRUNT_JOURS), // RG-01
            'date_retour_reelle' => null,
            'statut'             => 'en_cours',
        ]);

        $livre->decrement('exemplaires_disponibles'); // RG-07 (stock - 1)

        return $emprunt;
    }

    // RG-08 : bascule en_retard les emprunts dont la date est dépassée
    public static function marquerRetards(): int
    {
        return Emprunt::where('statut', 'en_cours')
            ->where('date_retour_prevue', '<', now())
            ->update(['statut' => 'en_retard']);
    }
}
