<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Parent')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/espace-parent.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ url('/parents') }}" class="navbar-brand">Espace Parent</a>
        <form method="POST" action="{{ url('/logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Déconnexion</button>
        </form>
        <ul class="nav order-3 w-100">
            @foreach (['parents' => 'Accueil', 'eleves' => 'Mes enfants', 'notes' => 'Notes', 'absences' => 'Absences', 'emploi-temps' => 'Emploi du temps', 'annonces' => 'Annonces', 'messages' => 'Messagerie'] as $lien => $titre)
                <li class="nav-item"><a class="nav-link {{ request()->is($lien) ? 'actif' : '' }}" href="{{ url($lien) }}">{{ $titre }}</a></li>
            @endforeach
        </ul>
    </div>
</nav>
<main class="container py-4">
    @if (session('succes'))
        <div class="alert alert-success" role="status">{{ session('succes') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $erreur)
                <p class="mb-1">{{ $erreur }}</p>
            @endforeach
        </div>
    @endif
    @yield('content')
</main>
<footer>Espace Parent — Groupe 8</footer>
<script src="{{ asset('js/espace-parent.js') }}" defer></script>
</body>
</html>
