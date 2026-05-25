<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckInventoryAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user || !$user->is_active) {
            abort(403, 'Your account is not active.');
        }

        // Update last login time
        if (!$user->last_login_at || $user->last_login_at->diffInMinutes(now()) > 5) {
            $user->update(['last_login_at' => now()]);
        }

        return $next($request);
    }
}
