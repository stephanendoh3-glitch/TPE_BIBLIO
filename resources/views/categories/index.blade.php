@extends('layouts.app')

@section('titre', 'Catégories')

@section('contenu')
<div class="carte">
    <h1>🏷️ Catégories</h1>

    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr><th>Libellé</th><th>Nombre de livres</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($categories as $categorie)
                <tr>
                    <td><strong>{{ $categorie->libelle }}</strong></td>
                    <td>{{ $categorie->livres_count }}</td>
                    <td>
                        <form class="inline" method="POST" action="{{ route('categories.supprimer', $categorie) }}"
                              onsubmit="return confirm('Supprimer cette catégorie ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn rouge" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="aide">Aucune catégorie pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <h1 style="margin-top:18px;font-size:16px">Ajouter une catégorie</h1>
    <form method="POST" action="{{ route('categories.enregistrer') }}">
        @csrf
        <div class="champ" style="display:flex;gap:8px;max-width:460px">
            <input type="text" name="libelle" placeholder="Ex. Philosophie" required
                   value="{{ old('libelle') }}">
            <button class="btn" type="submit">Créer</button>
        </div>
    </form>
</div>
@endsection
