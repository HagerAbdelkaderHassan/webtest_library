<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LibrarianMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->user() && (auth()->user()->role === 'admin' || auth()->user()->role === 'librarian')) {
            return $next($request);
        }
        return redirect('/dashboard')->with('error', 'Access denied.');
    }
}