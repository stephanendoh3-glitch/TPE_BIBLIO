<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Emprunt;
use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index(Request $request)
    {
        $requete = Livre::with('categorie');

        // pour réafficher la recherche dans le champ
        $recherche = $request->query('recherche', '');
        if ($recherche) {
            $requete->where(function ($q) use ($recherche) {
                $q->where('titre', 'like', "%{$recherche}%")
                  ->orWhere('auteur', 'like', "%{$recherche}%")
                  ->orWhereHas('categorie', function ($c) use ($recherche) {
                      $c->where('libelle', 'like', "%{$recherche}%");
                  });
            });
        }

        return view('livres.index', [
            'livres'    => $requete->orderBy('titre')->get(),
            'recherche' => $recherche,
        ]);
    }

    public function creer()
    {
        return view('livres.form', [
            'livre'      => null,          // null = mode « création »
            'categories' => Categorie::orderBy('libelle')->get(),
        ]);
    }

    public function enregistrer(Request $request)
    {
        $donnees = $this->valider($request);

        Livre::create($donnees);

        return redirect()->route('livres.index')
            ->with('succes', 'Livre « '.$donnees['titre'].' » ajouté au catalogue.');
    }

    public function modifier(Livre $livre)
    {
        return view('livres.form', [
            'livre'      => $livre,        // non-null = mode « modification »
            'categories' => Categorie::orderBy('libelle')->get(),
        ]);
    }

    public function mettreAJour(Request $request, Livre $livre)
    {
        $donnees = $this->valider($request);

        $livre->update($donnees);

        return redirect()->route('livres.index')
            ->with('succes', 'Livre mis à jour.');
    }

    public function supprimer(Livre $livre)
    {
        // RF-09 : pas de suppression si des exemplaires sont prêtés
        $empruntsActifs = Emprunt::where('livre_id', $livre->id)
            ->whereIn('statut', ['en_cours', 'en_retard'])
            ->count();

        if ($empruntsActifs > 0) {
            return back()->with(
                'erreur',
                "Impossible de supprimer « {$livre->titre} » : {$empruntsActifs} exemplaire(s) sont actuellement prêtés."
            );
        }

        $livre->delete();

        return back()->with('succes', 'Livre supprimé du catalogue.');
    }

    // règles partagées entre création et modification
    private function valider(Request $request): array
    {
        return $request->validate([
            'titre'                   => ['required', 'string', 'max:200'],
            'auteur'                  => ['required', 'string', 'max:150'],
            'isbn'                    => ['nullable', 'string', 'max:20'],
            'categorie_id'            => ['nullable', 'exists:categories,id'],
            'nombre_exemplaires'      => ['required', 'integer', 'min:1', 'max:999'],
            // lte:... = « inférieur ou égal au champ nombre_exemplaires »
            'exemplaires_disponibles' => ['required', 'integer', 'min:0', 'lte:nombre_exemplaires'],
        ]);
    }
}
