<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BloggerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // If not logged in, redirect to login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // If not a blogger, deny access
        if (Auth::user()->role !== 'blogger') {
            abort(403, 'Unauthorized: Bloggers only.');
        }

        return $next($request);
    }
}
