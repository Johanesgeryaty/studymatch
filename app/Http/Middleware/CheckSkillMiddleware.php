<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckSkillMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if(!Auth::check()){
            return redirect()->route('login');
        }

        if(
            Auth::user()->role == 'mahasiswa'
            &&
            Auth::user()->skills()->count() == 0
            &&
            !$request->routeIs('skill.create')
            &&
            !$request->routeIs('skill.store')
        ){

            return redirect()->route('skill.create');

        }

        return $next($request);
    }
}
