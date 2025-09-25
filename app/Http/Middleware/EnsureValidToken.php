<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Str;

class EnsureValidToken
{
    public function handle($request, Closure $next)
    {
    
        if (auth()->check()) {
            if (!$request->session()->has('access_token')) {
                $request->session()->put('access_token', Str::random(32));
            }
            return $next($request);
        }

        return redirect()->route('login')->with('error', 'Session Expired');
    }
}
