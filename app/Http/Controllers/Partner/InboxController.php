<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InboxController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $partner = $request->user()->photographerProfile;

        $bookings = Booking::where('photographer_id', $partner->id)
            ->with(['client', 'negotiations', 'messages' => function ($query) {
                $query->latest()->limit(5);
            }])
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Partner/Inbox', compact('bookings'));
    }
}