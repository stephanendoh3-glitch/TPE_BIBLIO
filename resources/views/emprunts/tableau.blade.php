@php
    // badges par statut
    $badges = [
        'en_cours'  => ['b-bleu', 'En cours'],
        'en_retard' => ['b-rouge', 'En retard'],
        'retourne'  => ['b-vert', 'Retourné'],
    ];
    $personnel = auth()->check() && auth()->user()->estPersonnel();
@endphp

<div style="overflow-x:auto">
<table>
    <thead>
        <tr>
            <th>Livre</th>
            @if($personnel)<th>Étudiant</th>@endif
            <th>Emprunté le</th>
            <th>À rendre le</th>
            <th>Rendu le</th>
            <th>Statut</th>
            <th>Pénalité</th>
            @if($personnel)<th>Action</th>@endif
        </tr>
    </thead>
    <tbody>
        @forelse($emprunts as $emprunt)
            <tr>
                <td>
                    <strong>{{ $emprunt->livre?->titre ?? '(livre supprimé)' }}</strong><br>
                    <span class="aide">{{ $emprunt->livre?->auteur }}</span>
                </td>
                @if($personnel)
                    <td>{{ $emprunt->utilisateur?->nom ?? '—' }}<br>
                        <span class="aide">{{ $emprunt->utilisateur?->matricule }}</span></td>
                @endif
                <td>{{ $emprunt->date_emprunt?->format('d/m/Y') }}</td>
                <td>
                    @if($emprunt->statut !== 'retourne' && $emprunt->date_retour_prevue->isPast())
                        <span class="b-rouge badge">{{ $emprunt->date_retour_prevue->format('d/m/Y') }}</span>
                    @else
                        {{ $emprunt->date_retour_prevue?->format('d/m/Y') }}
                    @endif
                </td>
                <td>{{ $emprunt->date_retour_reelle?->format('d/m/Y') ?? '—' }}</td>
                <td>
                    @php [$classe, $libelle] = $badges[$emprunt->statut] ?? ['b-gris', $emprunt->statut]; @endphp
                    <span class="badge {{ $classe }}">{{ $libelle }}</span>
                </td>
                <td>
                    @if($emprunt->penalite)
                        {{ $emprunt->penalite->jours_retard }} j × 0,25 =
                        <strong>{{ number_format((float) $emprunt->penalite->montant, 2) }}</strong>
                        <span class="badge {{ $emprunt->penalite->statut_paiement === 'reglee' ? 'b-vert' : 'b-orange' }}">
                            {{ $emprunt->penalite->statut_paiement === 'reglee' ? 'Réglée' : 'Impayée' }}
                        </span>
                    @else
                        —
                    @endif
                </td>
                @if($personnel)
                    <td>
                        @if($emprunt->statut !== 'retourne')
                            {{-- déjà en POST, pas besoin de @method --}}
                            <form class="inline" method="POST" action="{{ route('emprunts.retour', $emprunt) }}"
                                  onsubmit="return confirm('Confirmer le retour ? Une pénalité sera calculée s\'il y a du retard.')">
                                @csrf
                                <button class="btn" type="submit">Retourner</button>
                            </form>
                        @else
                            —
                        @endif
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="8" class="aide">Aucun emprunt à afficher.</td></tr>
        @endforelse
    </tbody>
</table>
</div>
