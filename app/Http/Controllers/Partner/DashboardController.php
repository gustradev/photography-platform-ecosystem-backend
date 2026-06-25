<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\EscrowAccount;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $partner = $request->user()->photographerProfile;

        $stats = [
            'pending_bookings' => Booking::where('photographer_id', $partner->id)
                ->where('status', 'pending')
                ->count(),
            'confirmed_bookings' => Booking::where('photographer_id', $partner->id)
                ->where('status', 'confirmed')
                ->count(),
            'total_earnings_idr' => EscrowAccount::where('photographer_id', $partner->id)
                ->where('status', 'released')
                ->sum('photographer_amount_idr'),
            'pending_earnings_idr' => EscrowAccount::where('photographer_id', $partner->id)
                ->whereIn('status', ['held', 'pending'])
                ->sum('photographer_amount_idr'),
            'unread_messages' => Booking::where('photographer_id', $partner->id)
                ->withCount(['messages' => function ($query) {
                    $query->where('is_read', false);
                }])
                ->get()
                ->sum('messages_count'),
        ];

        return Inertia::render('Partner/Dashboard', compact('stats'));
    }
}