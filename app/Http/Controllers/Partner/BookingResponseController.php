<?php

namespace App\Http\Controllers\Partner;

use App\Events\BookingResponded;
use App\Events\AgreementReached;
use App\Http\Controllers\Controller;
use App\Http\Requests\Partner\RespondToBookingRequest;
use App\Models\Booking;
use App\Models\BookingNegotiation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class BookingResponseController extends Controller
{
    public function accept(RespondToBookingRequest $request, Booking $booking): RedirectResponse
    {
        if ($booking->photographer_id !== $request->user()->photographerProfile->id) {
            abort(403);
        }

        DB::transaction(function () use ($booking, $request) {
            $booking->update([
                'status' => 'confirmed',
                'final_agreed_price_idr' => $booking->client_initial_offer_idr ?? $booking->base_price_idr,
                'negotiation_rounds' => ($booking->negotiation_rounds ?? 0) + 1,
            ]);

            BookingNegotiation::create([
                'booking_id' => $booking->id,
                'actor_id' => $request->user()->id,
                'actor_type' => 'partner',
                'action' => 'accepted',
                'price_offered_idr' => $booking->final_agreed_price_idr,
                'message' => $request->message,
            ]);

            event(new BookingResponded($booking, 'accepted'));
            event(new AgreementReached($booking));
        });

        return back()->with('success', 'Booking accepted successfully');
    }

    public function counter(RespondToBookingRequest $request, Booking $booking): RedirectResponse
    {
        if ($booking->photographer_id !== $request->user()->photographerProfile->id) {
            abort(403);
        }

        DB::transaction(function () use ($booking, $request) {
            $booking->update([
                'status' => 'countered',
                'photographer_counter_offer_idr' => $request->price,
                'negotiation_rounds' => ($booking->negotiation_rounds ?? 0) + 1,
            ]);

            BookingNegotiation::create([
                'booking_id' => $booking->id,
                'actor_id' => $request->user()->id,
                'actor_type' => 'partner',
                'action' => 'countered',
                'price_offered_idr' => $request->price,
                'message' => $request->message,
            ]);

            event(new BookingResponded($booking, 'countered'));
        });

        return back()->with('success', 'Counter offer sent');
    }

    public function reject(RespondToBookingRequest $request, Booking $booking): RedirectResponse
    {
        if ($booking->photographer_id !== $request->user()->photographerProfile->id) {
            abort(403);
        }

        DB::transaction(function () use ($booking, $request) {
            $booking->update([
                'status' => 'rejected',
                'negotiation_rounds' => ($booking->negotiation_rounds ?? 0) + 1,
            ]);

            BookingNegotiation::create([
                'booking_id' => $booking->id,
                'actor_id' => $request->user()->id,
                'actor_type' => 'partner',
                'action' => 'rejected',
                'message' => $request->message,
            ]);

            event(new BookingResponded($booking, 'rejected'));
        });

        return back()->with('success', 'Booking rejected');
    }
}