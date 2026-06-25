<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function index(Request $request): Response
    {
        $bookings = Booking::with(['client', 'photographer.user', 'escrow'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return Inertia::render('Admin/Bookings/Index', compact('bookings'));
    }

    public function show(Booking $booking): Response
    {
        $booking->load(['client', 'photographer.user', 'negotiations', 'messages', 'escrow']);

        return Inertia::render('Admin/Bookings/Show', compact('booking'));
    }

    public function cancel(Booking $booking): \Illuminate\Http\JsonResponse
    {
        $booking->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancelled_by' => request()->user()->id,
        ]);

        return response()->json(['success' => true]);
    }
}