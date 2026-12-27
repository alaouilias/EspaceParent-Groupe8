<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;
use App\Models\Annonce;

class AnnonceController extends Controller
{
    public function index()
    {
        $parent = ParentModel::find(session('parent_id'));

        $classes = $parent->eleves()->pluck('id_classe');

        $annonces = Annonce::with('classe')
            ->whereIn('id_classe', $classes)
            ->get();

        return view('annonces.index', compact('annonces'));
    }
}