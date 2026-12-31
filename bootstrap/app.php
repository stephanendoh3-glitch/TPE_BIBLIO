<?php

use App\Http\Middleware\VerifyRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',   // routes du navigateur (V1)
        api: __DIR__.'/../routes/api.php',   // routes du mobile (V2) — préfixe /api automatique
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // alias role pour les routes web
        $middleware->alias([
            'role' => VerifyRole::class,
        ]);

        // évite l'erreur 500 Route [login] not defined
        $middleware->redirectGuestsTo(fn () => route('connexion'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // rien à personnaliser ici
    })->create();
