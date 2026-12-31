@extends('layouts.app')

@section('titre', 'Emprunts')

@section('contenu')
<div class="carte">
    <h1>📋 Emprunts</h1>

    <div class="filtres" style="margin-bottom:12px">
        {{-- classe « actif » souligne le filtre sélectionné --}}
        <a href="{{ route('emprunts.index') }}" @class(['actif' => !$statut])>Tous</a>
        <a href="{{ route('emprunts.index', ['statut' => 'en_cours']) }}" @class(['actif' => $statut === 'en_cours'])>En cours</a>
        <a href="{{ route('emprunts.index', ['statut' => 'en_retard']) }}" @class(['actif' => $statut === 'en_retard'])>En retard</a>
        <a href="{{ route('emprunts.index', ['statut' => 'retourne']) }}" @class(['actif' => $statut === 'retourne'])>Retournés</a>
    </div>

    @include('emprunts.tableau', ['emprunts' => $emprunts])

    <a href="{{ route('emprunts.creer') }}" class="btn" style="margin-top:12px">＋ Enregistrer un emprunt</a>
</div>
@endsection
