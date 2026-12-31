@extends('layouts.app')

@section('titre', $livre ? 'Modifier un livre' : 'Nouveau livre')

@section('contenu')
<div class="carte">
    <h1>{{ $livre ? '✏️ Modifier : '.$livre->titre : '＋ Nouveau livre' }}</h1>

    {{-- action différente selon le mode --}}
    <form method="POST"
          action="{{ $livre ? route('livres.mettreAJour', $livre) : route('livres.enregistrer') }}">
        @csrf
        @if($livre)
            @method('PUT')
        @endif

        <div class="champ">
            <label for="titre">Titre *</label>
            <input type="text" id="titre" name="titre" required
                   value="{{ old('titre', $livre?->titre) }}">
        </div>

        <div class="champ">
            <label for="auteur">Auteur *</label>
            <input type="text" id="auteur" name="auteur" required
                   value="{{ old('auteur', $livre?->auteur) }}">
        </div>

        <div class="champ">
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn"
                   value="{{ old('isbn', $livre?->isbn) }}">
        </div>

        <div class="champ">
            <label for="categorie_id">Catégorie</label>
            <select id="categorie_id" name="categorie_id">
                <option value="">— Aucune —</option>
                @foreach($categories as $categorie)
                    <option value="{{ $categorie->id }}"
                        @selected(old('categorie_id', $livre?->categorie_id) == $categorie->id)>
                        {{ $categorie->libelle }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="champ">
            <label for="nombre_exemplaires">Nombre total d'exemplaires *</label>
            <input type="number" id="nombre_exemplaires" name="nombre_exemplaires"
                   min="1" max="999" required
                   value="{{ old('nombre_exemplaires', $livre?->nombre_exemplaires ?? 1) }}">
        </div>

        <div class="champ">
            <label for="exemplaires_disponibles">Exemplaires disponibles *</label>
            <input type="number" id="exemplaires_disponibles" name="exemplaires_disponibles"
                   min="0" required
                   value="{{ old('exemplaires_disponibles', $livre?->exemplaires_disponibles ?? 1) }}">
            <p class="aide">Ne peut pas dépasser le nombre total (vérifié par la validation
                « lte:nombre_exemplaires » du contrôleur).</p>
        </div>

        <button class="btn" type="submit">Enregistrer</button>
        <a class="btn gris" href="{{ route('livres.index') }}">Annuler</a>
    </form>
</div>
@endsection
