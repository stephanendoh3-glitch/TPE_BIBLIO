<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\PenaliteController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UtilisateurController;
use Illuminate\Support\Facades\Route;

// routes publiques
Route::get('/', function () {
    return redirect()->route('connexion');
});
Route::get('/connexion', [AuthController::class, 'formulaire'])->name('connexion');
Route::post('/connexion', [AuthController::class, 'connecter'])->name('connecter');

// routes authentifiées
Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [AuthController::class, 'deconnecter'])->name('deconnexion');
    Route::get('/accueil', [DashboardController::class, 'index'])->name('accueil');

    // catalogue : l'étudiant emprunte ou réserve lui-même
    Route::get('/catalogue', [CatalogueController::class, 'index'])->name('catalogue.index');
    Route::post('/catalogue/{livre}/emprunter', [CatalogueController::class, 'emprunter'])->name('catalogue.emprunter');
    Route::post('/catalogue/{livre}/reserver', [CatalogueController::class, 'reserver'])->name('catalogue.reserver');
});

// routes de gestion : personnel uniquement (RF-06)
// Le middleware « role » est enregistré dans bootstrap/app.php.
Route::middleware(['auth', 'role:admin,bibliothecaire'])->group(function () {

    // livres (RF-05, RF-08, RF-09)
    Route::get('/livres', [LivreController::class, 'index'])->name('livres.index');
    Route::get('/livres/creer', [LivreController::class, 'creer'])->name('livres.creer');
    Route::post('/livres', [LivreController::class, 'enregistrer'])->name('livres.enregistrer');
    Route::get('/livres/{livre}/modifier', [LivreController::class, 'modifier'])->name('livres.modifier');
    Route::put('/livres/{livre}', [LivreController::class, 'mettreAJour'])->name('livres.mettreAJour');
    Route::delete('/livres/{livre}', [LivreController::class, 'supprimer'])->name('livres.supprimer');

    // catégories (RF-06)
    Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategorieController::class, 'enregistrer'])->name('categories.enregistrer');
    Route::delete('/categories/{categorie}', [CategorieController::class, 'supprimer'])->name('categories.supprimer');

    // utilisateurs (RF-07)
    Route::get('/utilisateurs', [UtilisateurController::class, 'index'])->name('utilisateurs.index');
    Route::get('/utilisateurs/creer', [UtilisateurController::class, 'creer'])->name('utilisateurs.creer');
    Route::post('/utilisateurs', [UtilisateurController::class, 'enregistrer'])->name('utilisateurs.enregistrer');
    Route::get('/utilisateurs/{utilisateur}/modifier', [UtilisateurController::class, 'modifier'])->name('utilisateurs.modifier');
    Route::put('/utilisateurs/{utilisateur}', [UtilisateurController::class, 'mettreAJour'])->name('utilisateurs.mettreAJour');
    Route::delete('/utilisateurs/{utilisateur}', [UtilisateurController::class, 'supprimer'])->name('utilisateurs.supprimer');

    // emprunts (RF-10 à RF-12, RG-01 à RG-07)
    Route::get('/emprunts', [EmpruntController::class, 'index'])->name('emprunts.index');
    Route::get('/emprunts/creer', [EmpruntController::class, 'creer'])->name('emprunts.creer');
    Route::post('/emprunts', [EmpruntController::class, 'enregistrer'])->name('emprunts.enregistrer');
    // action qui modifie des données, donc POST
    Route::post('/emprunts/{emprunt}/retour', [EmpruntController::class, 'retourner'])->name('emprunts.retour');

    // réservations (RF-14 à RF-16, RG-04)
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations/{reservation}/satisfaire', [ReservationController::class, 'satisfaire'])->name('reservations.satisfaire');
    Route::post('/reservations/{reservation}/annuler', [ReservationController::class, 'annuler'])->name('reservations.annuler');

    // pénalités (RG-03, RF-18, RF-19)
    Route::get('/penalites', [PenaliteController::class, 'index'])->name('penalites.index');
    Route::post('/penalites/{penalite}/regler', [PenaliteController::class, 'marquerReglee'])->name('penalites.regler');
});
