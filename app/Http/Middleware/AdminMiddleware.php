<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // If not logged in
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Check if the logged-in user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized: Admins only.');
        }

        return $next($request);
    }
}
