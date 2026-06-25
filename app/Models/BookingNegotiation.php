<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookingNegotiation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_id',
        'actor_type',
        'actor_id',
        'action',
        'offered_price_idr',
        'price_idr',
        'duration_offer',
        'location_offer',
        'delivery_offer',
        'message',
        'internal_notes',
        'terms_changed',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
        'delivery_offer' => 'array',
        'terms_changed' => 'array',
        'offered_price_idr' => 'decimal:2',
        'price_idr' => 'decimal:2',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
}
