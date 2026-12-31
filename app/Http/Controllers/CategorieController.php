<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        return view('categories.index', [
            'categories' => Categorie::withCount('livres')->orderBy('libelle')->get(),
        ]);
    }

    public function enregistrer(Request $request)
    {
        $donnees = $request->validate([
            'libelle' => ['required', 'string', 'max:100', 'unique:categories,libelle'],
        ]);

        Categorie::create($donnees);

        return back()->with('succes', 'Catégorie « '.$donnees['libelle'].' » créée.');
    }

    public function supprimer(Categorie $categorie)
    {
        if ($categorie->livres()->exists()) {
            return back()->with(
                'erreur',
                'Impossible de supprimer « '.$categorie->libelle.' » : des livres y sont rattachés.'
            );
        }

        $categorie->delete();

        return back()->with('succes', 'Catégorie supprimée.');
    }
}
