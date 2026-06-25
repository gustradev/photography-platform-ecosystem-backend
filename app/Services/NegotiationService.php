<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingNegotiation;
use Illuminate\Support\Facades\DB;

class NegotiationService
{
    public function acceptOffer(Booking $booking, int $userId, ?string $message = null): void
    {
        DB::transaction(function () use ($booking, $userId, $message) {
            $booking->update([
                'status' => 'confirmed',
                'final_agreed_price_idr' => $booking->latestOffer()->price_offered_idr ?? $booking->base_price_idr,
            ]);

            BookingNegotiation::create([
                'booking_id' => $booking->id,
                'actor_id' => $userId,
                'actor_type' => 'partner',
                'action' => 'accepted',
                'price_offered_idr' => $booking->final_agreed_price_idr,
                'message' => $message,
            ]);
        });
    }

    public function counterOffer(Booking $booking, int $userId, float $price, ?string $message = null): void
    {
        DB::transaction(function () use ($booking, $userId, $price, $message) {
            $booking->update([
                'status' => 'countered',
                'photographer_counter_offer_idr' => $price,
            ]);

            BookingNegotiation::create([
                'booking_id' => $booking->id,
                'actor_id' => $userId,
                'actor_type' => 'partner',
                'action' => 'countered',
                'price_offered_idr' => $price,
                'message' => $message,
            ]);
        });
    }

    public function rejectOffer(Booking $booking, int $userId, ?string $message = null): void
    {
        DB::transaction(function () use ($booking, $userId, $message) {
            $booking->update([
                'status' => 'rejected',
            ]);

            BookingNegotiation::create([
                'booking_id' => $booking->id,
                'actor_id' => $userId,
                'actor_type' => 'partner',
                'action' => 'rejected',
                'message' => $message,
            ]);
        });
    }
}