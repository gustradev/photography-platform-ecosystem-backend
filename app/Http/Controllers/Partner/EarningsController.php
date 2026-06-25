<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\EscrowAccount;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EarningsController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $partner = $request->user()->photographerProfile;

        $earnings = EscrowAccount::where('photographer_id', $partner->id)
            ->with('booking.client')
            ->orderBy('created_at', 'desc')
            ->get();

        $summary = [
            'total_earnings_idr' => $earnings->where('status', 'released')->sum('photographer_amount_idr'),
            'pending_payout_idr' => $earnings->whereIn('status', ['held', 'pending'])->sum('photographer_amount_idr'),
            'available_for_withdrawal_idr' => $earnings->where('status', 'held')->sum('photographer_amount_idr'),
            'this_month_idr' => $earnings->where('status', 'released')
                ->whereMonth('released_at', now()->month)
                ->sum('photographer_amount_idr'),
        ];

        return Inertia::render('Partner/Earnings', compact('earnings', 'summary'));
    }
}