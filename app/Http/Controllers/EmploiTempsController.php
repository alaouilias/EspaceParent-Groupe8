<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;
use App\Models\EmploiTemps;

class EmploiTempsController extends Controller
{
    public function index()
    {
        $parent = ParentModel::find(session('parent_id'));

        $eleves = $parent->eleves()->get();

        $classes = $eleves->pluck('id_classe');

        $seances = EmploiTemps::with(['affectation.matiere', 'affectation.enseignant', 'affectation.classe'])
            ->whereHas('affectation', function ($query) use ($classes) {
                $query->whereIn('id_classe', $classes);
            })
            ->get();

        return view('emploi_temps.index', compact('seances'));
    }
}
