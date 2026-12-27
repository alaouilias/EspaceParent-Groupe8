<?php

namespace App\Http\Middleware;

use App\Models\ParentModel;
use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class VerifierParentApi
{
    public function handle(Request $request, Closure $next)
    {
        $parent = $request->user();

        // Seuls les comptes de la table parent sont autorisés.
        if (!$parent instanceof ParentModel) {
            return response()->json(['message' => 'Accès réservé aux parents.'], 403);
        }

        // Cette API fonctionne uniquement avec un jeton Bearer.
        if (!$parent->currentAccessToken() instanceof PersonalAccessToken) {
            return response()->json(['message' => 'Jeton requis.'], 401);
        }

        return $next($request);
    }
}
