<?php

namespace App\Listeners;

use App\Events\PaymentReceived;
use App\Models\CalendarEntry;
use Illuminate\Contracts\Queue\ShouldQueue;

class BlockCalendarSlot implements ShouldQueue
{
    public function handle(PaymentReceived $event): void
    {
        $booking = $event->booking;

        CalendarEntry::updateOrCreate(
            [
                'photographer_id' => $booking->photographer_id,
                'date' => $booking->shoot_date,
            ],
            [
                'is_booked' => true,
                'booking_id' => $booking->id,
            ]
        );
    }
}