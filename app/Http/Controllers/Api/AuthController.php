<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function connexion(Request $request)
    {
        $donnees = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $utilisateur = User::where('email', $donnees['email'])->first();

        // même message pour email inconnu ou mot de passe faux
        if (! $utilisateur || ! Hash::check($donnees['password'], $utilisateur->password)) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect.',
            ], 401);
        }

        // nom du jeton visible en base
        $jeton = $utilisateur->createToken('mobile')->plainTextToken;

        return response()->json([
            'token'       => $jeton,
            'utilisateur' => [
                'id'        => $utilisateur->id,
                'nom'       => $utilisateur->nom,
                'email'     => $utilisateur->email,
                'role'      => $utilisateur->role,
                'matricule' => $utilisateur->matricule,
            ],
        ]);
    }

    // route de test
    public function moi(Request $request)
    {
        return response()->json($request->user());
    }

    public function deconnexion(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie.',
        ]);
    }
}
