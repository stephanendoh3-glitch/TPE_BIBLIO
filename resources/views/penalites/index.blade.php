@extends('layouts.app')

@section('titre', 'Pénalités')

@section('contenu')
<div class="carte">
    <h1>⚠️ Pénalités</h1>
    <p class="aide">Tarif : 0,25 par jour de retard (RG-03). Une pénalité impayée bloque
        tout nouvel emprunt de l'étudiant concerné (RG-06).</p>

    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr><th>Étudiant</th><th>Livre</th><th>Retard</th><th>Montant</th><th>Statut</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse($penalites as $penalite)
                <tr>
                    <td>{{ $penalite->emprunt?->utilisateur?->nom ?? '—' }}<br>
                        <span class="aide">{{ $penalite->emprunt?->utilisateur?->matricule }}</span></td>
                    <td>{{ $penalite->emprunt?->livre?->titre ?? '(livre supprimé)' }}</td>
                    <td>{{ $penalite->jours_retard }} jour(s)</td>
                    <td><strong>{{ number_format((float) $penalite->montant, 2) }}</strong></td>
                    <td>
                        <span class="badge {{ $penalite->statut_paiement === 'reglee' ? 'b-vert' : 'b-orange' }}">
                            {{ $penalite->statut_paiement === 'reglee' ? 'Réglée' : 'En attente' }}
                        </span>
                    </td>
                    <td>
                        @if($penalite->statut_paiement === 'en_attente')
                            <form class="inline" method="POST" action="{{ route('penalites.regler', $penalite) }}"
                                  onsubmit="return confirm('Confirmer le paiement sur place ?')">
                                @csrf
                                <button class="btn" type="submit">Marquer réglée</button>
                            </form>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="aide">Aucune pénalité : aucun retard à ce jour. 🎉</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
