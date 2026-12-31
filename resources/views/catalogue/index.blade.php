@extends('layouts.app')

@section('titre', 'Catalogue')

@section('contenu')
<div class="carte">
    <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center">
        <h1 style="flex:1;margin:0">📖 Catalogue ({{ $livres->count() }} titres)</h1>
        @if(!auth()->user()->estPersonnel())
            <span class="aide">Empruntez un livre disponible, ou réservez-le s'il est épuisé.</span>
        @endif
    </div>

    <form method="GET" action="{{ route('catalogue.index') }}" style="margin-top:10px">
        <div class="champ" style="display:flex;gap:8px;max-width:480px">
            <input type="text" name="recherche" placeholder="Titre, auteur ou catégorie…"
                   value="{{ $recherche }}">
            <button class="btn" type="submit">Rechercher</button>
        </div>
    </form>

    <div style="overflow-x:auto">
    <table style="margin-top:10px">
        <thead>
            <tr><th>Titre</th><th>Auteur</th><th>Catégorie</th><th>Disponibilité</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse($livres as $livre)
                <tr>
                    <td><strong>{{ $livre->titre }}</strong></td>
                    <td>{{ $livre->auteur }}</td>
                    <td>{{ $livre->categorie?->libelle ?? 'Sans catégorie' }}</td>
                    <td>
                        <span class="badge {{ $livre->exemplaires_disponibles > 0 ? 'b-vert' : 'b-orange' }}">
                            @if($livre->exemplaires_disponibles > 0)
                                {{ $livre->exemplaires_disponibles }} disponible(s)
                            @else
                                Épuisé
                            @endif
                        </span>
                    </td>
                    <td>
                        @if(!auth()->user()->estPersonnel())
                            @if($livre->exemplaires_disponibles > 0)
                                {{-- revérification RG côté serveur --}}
                                <form class="inline" method="POST" action="{{ route('catalogue.emprunter', $livre) }}"
                                      onsubmit="return confirm('Emprunter « {{ $livre->titre }} » pour 14 jours ?')">
                                    @csrf
                                    <button class="btn" type="submit">Emprunter</button>
                                </form>
                            @else
                                {{-- RF-14 : réservation si épuisé --}}
                                <form class="inline" method="POST" action="{{ route('catalogue.reserver', $livre) }}"
                                      onsubmit="return confirm('Réserver « {{ $livre->titre }} » ? Vous serez averti dès qu\'un exemplaire rentre.')">
                                    @csrf
                                    <button class="btn orange" type="submit">Réserver</button>
                                </form>
                            @endif
                        @else
                            <span class="aide">Gestion via
                                <a href="{{ route('livres.index') }}">Livres</a></span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="aide">Aucun livre trouvé{{ $recherche ? ' pour « '.$recherche.' »' : '' }}.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <p class="aide" style="margin-top:12px">
        Règles appliquées automatiquement : maximum 3 emprunts actifs (RG-02) ;
        emprunt bloqué si pénalité impayée (RG-06) ; réservation seulement pour
        un livre épuisé (RF-14) ; une seule réservation active par livre (garde-fou).
        Suivez vos emprunts et réservations sur la page <a href="{{ route('accueil') }}">Accueil</a>.
    </p>
</div>
@endsection
