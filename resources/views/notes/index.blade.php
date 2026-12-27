@extends('layouts.parent')
@section('title', 'Notes')
@section('content')
<h1 class="dashboard-title mb-3">Notes</h1>
<div class="row g-3 mb-3">@foreach ($eleves as $eleve)<div class="col-sm-6" data-moyenne="{{ $eleve->id_eleve }}"><section class="dashboard-card">{{ $eleve->prenom }} {{ $eleve->nom }}<span class="d-block">Moyenne générale</span><strong class="d-block fs-4">{{ $eleve->notes->isEmpty() ? 'Pas de moyenne' : $eleve->moyenne().' / 20' }}</strong></section></div>@endforeach</div>
<div class="row g-2 mb-3">
<div class="col-sm-4"><label class="form-label" for="f-eleve">Enfant</label><select id="f-eleve" class="form-select" data-filtre="eleve"><option value="">Tous</option>
@foreach ($eleves as $enfant)
    <option value="{{ $enfant->id_eleve }}">{{ $enfant->prenom }} {{ $enfant->nom }}</option>
@endforeach
</select></div>
<div class="col-sm-4"><label class="form-label" for="f-matiere">Matière</label><select id="f-matiere" class="form-select" data-filtre="matiere"><option value="">Tous</option>@foreach ($notes->map(fn($n) => $n->evaluation->affectation->matiere->nom_matiere)->unique() as $v)<option>{{ $v }}</option>@endforeach</select></div>
<div class="col-sm-4"><label class="form-label" for="f-q">Rechercher</label><input id="f-q" type="search" class="form-control" data-filtre="q"></div>
</div>
<div class="dashboard-card table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Élève</th><th>Matière</th><th>Évaluation</th><th>Date</th><th>Note</th></tr></thead><tbody>
@forelse ($notes->sortByDesc(fn($n) => $n->evaluation->date_evaluation) as $x)
<tr data-item data-eleve="{{ $x->id_eleve }}" data-matiere="{{ $x->evaluation->affectation->matiere->nom_matiere }}">
<td>{{ $x->eleve->prenom }} {{ $x->eleve->nom }}</td><td>{{ $x->evaluation->affectation->matiere->nom_matiere }}</td><td>{{ $x->evaluation->titre }}</td>
<td>{{ \Carbon\Carbon::parse($x->evaluation->date_evaluation)->format('d/m/Y') }}</td><td>{{ $x->valeur }} / {{ $x->evaluation->bareme }}</td></tr>
@empty
<tr><td colspan="5">Aucune note pour le moment.</td></tr>
@endforelse
</tbody></table></div>
<p id="aucun" class="alert alert-info" hidden>Aucun résultat pour ces filtres.</p>
@endsection
