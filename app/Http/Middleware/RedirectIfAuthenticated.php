<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
   public function handle(Request $request, Closure $next, string ...$guards): Response
{
    foreach ($guards as $guard) {
        if (Auth::guard($guard)->check()) {

            // ❗ TAMBAHAN PENTING
            if ($request->routeIs('login')) {
                return $next($request);
            }

            $user = Auth::user();

            if ($user->role === 'perpus') {
                return redirect()->route('perpus.dashboard');
            }

            if ($user->role === 'user') {
                return redirect()->route('dashboard');
            }

            return redirect('/');
        }
    }

    return $next($request);
}

}