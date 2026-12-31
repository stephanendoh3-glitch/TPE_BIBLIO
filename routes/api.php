<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmpruntController;
use App\Http\Controllers\Api\LivreController;
use App\Http\Controllers\Api\ReservationController;
use Illuminate\Support\Facades\Route;

// connexion : renvoie un jeton
Route::post('/connexion', [AuthController::class, 'connexion']);

// route de test : à ouvrir si l'API ne répond pas
Route::get('/ping', function () {
    return response()->json([
        'pong'    => true,
        'serveur' => 'API Bibliothèque V1',
        'heure'   => now()->toDateTimeString(),
    ]);
});

// routes protégées par le jeton
Route::middleware('auth:sanctum')->group(function () {

    // Qui suis-je ? (utile pour tester que le jeton fonctionne)
    Route::get('/moi', [AuthController::class, 'moi']);

    // Se déconnecter : détruit le jeton sur le serveur.
    Route::post('/deconnexion', [AuthController::class, 'deconnexion']);

    // Catalogue (lecture seule pour l'étudiant depuis le mobile)
    Route::get('/livres', [LivreController::class, 'index']);        // liste + recherche
    Route::get('/livres/{id}', [LivreController::class, 'show']);    // détail d'un livre

    // seulement les siens (RF-26)
    Route::get('/mes-emprunts', [EmpruntController::class, 'mesEmprunts']);

    // Réservations (RF-26) : voir les miennes, en créer une
    Route::get('/mes-reservations', [ReservationController::class, 'mesReservations']);
    Route::post('/livres/{id}/reservations', [ReservationController::class, 'reserver']);
});
