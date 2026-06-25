<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Package;

class BookingService
{
    public function createBooking(array $data): Booking
    {
        $totalPrice = $this->calculateTotal(
            $data['base_price_idr'] ?? 0,
            $data['travel_fee_idr'] ?? 0,
            $data['special_fees_idr'] ?? []
        );

        return Booking::create(array_merge($data, [
            'total_price_idr' => $totalPrice,
        ]));
    }

    public function calculateTotal(int|float $basePrice, int|float $travelFee, array $specialFees = []): float
    {
        $total = $basePrice + $travelFee;

        foreach ($specialFees as $fee) {
            $total += $fee;
        }

        return $total;
    }

    public function checkAvailability(int $photographerId, string $date, ?int $duration = null): bool
    {
        $exists = Booking::where('photographer_id', $photographerId)
            ->where('shoot_date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        return !$exists;
    }
}