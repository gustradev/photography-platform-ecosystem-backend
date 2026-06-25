<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBookingMembership
{
    public function handle(Request $request, Closure $next): Response
    {
        $booking = $request->route('booking');

        if (!$booking) {
            abort(404);
        }

        $user = $request->user();

        $isMember = $user->id === $booking->client_id
            || $user->id === $booking->photographer->user_id
            || $user->hasRole('admin');

        if (!$isMember) {
            abort(403);
        }

        return $next($request);
    }
}