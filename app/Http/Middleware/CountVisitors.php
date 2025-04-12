<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CountVisitors
{
    public function handle(Request $request, Closure $next)
    {
        // Initialize the visitors count if not already set.
        if (!Cache::has('visitors_count')) {
            Cache::forever('visitors_count', 0);
        }
        
        // Check if the visitor has already been counted during this session.
        if (!$request->session()->has('visited_homepage')) {
            // Mark this session as visited for the homepage.
            $request->session()->put('visited_homepage', true);
            // Increment the visitors_count by 1.
            Cache::increment('visitors_count', 1);
        }

        // Check if the visitor has already been counted during this session.
        if (!$request->session()->has('visited_homepage')) {
            // Mark this session as visited for the homepage.
            $request->session()->put('visited_homepage', true);
            // Increment the visitors_count by 1.
            Cache::increment('visitors_count', 1);
        }

        return $next($request);
    }
}
