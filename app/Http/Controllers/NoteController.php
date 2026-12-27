<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;

class NoteController extends Controller
{
    public function index()
    {
        $parent = ParentModel::find(session('parent_id'));

        $eleves = $parent->eleves()
            ->with(['notes.evaluation.affectation.matiere', 'notes.eleve'])
            ->get();

        $notes = $eleves->flatMap(function ($eleve) {
            return $eleve->notes;
        });

        return view('notes.index', compact('notes', 'eleves'));
    }
}