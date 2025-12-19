<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BusinessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('business_id') || session('role') !== 'business') {
            return redirect()->route('login')->with('error', 'Please login as business.');
        }

        return $next($request);
    }
}


