<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;

class AbsenceController extends Controller
{
    public function index()
    {
        $parent = ParentModel::find(session('parent_id'));

        $eleves = $parent->eleves()
            ->with('absences.eleve')
            ->get();

        $absences = $eleves->flatMap(function ($eleve) {
            return $eleve->absences;
        });

        return view('absences.index', compact('absences', 'eleves'));
    }
}