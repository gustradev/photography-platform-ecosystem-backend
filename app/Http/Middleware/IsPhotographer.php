<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsPhotographer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()->hasRole('partner') || !$request->user()->photographerProfile) {
            abort(403, 'Only photographers can access this resource');
        }

        return $next($request);
    }
}