@extends('layouts.app')

@section('titre', 'Livres')

@section('contenu')
<div class="carte">
    <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center">
        <h1 style="flex:1;margin:0">📚 Catalogue ({{ $livres->count() }} titres)</h1>
        <a href="{{ route('livres.creer') }}" class="btn">＋ Ajouter un livre</a>
    </div>

    <form method="GET" action="{{ route('livres.index') }}" style="margin-top:10px">
        <div class="champ" style="display:flex;gap:8px;max-width:480px">
            <input type="text" name="recherche" placeholder="Titre, auteur ou catégorie…"
                   value="{{ $recherche }}">
            <button class="btn" type="submit">Rechercher</button>
        </div>
    </form>

    <div style="overflow-x:auto">
    <table style="margin-top:10px">
        <thead>
            <tr>
                <th>Titre</th><th>Auteur</th><th>ISBN</th><th>Catégorie</th>
                <th>Exemplaires</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($livres as $livre)
                <tr>
                    <td><strong>{{ $livre->titre }}</strong></td>
                    <td>{{ $livre->auteur }}</td>
                    <td>{{ $livre->isbn ?: '—' }}</td>
                    <td>{{ $livre->categorie?->libelle ?? 'Sans catégorie' }}</td>
                    <td>
                        {{-- vert si dispo, orange sinon --}}
                        <span class="badge {{ $livre->exemplaires_disponibles > 0 ? 'b-vert' : 'b-orange' }}">
                            {{ $livre->exemplaires_disponibles }} / {{ $livre->nombre_exemplaires }}
                        </span>
                    </td>
                    <td>
                        <a class="btn gris" href="{{ route('livres.modifier', $livre) }}">Modifier</a>
                        {{-- Suppression : DELETE via @method('DELETE') + confirmation JS. --}}
                        <form class="inline" method="POST" action="{{ route('livres.supprimer', $livre) }}"
                              onsubmit="return confirm('Supprimer ce livre ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn rouge" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="aide">Aucun livre trouvé{{ $recherche ? ' pour « '.$recherche.' »' : '' }}.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
