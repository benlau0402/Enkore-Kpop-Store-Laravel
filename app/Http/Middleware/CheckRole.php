<?php
// filepath: d:\Utar\Degree\Year_3\s2\AW\a\kpop\AWAD_ASGM\app\Http\Middleware\CheckRole.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle($request, Closure $next, $role)
    {
        if (Auth::check() && Auth::user()->role !== $role) {
            return redirect()->route('homepage'); // Redirect if the role doesn't match
        }

        return $next($request);
    }
}