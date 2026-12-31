<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'Bibliothèque') — V1</title>
    <style>
        :root { --vert:#0f766e; --fond:#f4f6f8; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:system-ui,Arial,sans-serif; background:var(--fond); color:#1f2937; }
        header { background:var(--vert); color:#fff; padding:10px 18px; display:flex; flex-wrap:wrap; gap:6px; align-items:center; }
        header a { color:#fff; text-decoration:none; padding:6px 10px; border-radius:6px; font-size:14px; }
        header a:hover { background:rgba(255,255,255,.15); }
        header .titre { font-weight:bold; margin-right:10px; }
        header .profil { margin-left:auto; font-size:13px; opacity:.9; }
        .conteneur { max-width:1050px; margin:20px auto; padding:0 14px; }
        .carte { background:#fff; border-radius:10px; padding:16px; box-shadow:0 1px 4px rgba(0,0,0,.08); margin-bottom:16px; }
        h1 { font-size:20px; margin:4px 0 12px; }
        table { width:100%; border-collapse:collapse; font-size:14px; }
        th, td { text-align:left; padding:8px; border-bottom:1px solid #e5e7eb; vertical-align:top; }
        th { background:#eef2f5; }
        .btn { display:inline-block; background:var(--vert); color:#fff; border:none; padding:7px 12px; border-radius:6px; text-decoration:none; font-size:13px; cursor:pointer; }
        .btn:hover { filter:brightness(1.1); }
        .btn.rouge { background:#dc2626; } .btn.orange { background:#d97706; } .btn.gris { background:#6b7280; }
        .badge { padding:2px 10px; border-radius:10px; font-size:12px; font-weight:bold; white-space:nowrap; }
        .b-bleu { background:#dbeafe; color:#1d4ed8; } .b-vert { background:#dcfce7; color:#15803d; }
        .b-rouge { background:#fee2e2; color:#b91c1c; } .b-orange { background:#fef3c7; color:#b45309; }
        .b-gris { background:#e5e7eb; color:#374151; }
        .message-succes { background:#dcfce7; color:#14532d; padding:10px 14px; border-radius:8px; margin-bottom:12px; }
        .message-erreur { background:#fee2e2; color:#7f1d1d; padding:10px 14px; border-radius:8px; margin-bottom:12px; }
        label { display:block; margin:10px 0 4px; font-weight:600; font-size:14px; }
        input, select { width:100%; max-width:420px; padding:8px; border:1px solid #cbd5e1; border-radius:6px; }
        .champ { margin-bottom:6px; }
        .aide { font-size:12px; color:#6b7280; }
        .cartes-stats { display:flex; flex-wrap:wrap; gap:12px; }
        .carte-stat { flex:1 1 150px; background:#fff; border-radius:10px; padding:14px; box-shadow:0 1px 4px rgba(0,0,0,.08); text-align:center; }
        .carte-stat .nombre { font-size:28px; font-weight:bold; color:var(--vert); }
        form.inline { display:inline; }
        .filtres a { margin-right:10px; font-size:13px; text-decoration:none; color:var(--vert); }
        .filtres a.actif { font-weight:bold; text-decoration:underline; }
    </style>
</head>
<body>
<header>
    <span class="titre">📚 Bibliothèque universitaire — V1</span>
    @auth
        <a href="{{ route('accueil') }}">Accueil</a>
        {{-- consultable par tous --}}
        <a href="{{ route('catalogue.index') }}">Catalogue</a>
        {{-- Les liens de gestion ne s'affichent que pour le personnel (RF-06). --}}
        @if(auth()->user()->estPersonnel())
            <a href="{{ route('livres.index') }}">Livres</a>
            <a href="{{ route('categories.index') }}">Catégories</a>
            <a href="{{ route('utilisateurs.index') }}">Utilisateurs</a>
            <a href="{{ route('emprunts.index') }}">Emprunts</a>
            <a href="{{ route('reservations.index') }}">Réservations</a>
            <a href="{{ route('penalites.index') }}">Pénalités</a>
        @endif
        <span class="profil">👤 {{ auth()->user()->nom }} ({{ auth()->user()->role }})</span>
        <form method="POST" action="{{ route('deconnexion') }}">
            @csrf {{-- protection CSRF --}}
            <button class="btn rouge" type="submit">Déconnexion</button>
        </form>
    @endauth
</header>

<div class="conteneur">
    {{-- messages flash et erreurs de validation --}}
    @if(session('succes'))
        <div class="message-succes">{{ session('succes') }}</div>
    @endif
    @if(session('erreur'))
        <div class="message-erreur">{{ session('erreur') }}</div>
    @endif
    @if($errors->any())
        <div class="message-erreur">
            <ul style="margin:0;padding-left:18px">
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('contenu')
</div>
</body>
</html>
