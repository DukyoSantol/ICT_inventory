<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckMustChangePassword
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->must_change_password || $user->must_change_username) {
                if (!$request->routeIs('auth.change-credentials') &&
                    !$request->routeIs('auth.update-credentials') &&
                    !$request->routeIs('logout')) {
                    return redirect()->route('auth.change-credentials')
                        ->with('warning', 'Please change your username and password before continuing.');
                }
            }
        }

        return $next($request);
    }
}
