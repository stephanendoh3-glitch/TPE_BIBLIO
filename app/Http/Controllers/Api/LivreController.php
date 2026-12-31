<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index(Request $request)
    {
        $requete = Livre::with('categorie');

        if ($recherche = $request->query('recherche')) {

            $requete->where(function ($q) use ($recherche) {
                $q->where('titre', 'like', "%{$recherche}%")
                  ->orWhere('auteur', 'like', "%{$recherche}%")
                  ->orWhereHas('categorie', function ($c) use ($recherche) {
                      $c->where('libelle', 'like', "%{$recherche}%");
                  });
            });
        }

        $livres = $requete->orderBy('titre')->get();

        return response()->json($livres);
    }

    public function show($id)
    {
        $livre = Livre::with('categorie')->findOrFail($id);

        return response()->json($livre);
    }
}
