<?php

namespace App\Http\Middleware;

use App\Models\RolePermission;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     * Usage: Route::middleware('permission:meals.create')
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Admin always has full access
        if ($user->role === 'Admin') {
            return $next($request);
        }

        if (!RolePermission::roleHas($user->role, $permission)) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Unauthorized. You do not have permission for this action.'], 403);
            }
            abort(403, 'Unauthorized. You do not have permission for this action.');
        }

        return $next($request);
    }
}
