<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HotelReferral extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'hotel_name',
        'address',
        'contact_person',
        'phone',
        'email',
        'npwp',
        'bank_name',
        'bank_account_number',
        'bank_account_name',
        'unique_referral_code',
        'commission_rate',
        'status',
        'total_referrals',
        'total_payout',
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'total_referrals' => 'integer',
        'total_payout' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function payouts()
    {
        return $this->hasMany(HotelReferralPayout::class);
    }
}
}
