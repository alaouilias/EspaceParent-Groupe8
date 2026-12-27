<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|max:255',
        ]);

        $parent = ParentModel::where('email', $data['email'])->first();
        if (!$parent || !Hash::check($data['password'], $parent->mot_de_passe)) {
            return back()->withInput($request->only('email'))->with('erreur', 'Identifiants incorrects.');
        }

        $request->session()->regenerate();
        $request->session()->put('parent_id', $parent->id_parent);

        return redirect('/parents');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
