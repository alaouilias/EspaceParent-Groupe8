<?php

namespace App\Http\Middleware;

use App\Models\ParentModel;
use Closure;
use Illuminate\Http\Request;

class VerifierParent
{
    public function handle(Request $request, Closure $next)
    {
        $id = $request->session()->get('parent_id');

        if (!$id || !ParentModel::whereKey($id)->exists()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/login');
        }

        return $next($request);
    }
}
