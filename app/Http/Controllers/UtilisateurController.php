<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\User;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    public function index(Request $request)
    {
        $requete = User::query();

        // pour réafficher la recherche dans le champ
        $recherche = $request->query('recherche', '');
        if ($recherche) {
            $requete->where(function ($q) use ($recherche) {
                $q->where('nom', 'like', "%{$recherche}%")
                  ->orWhere('email', 'like', "%{$recherche}%")
                  ->orWhere('matricule', 'like', "%{$recherche}%");
            });
        }

        return view('utilisateurs.index', [
            'utilisateurs' => $requete->orderBy('nom')->get(),
            'recherche'    => $recherche,
        ]);
    }

    public function creer()
    {
        return view('utilisateurs.form', ['utilisateur' => null]);
    }

    public function enregistrer(Request $request)
    {
        $donnees = $request->validate([
            'nom'       => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'max:150', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:4'],
            'role'      => ['required', 'in:admin,bibliothecaire,etudiant'],
            // le personnel peut n'en avoir pas
            'matricule' => ['nullable', 'string', 'max:30', 'unique:users,matricule'],
        ]);

        User::create($donnees); // 'password' => 'hashed' fait le bcrypt

        return redirect()->route('utilisateurs.index')
            ->with('succes', 'Compte créé pour '.$donnees['nom'].'.');
    }

    public function modifier(User $utilisateur)
    {
        return view('utilisateurs.form', ['utilisateur' => $utilisateur]);
    }

    public function mettreAJour(Request $request, User $utilisateur)
    {
        $donnees = $request->validate([
            // unique sauf pour cet utilisateur
            'nom'       => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'max:150', 'unique:users,email,'.$utilisateur->id],
            'password'  => ['nullable', 'string', 'min:4'], // vide = on ne change pas
            'role'      => ['required', 'in:admin,bibliothecaire,etudiant'],
            'matricule' => ['nullable', 'string', 'max:30', 'unique:users,matricule,'.$utilisateur->id],
        ]);

        if (empty($donnees['password'])) {
            unset($donnees['password']);
        }

        $utilisateur->update($donnees);

        return redirect()->route('utilisateurs.index')
            ->with('succes', 'Compte mis à jour.');
    }

    public function supprimer(Request $request, User $utilisateur)
    {
        if ($utilisateur->id === $request->user()->id) {
            return back()->with('erreur', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $empruntsActifs = $utilisateur->emprunts()
            ->whereIn('statut', ['en_cours', 'en_retard'])
            ->count();

        if ($empruntsActifs > 0) {
            return back()->with(
                'erreur',
                "Impossible de supprimer {$utilisateur->nom} : {$empruntsActifs} emprunt(s) en cours."
            );
        }

        $utilisateur->delete();

        return back()->with('succes', 'Compte supprimé.');
    }
}
