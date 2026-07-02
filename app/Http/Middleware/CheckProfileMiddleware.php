<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckProfileMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (
            Auth::user()->role === 'mahasiswa' &&
            !Auth::user()->mahasiswa->profile_completed &&
            !$request->routeIs('profile.create') &&
            !$request->routeIs('profile.store')
        ) {
            return redirect()->route('profile.create');
        }

        return $next($request);
    }
}
