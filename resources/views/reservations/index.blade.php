@extends('layouts.app')

@section('titre', 'Réservations')

@section('contenu')
<div class="carte">
    <h1>🔖 Réservations</h1>

    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr><th>Livre</th><th>Étudiant</th><th>Réservée le</th><th>Statut</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($reservations as $reservation)
                <tr>
                    <td><strong>{{ $reservation->livre?->titre ?? '(livre supprimé)' }}</strong></td>
                    <td>{{ $reservation->utilisateur?->nom }}<br>
                        <span class="aide">{{ $reservation->utilisateur?->matricule }}</span></td>
                    <td>{{ $reservation->date?->format('d/m/Y H:i') }}</td>
                    <td>
                        @php
                            $badges = [
                                'en_attente' => ['b-orange', 'En attente'],
                                'disponible' => ['b-vert', 'Disponible !'],
                                'satisfaite' => ['b-vert', 'Satisfaite'],
                                'annulee'    => ['b-gris', 'Annulée'],
                            ];
                            [$classe, $libelle] = $badges[$reservation->statut] ?? ['b-gris', $reservation->statut];
                        @endphp
                        <span class="badge {{ $classe }}">{{ $libelle }}</span>
                    </td>
                    <td>
                        @if($reservation->statut === 'disponible')
                            <form class="inline" method="POST" action="{{ route('reservations.satisfaire', $reservation) }}">
                                @csrf
                                <button class="btn" type="submit">Livre remis</button>
                            </form>
                        @endif
                        @if($reservation->statut === 'en_attente' || $reservation->statut === 'disponible')
                            <form class="inline" method="POST" action="{{ route('reservations.annuler', $reservation) }}"
                                  onsubmit="return confirm('Annuler cette réservation ?')">
                                @csrf
                                <button class="btn gris" type="submit">Annuler</button>
                            </form>
                        @endif
                        @if($reservation->statut === 'satisfaite' || $reservation->statut === 'annulee')
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="aide">Aucune réservation. Les réservations créées depuis
                    l'application mobile (V2/V3) apparaissent ici.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
