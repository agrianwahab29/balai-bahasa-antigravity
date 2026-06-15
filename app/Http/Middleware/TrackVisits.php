<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisits
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Simple unique visitor tracking by IP
        \App\Models\Visit::firstOrCreate([
            'ip_address' => $request->ip(),
        ], [
            'user_agent' => $request->userAgent(),
        ]);

        return $next($request);
    }
}
