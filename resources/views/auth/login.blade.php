<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Espace Parent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/espace-parent.css') }}" rel="stylesheet">
</head>
<body class="login-page">
<main class="login-card">
    <div class="text-center mb-4">
        <h1 class="h2">Espace Parent</h1>
        <p class="text-muted">Connectez-vous à votre compte.</p>
    </div>
    @if (session('erreur'))
        <div class="alert alert-danger" role="alert">{{ session('erreur') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Adresse e-mail</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" name="password" id="password" autocomplete="current-password" class="form-control" required>
        </div>
        <div class="form-check mb-4">
            <input type="checkbox" id="afficher-mot-de-passe" class="form-check-input">
            <label for="afficher-mot-de-passe" class="form-check-label">Afficher le mot de passe</label>
        </div>
        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
    </form>
</main>
<script src="{{ asset('js/espace-parent.js') }}" defer></script>
</body>
</html>
