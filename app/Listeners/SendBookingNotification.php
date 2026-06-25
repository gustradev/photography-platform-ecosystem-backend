<?php

namespace App\Listeners;

use App\Events\BookingCreated;
use App\Events\BookingResponded;
use App\Jobs\SendBookingNotificationJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendBookingNotificationListener implements ShouldQueue
{
    public function handle(BookingCreated|BookingResponded $event): void
    {
        SendBookingNotificationJob::dispatch($event->booking, $event instanceof BookingResponded ? $event->action : 'created');
    }
}