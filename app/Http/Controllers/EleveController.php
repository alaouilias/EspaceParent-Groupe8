<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;

class EleveController extends Controller
{
    public function index()
    {
        $parent = ParentModel::find(session('parent_id'));

        $eleves = $parent->eleves()->with('classe')->get();

        return view('eleves.index', compact('eleves'));
    }
}