<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\EscrowAccount;
use Illuminate\Support\Str;

class EscrowService
{
    public function createEscrow(Booking $booking): EscrowAccount
    {
        $platformCommission = $booking->total_price_idr * 0.1;
        $hotelReferralFee = $booking->hotel_referral_id ? $booking->total_price_idr * 0.05 : 0;

        return EscrowAccount::create([
            'escrow_reference' => 'ESC-' . strtoupper(Str::random(8)),
            'booking_id' => $booking->id,
            'client_id' => $booking->client_id,
            'photographer_id' => $booking->photographer_id,
            'total_amount_idr' => $booking->total_price_idr,
            'held_amount_idr' => $booking->total_price_idr,
            'photographer_amount_idr' => $booking->total_price_idr - $platformCommission - $hotelReferralFee,
            'platform_commission_idr' => $platformCommission,
            'hotel_referral_idr' => $hotelReferralFee,
            'status' => 'pending',
            'deposit_due_at' => now()->addDays(3),
        ]);
    }

    public function initiatePayment(EscrowAccount $escrow): void
    {
        $escrow->update([
            'status' => 'held',
            'funds_locked_at' => now(),
        ]);
    }

    public function releasePayment(EscrowAccount $escrow): void
    {
        $escrow->update([
            'status' => 'released',
            'released_at' => now(),
            'release_initiated_at' => now(),
        ]);
    }

    public function refundPayment(EscrowAccount $escrow): void
    {
        $escrow->update([
            'status' => 'refunded',
        ]);
    }

    public function checkForAutoRelease(): void
    {
        EscrowAccount::where('status', 'held')
            ->where('auto_release_enabled', true)
            ->where('release_after_days', '<', now()->subDays(7)->toDateString())
            ->update(['status' => 'released', 'released_at' => now()]);
    }
}