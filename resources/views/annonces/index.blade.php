@extends('layouts.parent')
@section('title', 'Annonces')
@section('content')
<h1 class="dashboard-title mb-3">Annonces</h1>
<div class="row g-2 mb-3">
<div class="col-sm-4"><label class="form-label" for="f-classe">Classe</label><select id="f-classe" class="form-select" data-filtre="classe"><option value="">Tous</option>@foreach ($annonces->map(fn($a) => $a->classe->nom_classe)->unique() as $v)<option>{{ $v }}</option>@endforeach</select></div>
<div class="col-sm-4"><label class="form-label" for="f-q">Rechercher</label><input id="f-q" type="search" class="form-control" data-filtre="q"></div>
</div>
@forelse ($annonces->sortByDesc("date_publication") as $x)
<article class="dashboard-card mb-3" data-item data-classe="{{ $x->classe->nom_classe }}"><h2 class="h5">{{ $x->titre }}</h2><p class="text-muted small">{{ $x->classe->nom_classe }}, le {{ \Carbon\Carbon::parse($x->date_publication)->format('d/m/Y') }}</p><p class="mb-0 texte">{{ $x->contenu }}</p></article>
@empty
<p>Aucune annonce.</p>
@endforelse
<p id="aucun" class="alert alert-info" hidden>Aucun résultat pour ces filtres.</p>
@endsection
