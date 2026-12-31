<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyRole
{
    // ex. admin,bibliothecaire
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $utilisateur = $request->user();

        // si le middleware auth n'a pas tourné avant
        if (! $utilisateur) {
            abort(401, 'Vous devez être connecté.');
        }

        $rolesAutorises = explode(',', $roles); // → ['admin', 'bibliothecaire']

        if (! in_array($utilisateur->role, $rolesAutorises)) {
            abort(403, 'Accès réservé au personnel de la bibliothèque.');
        }

        return $next($request);
    }
}
