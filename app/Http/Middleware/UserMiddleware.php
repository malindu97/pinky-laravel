<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('user_id') || session('role') !== 'user') {
            return redirect()->route('login')->with('error', 'Please login as user.');
        }

        return $next($request);
    }
}


