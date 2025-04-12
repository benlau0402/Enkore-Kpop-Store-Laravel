<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CountVisitors
{
    public function handle(Request $request, Closure $next)
    {
        // Increase the visitor count; you could use a more sophisticated approach here.
        // This example assumes every request to the dashboard counts as a visit.
        Cache::increment('visitors_count', 1);
        
        // If 'visitors_count' doesn't exist, initialize it:
        if (!Cache::has('visitors_count')) {
            Cache::forever('visitors_count', 0);
        }

        return $next($request);
    }
}
