@extends('layouts.parent')
@section('title', 'Messages')
@section('content')
<h1 class="dashboard-title">Messagerie</h1>

    <form class="dashboard-card mb-4" method="POST" action="{{ url('/messages') }}">
        @csrf
        <h2 class="h5">Nouveau message</h2>
        <label for="enseignant" class="form-label">Enseignant</label>
        <select name="id_enseignant" id="enseignant" class="form-select mb-3" required>
            <option value="">Sélectionner</option>
            @foreach ($enseignants as $enseignant)
                <option value="{{ $enseignant->id_enseignant }}" @selected(old('id_enseignant') == $enseignant->id_enseignant)>{{ $enseignant->prenom }} {{ $enseignant->nom }}</option>
            @endforeach
        </select>
        <label for="sujet" class="form-label">Sujet</label>
        <input id="sujet" name="sujet" class="form-control mb-3" required maxlength="255" value="{{ old('sujet') }}">
        <label for="contenu" class="form-label">Message</label>
        <textarea id="contenu" name="contenu" class="form-control mb-3" required maxlength="5000" rows="4" data-compteur>{{ old('contenu') }}</textarea>
        <p class="small text-muted" id="compteur" aria-live="polite"></p>
        <button class="btn btn-primary" type="submit">Envoyer</button>
    </form>
<h2 class="h5">Messages envoyés</h2>
<div class="row g-2 mb-3">
<div class="col-sm-4"><label class="form-label" for="f-q">Rechercher</label><input id="f-q" type="search" class="form-control" data-filtre="q"></div>
</div>
@forelse ($messages as $x)
<article class="dashboard-card mb-3" data-item ><h2 class="h5">{{ $x->sujet }}</h2><p class="text-muted small">À {{ $x->enseignant->prenom }} {{ $x->enseignant->nom }}, le {{ \Carbon\Carbon::parse($x->date_envoi)->format('d/m/Y H:i') }}</p><p class="mb-0 texte">{{ $x->contenu }}</p></article>
@empty
<p>Aucun message envoyé.</p>
@endforelse
<p id="aucun" class="alert alert-info" hidden>Aucun résultat pour ces filtres.</p>
@endsection
