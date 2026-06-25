<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsClient
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()->hasRole('client')) {
            abort(403, 'Only clients can access this resource');
        }

        return $next($request);
    }
}