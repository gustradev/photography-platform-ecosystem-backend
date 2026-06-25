<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\EscrowAccount;
use App\Models\PhotographerProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $stats = [
            'total_partners' => PhotographerProfile::count(),
            'verified_partners' => PhotographerProfile::where('is_verified', true)->count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'total_escrow_held_idr' => EscrowAccount::where('status', 'held')->sum('held_amount_idr'),
            'total_escrow_released_idr' => EscrowAccount::where('status', 'released')->sum('held_amount_idr'),
        ];

        return Inertia::render('Admin/Dashboard', compact('stats'));
    }
}