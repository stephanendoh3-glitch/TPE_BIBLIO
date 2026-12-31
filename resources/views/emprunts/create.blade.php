@extends('layouts.app')

@section('titre', 'Nouvel emprunt')

@section('contenu')
<div class="carte">
    <h1>＋ Enregistrer un emprunt</h1>

    @if($livres->isEmpty())
        <p class="message-erreur">Aucun livre n'a d'exemplaire disponible actuellement (RG-07) :
            faites d'abord des retours, ou attendez le réapprovisionnement.</p>
    @else
        <form method="POST" action="{{ route('emprunts.enregistrer') }}">
            @csrf
            <div class="champ">
                <label for="user_id">Étudiant</label>
                <select name="user_id" id="user_id" required>
                    <option value="">— Choisir un étudiant —</option>
                    @foreach($utilisateurs as $utilisateur)
                        <option value="{{ $utilisateur->id }}" @selected(old('user_id') == $utilisateur->id)>
                            {{ $utilisateur->nom }} ({{ $utilisateur->matricule }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="champ">
                <label for="livre_id">Livre (exemplaires disponibles)</label>
                <select name="livre_id" id="livre_id" required>
                    <option value="">— Choisir un livre —</option>
                    @foreach($livres as $livre)
                        <option value="{{ $livre->id }}" @selected(old('livre_id') == $livre->id)>
                            {{ $livre->titre }} — {{ $livre->exemplaires_disponibles }} dispo.
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="btn" type="submit" style="margin-top:10px">Enregistrer l'emprunt</button>
            <p class="aide" style="margin-top:10px">
                Règles appliquées automatiquement : retour prévu dans 14 jours (RG-01) ;
                maximum 3 emprunts actifs par étudiant (RG-02) ; emprunt bloqué si pénalité
                impayée (RG-06) ; le stock disponible est décrémenté (RG-07). Pas de
                prolongation (RG-05).
            </p>
        </form>
    @endif
</div>
@endsection
