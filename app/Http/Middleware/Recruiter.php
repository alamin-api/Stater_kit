<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Recruiter
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // User not logged in
        if (! $user) {
            return abort(401, 'Unauthorized');
        }

        // Check active status
        if (! $user->is_active) {
            Auth::logout();
            return abort(403, 'Your account is disabled.');
        }

        // Check Admin role (Spatie)
        if ($user->hasRole('recruiter')) {
            return $next($request);
        }

        // If not admin → logout & block
        Auth::logout();
        return abort(403, 'Access denied');
    }
}
