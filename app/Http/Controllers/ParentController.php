<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;

class ParentController extends Controller
{
    public function index()
    {
        $parents = ParentModel::where(
            'id_parent',
            session('parent_id')
        )->get();

        return view('parents.index', compact('parents'));
    }
}