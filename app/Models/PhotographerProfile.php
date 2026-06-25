<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PhotographerProfile extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'studio_name',
        'years_of_experience',
        'specialties',
        'equipment',
        'base_location',
        'latitude',
        'longitude',
        'base_price_idr',
        'is_verified',
        'verification_notes',
        'verified_by',
        'is_available_for_booking',
        'vacation_mode',
        'blocked_dates',
        'stripe_account_id',
        'stripe_charges_enabled',
        'stripe_payouts_enabled',
    ];

    protected $casts = [
        'specialties' => 'array',
        'equipment' => 'array',
        'blocked_dates' => 'array',
        'base_price_idr' => 'decimal:2',
        'latitude' => 'float',
        'longitude' => 'float',
        'is_verified' => 'boolean',
        'stripe_charges_enabled' => 'boolean',
        'stripe_payouts_enabled' => 'boolean',
        'is_available_for_booking' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    public function calendarEntries()
    {
        return $this->hasMany(CalendarEntry::class);
    }

    public function coverageAreas()
    {
        return $this->hasMany(CoverageArea::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'photographer_id');
    }

    public function studioPhotographers()
    {
        return $this->hasMany(StudioPhotographer::class);
    }

    public function studio()
    {
        return $this->belongsToMany(Studio::class, 'studio_photographers', 'photographer_id', 'studio_id')
            ->withPivot(['role_in_studio', 'base_salary_idr', 'commission_percentage', 'is_available']);
    }
}
}
