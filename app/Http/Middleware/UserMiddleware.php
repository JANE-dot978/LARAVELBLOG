<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         // Ensure user is logged in and role is 'user'
        if (!auth()->check() || auth()->user()->role !== 'user') {
            abort(403, 'Unauthorized - Users only.');
        }
        return $next($request);
    }
}
