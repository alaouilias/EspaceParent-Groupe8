@extends('layouts.parent')
@section('title', 'Emploi du temps')
@section('content')
<h1 class="dashboard-title mb-3">Emploi du temps</h1>
@php
$ordre = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
$seances = $seances->sortBy(fn($s) => array_search(mb_strtolower($s->jour_semaine), $ordre).' '.$s->heure_debut);
@endphp
<div class="row g-2 mb-3">
<div class="col-sm-4"><label class="form-label" for="f-classe">Classe</label><select id="f-classe" class="form-select" data-filtre="classe"><option value="">Tous</option>@foreach ($seances->map(fn($s) => $s->affectation->classe->nom_classe)->unique() as $v)<option>{{ $v }}</option>@endforeach</select></div>
</div>
<div class="dashboard-card table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Jour</th><th>Horaire</th><th>Matière</th><th>Enseignant</th><th>Salle</th><th>Classe</th></tr></thead><tbody>
@forelse ($seances as $x)
<tr data-item data-classe="{{ $x->affectation->classe->nom_classe }}"><td>{{ $x->jour_semaine }}</td>
<td>{{ substr($x->heure_debut, 0, 5) }} à {{ substr($x->heure_fin, 0, 5) }}</td><td>{{ $x->affectation->matiere->nom_matiere }}</td>
<td>{{ $x->affectation->enseignant->prenom }} {{ $x->affectation->enseignant->nom }}</td><td>{{ $x->salle }}</td><td>{{ $x->affectation->classe->nom_classe }}</td></tr>
@empty
<tr><td colspan="6">Aucune séance enregistrée.</td></tr>
@endforelse
</tbody></table></div>
<p id="aucun" class="alert alert-info" hidden>Aucun résultat pour ces filtres.</p>
@endsection
