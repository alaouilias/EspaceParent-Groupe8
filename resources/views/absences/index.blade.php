@extends('layouts.parent')
@section('title', 'Absences')
@section('content')
<h1 class="dashboard-title mb-3">Absences</h1>
<div class="row g-2 mb-3">
<div class="col-sm-4"><label class="form-label" for="f-eleve">Enfant</label><select id="f-eleve" class="form-select" data-filtre="eleve"><option value="">Tous</option>
@foreach ($eleves as $enfant)
    <option value="{{ $enfant->id_eleve }}">{{ $enfant->prenom }} {{ $enfant->nom }}</option>
@endforeach
</select></div>
<div class="col-sm-4"><label class="form-label" for="f-statut">Statut</label><select id="f-statut" class="form-select" data-filtre="statut"><option value="">Tous</option>@foreach (['Justifiée', 'Non justifiée'] as $v)<option>{{ $v }}</option>@endforeach</select></div>
<div class="col-sm-4"><label class="form-label" for="f-q">Rechercher</label><input id="f-q" type="search" class="form-control" data-filtre="q"></div>
</div>
<div class="dashboard-card table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Élève</th><th>Date</th><th>Motif</th><th>Statut</th></tr></thead><tbody>
@forelse ($absences->sortByDesc("date_absence") as $x)
<tr data-item data-eleve="{{ $x->id_eleve }}" data-statut="{{ $x->justifiee ? 'Justifiée' : 'Non justifiée' }}">
<td>{{ $x->eleve->prenom }} {{ $x->eleve->nom }}</td><td>{{ \Carbon\Carbon::parse($x->date_absence)->format('d/m/Y') }}</td><td>{{ $x->motif ?? 'Non précisé' }}</td>
<td><span class="badge {{ $x->justifiee ? 'text-bg-success' : 'text-bg-danger' }}">{{ $x->justifiee ? 'Justifiée' : 'Non justifiée' }}</span></td></tr>
@empty
<tr><td colspan="4">Aucune absence enregistrée.</td></tr>
@endforelse
</tbody></table></div>
<p id="aucun" class="alert alert-info" hidden>Aucun résultat pour ces filtres.</p>
@endsection
