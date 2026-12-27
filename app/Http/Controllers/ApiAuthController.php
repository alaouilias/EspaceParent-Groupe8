<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApiAuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|max:255',
        ]);

        $parent = ParentModel::where('email', $data['email'])->first();

        if (!$parent || !Hash::check($data['password'], $parent->mot_de_passe)) {
            return response()->json(['message' => 'Identifiants incorrects.'], 401);
        }

        // Sanctum conserve le hachage du jeton en base de données.
        $token = $parent->createToken('espace-parent', ['*'], now()->addDay());

        return response()->json([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_in' => 86400,
            'parent' => $parent,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
