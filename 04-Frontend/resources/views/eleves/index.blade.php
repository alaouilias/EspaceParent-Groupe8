@extends('layouts.parent')
@section('title', 'Mes enfants')
@section('content')
<h1 class="dashboard-title mb-3">Mes enfants</h1>
<div class="row g-2 mb-3">
<div class="col-sm-4"><label class="form-label" for="f-eleve">Enfant</label><select id="f-eleve" class="form-select" data-filtre="eleve"><option value="">Tous</option>
@foreach ($eleves as $enfant)
    <option value="{{ $enfant->id_eleve }}">{{ $enfant->prenom }} {{ $enfant->nom }}</option>
@endforeach
</select></div>
</div>
<div class="row g-3">
@forelse ($eleves as $eleve)
<div class="col-md-6" data-item data-eleve="{{ $eleve->id_eleve }}"><section class="dashboard-card">
<h2 class="h5">{{ $eleve->prenom }} {{ $eleve->nom }}</h2>
<p>Classe : {{ $eleve->classe->nom_classe ?? 'Non définie' }}</p>
<a class="btn btn-primary btn-sm" href="{{ url('/notes').'?eleve='.$eleve->id_eleve }}">Voir les notes</a>
<a class="btn btn-outline-secondary btn-sm" href="{{ url('/absences').'?eleve='.$eleve->id_eleve }}">Voir les absences</a>
</section></div>
@empty
<p>Aucun enfant rattaché à votre compte.</p>
@endforelse
</div>
@endsection
