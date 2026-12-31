@extends('layouts.app')

@section('titre', 'Connexion')

@section('contenu')
<div class="carte" style="max-width:420px;margin:40px auto">
    <h1>🔐 Connexion</h1>
    <p class="aide">Accès réservé au personnel pour la gestion, et aux étudiants
        pour consulter leurs emprunts côté web. Les étudiants utilisent
        normalement l'application mobile (V2/V3).</p>

    <form method="POST" action="{{ route('connecter') }}">
        @csrf
        <div class="champ">
            <label for="email">Email</label>
            {{-- old('email') : réaffiche la valeur saisie en cas d'erreur --}}
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="champ">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button class="btn" type="submit" style="margin-top:10px">Se connecter</button>
    </form>

    <p class="aide" style="margin-top:14px">
        Comptes de démonstration (créés par le seeder) :<br>
        • admin@biblio.com / 1234 — administrateur<br>
        • fatou@biblio.com / 1234 — bibliothécaire<br>
        • awa@test.com / 1234 — étudiante
    </p>
</div>
@endsection
