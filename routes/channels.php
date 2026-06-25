<?php

use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('booking.{id}', function (User $user, $id) {
    $booking = Booking::find($id);

    return $user->id === $booking->client_id
        || $user->id === optional($booking->photographer)->user_id
        || $user->hasRole('admin');
});

Broadcast::channel('user.{id}', function (User $user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('admin.notifications', function (User $user) {
    return $user->hasRole('admin');
});