@extends('layouts.app')

@section('titre', 'Accueil')

@section('contenu')
<h1>Bonjour {{ auth()->user()->nom }} 👋</h1>

@if(!$vueEtudiant)
    {{-- statistiques du personnel --}}
    <div class="cartes-stats">
        <div class="carte-stat"><div class="nombre">{{ $statistiques['titres'] }}</div>titres au catalogue</div>
        <div class="carte-stat"><div class="nombre">{{ $statistiques['exemplaires'] }}</div>exemplaires possédés</div>
        <div class="carte-stat"><div class="nombre">{{ $statistiques['etudiants'] }}</div>étudiants inscrits</div>
        <div class="carte-stat"><div class="nombre">{{ $statistiques['emprunts_actifs'] }}</div>emprunts actifs</div>
        <div class="carte-stat"><div class="nombre">{{ $statistiques['retards'] }}</div>emprunts en retard</div>
        <div class="carte-stat"><div class="nombre">{{ $statistiques['penalites_impayees'] }}</div>pénalités impayées</div>
    </div>

    <div class="carte" style="margin-top:16px">
        <h1>Derniers emprunts</h1>
        @include('emprunts.tableau', ['emprunts' => $emprunts])
    </div>

    {{-- RF-22 : classés par nombre d'emprunts --}}
    <div class="carte" style="margin-top:16px">
        <h1>Livres les plus demandés</h1>
        <div style="overflow-x:auto">
        <table>
            <thead><tr><th>Titre</th><th>Auteur</th><th>Emprunts enregistrés</th><th>Exemplaires disponibles</th></tr></thead>
            <tbody>
                @forelse($livresDemandes as $ligne)
                    <tr>
                        <td><strong>{{ $ligne->livre?->titre ?? '(livre supprimé)' }}</strong></td>
                        <td>{{ $ligne->livre?->auteur ?? '—' }}</td>
                        <td>{{ $ligne->total }}</td>
                        <td>
                            <span class="badge {{ ($ligne->livre?->exemplaires_disponibles ?? 0) > 0 ? 'b-vert' : 'b-orange' }}">
                                {{ $ligne->livre?->exemplaires_disponibles ?? 0 }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="aide">Aucun emprunt enregistré pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@else
    {{-- vue étudiant --}}
    <div class="carte">
        <h1>Mes emprunts</h1>
        @include('emprunts.tableau', ['emprunts' => $emprunts])
        <p class="aide">Empruntez directement depuis la page
            <a href="{{ route('catalogue.index') }}">Catalogue</a> (ou via l'application mobile V2).</p>
    </div>

    <div class="carte">
        <h1>Mes réservations</h1>
        <div style="overflow-x:auto">
        <table>
            <thead><tr><th>Livre</th><th>Demandée le</th><th>Statut</th></tr></thead>
            <tbody>
                @forelse($reservations as $reservation)
                    <tr>
                        <td><strong>{{ $reservation->livre?->titre ?? '(livre supprimé)' }}</strong></td>
                        <td>{{ $reservation->date?->format('d/m/Y H:i') }}</td>
                        <td>
                            @php
                                $badgesRes = [
                                    'en_attente' => ['b-orange', 'En attente'],
                                    'disponible' => ['b-vert', 'Disponible ! (passez le chercher)'],
                                    'satisfaite' => ['b-vert', 'Satisfaite'],
                                    'annulee'    => ['b-gris', 'Annulée'],
                                ];
                                [$classe, $libelle] = $badgesRes[$reservation->statut] ?? ['b-gris', $reservation->statut];
                            @endphp
                            <span class="badge {{ $classe }}">{{ $libelle }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="aide">Aucune réservation. Réservez un livre épuisé
                        depuis le <a href="{{ route('catalogue.index') }}">Catalogue</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@endif
@endsection
