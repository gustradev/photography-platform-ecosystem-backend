<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HotelReferralPayout extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'hotel_referral_id',
        'booking_id',
        'amount_idr',
        'status',
        'payout_method',
        'payout_reference',
        'notes',
        'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'amount_idr' => 'decimal:2',
    ];

    public function hotelReferral()
    {
        return $this->belongsTo(HotelReferral::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
}
