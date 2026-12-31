@extends('layouts.app')

@section('titre', 'Utilisateurs')

@section('contenu')
<div class="carte">
    <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center">
        <h1 style="flex:1;margin:0">👥 Utilisateurs</h1>
        <a href="{{ route('utilisateurs.creer') }}" class="btn">＋ Créer un compte</a>
    </div>

    <form method="GET" action="{{ route('utilisateurs.index') }}" style="margin-top:10px">
        <div class="champ" style="display:flex;gap:8px;max-width:480px">
            <input type="text" name="recherche" placeholder="Nom, email ou matricule…"
                   value="{{ $recherche }}">
            <button class="btn" type="submit">Rechercher</button>
        </div>
    </form>

    <div style="overflow-x:auto">
    <table style="margin-top:10px">
        <thead>
            <tr><th>Nom</th><th>Email</th><th>Matricule</th><th>Rôle</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($utilisateurs as $utilisateur)
                <tr>
                    <td><strong>{{ $utilisateur->nom }}</strong></td>
                    <td>{{ $utilisateur->email }}</td>
                    <td>{{ $utilisateur->matricule ?: '—' }}</td>
                    <td>
                        @php
                            $classesRole = ['admin' => 'b-rouge', 'bibliothecaire' => 'b-bleu', 'etudiant' => 'b-gris'];
                        @endphp
                        <span class="badge {{ $classesRole[$utilisateur->role] ?? 'b-gris' }}">
                            {{ $utilisateur->role }}
                        </span>
                    </td>
                    <td>
                        <a class="btn gris" href="{{ route('utilisateurs.modifier', $utilisateur) }}">Modifier</a>
                        {{-- pas de suppression de son propre compte --}}
                        @if($utilisateur->id !== auth()->id())
                            <form class="inline" method="POST" action="{{ route('utilisateurs.supprimer', $utilisateur) }}"
                                  onsubmit="return confirm('Supprimer ce compte ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn rouge" type="submit">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="aide">Aucun utilisateur trouvé.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
