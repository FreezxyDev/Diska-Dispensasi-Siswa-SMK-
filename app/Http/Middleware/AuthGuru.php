<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthGuru
{
    public function handle(Request $request, Closure $next)
    {
        
        if (!Auth::check() || Auth::user()->role !== 'guru') {
            return redirect('/login-guru')->with('error', 'Silakan login sebagai guru.');
        }
        $response = $next($request);

        return $response
            ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');

    }
    
}
