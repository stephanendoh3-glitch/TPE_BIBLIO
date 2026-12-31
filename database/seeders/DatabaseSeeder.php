<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\Penalite;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (User::exists()) {
            $this->command->info('Base déjà remplie : seeder ignoré.');
            return;
        }

        // comptes de démo (RF-07)
        User::create(['nom' => 'Admin Groupe 1',  'email' => 'admin@biblio.com',   'password' => '1234', 'role' => 'admin',          'matricule' => 'ADM-01']);
        User::create(['nom' => 'Fatou Ndiaye',    'email' => 'fatou@biblio.com',   'password' => '1234', 'role' => 'bibliothecaire', 'matricule' => 'BIB-01']);
        User::create(['nom' => 'Awa Diop',        'email' => 'awa@test.com',       'password' => '1234', 'role' => 'etudiant',       'matricule' => 'ETU2026-001']);
        User::create(['nom' => 'Moussa Fall',     'email' => 'moussa@test.com',    'password' => '1234', 'role' => 'etudiant',       'matricule' => 'ETU2026-002']);

        // catégories (RF-01)
        $roman   = Categorie::create(['libelle' => 'Roman']);
        $info    = Categorie::create(['libelle' => 'Informatique']);
        $science = Categorie::create(['libelle' => 'Sciences']);

        // livres : stocks cohérents avec les emprunts ci-dessous
        $misérables = Livre::create(['titre' => 'Les Misérables', 'auteur' => 'Victor Hugo', 'isbn' => '978-2070410241', 'categorie_id' => $roman->id, 'nombre_exemplaires' => 2, 'exemplaires_disponibles' => 0]);
        $petitPrince = Livre::create(['titre' => 'Le Petit Prince', 'auteur' => 'Antoine de Saint-Exupéry', 'isbn' => '978-2070612758', 'categorie_id' => $roman->id, 'nombre_exemplaires' => 3, 'exemplaires_disponibles' => 3]);
        $flutter = Livre::create(['titre' => 'Flutter pour les débutants', 'auteur' => 'A. Developpeur', 'isbn' => '978-1234567890', 'categorie_id' => $info->id, 'nombre_exemplaires' => 2, 'exemplaires_disponibles' => 1]);
        Livre::create(['titre' => 'Introduction à Laravel', 'auteur' => 'A. Developpeur', 'isbn' => '978-1234567891', 'categorie_id' => $info->id, 'nombre_exemplaires' => 1, 'exemplaires_disponibles' => 0]); // exemplaire perdu (inventaire)
        Livre::create(['titre' => 'Une brève histoire du temps', 'auteur' => 'Stephen Hawking', 'isbn' => '978-2081367465', 'categorie_id' => $science->id, 'nombre_exemplaires' => 2, 'exemplaires_disponibles' => 2]);

        $awa    = User::where('email', 'awa@test.com')->first();
        $moussa = User::where('email', 'moussa@test.com')->first();

        // emprunts de démo
        // e1 : en retard depuis 6 jours (RG-01 dépassé, statut en_retard).
        $e1 = Emprunt::create([
            'user_id' => $awa->id, 'livre_id' => $misérables->id,
            'date_emprunt' => Carbon::now()->subDays(20),
            'date_retour_prevue' => Carbon::now()->subDays(6),
            'date_retour_reelle' => null, 'statut' => 'en_retard',
        ]);
        // e2 : rendu avec 2 jours de retard → pénalité de 0,50 (RG-03).
        $e2 = Emprunt::create([
            'user_id' => $awa->id, 'livre_id' => $petitPrince->id,
            'date_emprunt' => Carbon::now()->subDays(30),
            'date_retour_prevue' => Carbon::now()->subDays(16),
            'date_retour_reelle' => Carbon::now()->subDays(14), 'statut' => 'retourne',
        ]);
        // e3 + e4 : moussa a 2 emprunts actifs (RG-02)
        Emprunt::create([
            'user_id' => $moussa->id, 'livre_id' => $flutter->id,
            'date_emprunt' => Carbon::now()->subDays(5),
            'date_retour_prevue' => Carbon::now()->addDays(9),
            'date_retour_reelle' => null, 'statut' => 'en_cours',
        ]);
        Emprunt::create([
            'user_id' => $moussa->id, 'livre_id' => $misérables->id,
            'date_emprunt' => Carbon::now()->subDays(3),
            'date_retour_prevue' => Carbon::now()->addDays(11),
            'date_retour_reelle' => null, 'statut' => 'en_cours',
        ]);

        // pénalité impayée d'awa (RG-06)
        Penalite::create([
            'emprunt_id' => $e2->id, 'jours_retard' => 2,
            'montant' => 2 * 0.25, 'statut_paiement' => 'en_attente',
        ]);

        // réservations de démo
        Reservation::create(['user_id' => $awa->id, 'livre_id' => $misérables->id,
            'date' => Carbon::now()->subDays(2), 'statut' => 'en_attente']);
        Reservation::create(['user_id' => $moussa->id, 'livre_id' => Livre::where('titre', 'Introduction à Laravel')->first()->id,
            'date' => Carbon::now()->subDay(), 'statut' => 'en_attente']);
        // attend depuis 72 h : RG-04 l'annulera
        Reservation::create(['user_id' => $awa->id, 'livre_id' => $flutter->id,
            'date' => Carbon::now()->subHours(72), 'statut' => 'disponible']);

        $this->command->info('Données de démonstration créées (comptes : mot de passe « 1234 »).');
    }
}
