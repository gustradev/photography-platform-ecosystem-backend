<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->id === $booking->client_id
            || $user->id === $booking->photographer->user_id
            || $user->hasRole('admin');
    }

    public function respond(User $user, Booking $booking): bool
    {
        return $user->id === $booking->photographer->user_id;
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $user->id === $booking->client_id
            || $user->id === $booking->photographer->user_id
            || $user->hasRole('admin');
    }

    public function deliver(User $user, Booking $booking): bool
    {
        return $user->id === $booking->photographer->user_id;
    }

    public function review(User $user, Booking $booking): bool
    {
        return $user->id === $booking->client_id;
    }
}