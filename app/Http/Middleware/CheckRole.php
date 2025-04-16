<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (Auth::check() && !in_array(Auth::user()->role, $roles)) {
            return redirect()->route('homepage'); // Redirect if the role doesn't match
        }

        return $next($request);
    }
}