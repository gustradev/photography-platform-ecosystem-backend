<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_reference',
        'client_id',
        'photographer_id',
        'studio_id',
        'assigned_photographer_id',
        'shoot_location',
        'latitude',
        'longitude',
        'accommodation_hotel',
        'shoot_date',
        'shoot_time_start',
        'shoot_time_end',
        'time_display',
        'duration_hours',
        'event_type',
        'event_type_other',
        'notes',
        'package_id',
        'selected_package_name',
        'base_price_idr',
        'travel_fee_idr',
        'special_fees_idr',
        'total_price_idr',
        'currency_agreed',
        'exchange_rate_idr',
        'price_mode',
        'custom_budget_offer_idr',
        'client_initial_offer_idr',
        'photographer_counter_offer_idr',
        'status',
        'cancellation_reason',
        'cancelled_at',
        'cancelled_by',
        'cancellation_policy',
        'negotiation_rounds',
        'negotiation_history',
        'final_agreed_price_idr',
        'offer_expires_at',
        'source',
        'hotel_referral_id',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'shoot_date' => 'date',
        'cancelled_at' => 'datetime',
        'offer_expires_at' => 'datetime',
        'negotiation_history' => 'array',
        'special_fees_idr' => 'array',
        'latitude' => 'float',
        'longitude' => 'float',
        'base_price_idr' => 'decimal:2',
        'travel_fee_idr' => 'decimal:2',
        'total_price_idr' => 'decimal:2',
        'exchange_rate_idr' => 'decimal:4',
        'final_agreed_price_idr' => 'decimal:2',
        'custom_budget_offer_idr' => 'decimal:2',
        'client_initial_offer_idr' => 'decimal:2',
        'photographer_counter_offer_idr' => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function photographer()
    {
        return $this->belongsTo(PhotographerProfile::class, 'photographer_id');
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    public function assignedPhotographer()
    {
        return $this->belongsTo(PhotographerProfile::class, 'assigned_photographer_id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function negotiations()
    {
        return $this->hasMany(BookingNegotiation::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function escrow()
    {
        return $this->hasOne(EscrowAccount::class);
    }

    public function deliverables()
    {
        return $this->hasMany(Deliverable::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function hotelReferral()
    {
        return $this->belongsTo(HotelReferral::class);
    }

    public function latestOffer(): ?BookingNegotiation
    {
        return $this->negotiations()->latest()->first();
    }
}
