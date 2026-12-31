@extends('layouts.app')

@section('titre', $utilisateur ? 'Modifier un compte' : 'Nouveau compte')

@section('contenu')
<div class="carte">
    <h1>{{ $utilisateur ? '✏️ Modifier : '.$utilisateur->nom : '＋ Nouveau compte' }}</h1>

    <form method="POST"
          action="{{ $utilisateur ? route('utilisateurs.mettreAJour', $utilisateur) : route('utilisateurs.enregistrer') }}">
        @csrf
        @if($utilisateur)
            @method('PUT')
        @endif

        <div class="champ">
            <label for="nom">Nom complet *</label>
            <input type="text" id="nom" name="nom" required
                   value="{{ old('nom', $utilisateur?->nom) }}">
        </div>

        <div class="champ">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required
                   value="{{ old('email', $utilisateur?->email) }}">
        </div>

        <div class="champ">
            <label for="password">Mot de passe {{ $utilisateur ? '(laisser vide pour ne pas changer)' : '*' }}</label>
            <input type="password" id="password" name="password" {{ $utilisateur ? '' : 'required' }}>
            <p class="aide">Haché automatiquement par bcrypt (jamais stocké en clair — RNF-01).</p>
        </div>

        <div class="champ">
            <label for="role">Rôle *</label>
            <select id="role" name="role" required>
                @foreach(['etudiant', 'bibliothecaire', 'admin'] as $role)
                    <option value="{{ $role }}"
                        @selected(old('role', $utilisateur?->role ?? 'etudiant') === $role)>
                        {{ $role }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="champ">
            <label for="matricule">Matricule</label>
            <input type="text" id="matricule" name="matricule"
                   value="{{ old('matricule', $utilisateur?->matricule) }}">
            <p class="aide">Numéro étudiant (ex. ETU2026-001) ou identifiant du personnel.</p>
        </div>

        <button class="btn" type="submit">Enregistrer</button>
        <a class="btn gris" href="{{ route('utilisateurs.index') }}">Annuler</a>
    </form>
</div>
@endsection
