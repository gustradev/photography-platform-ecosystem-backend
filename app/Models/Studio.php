<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Studio extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'address',
        'logo_url',
        'phone',
        'email',
        'studio_type',
        'total_projects',
        'rating',
        'status',
    ];

    protected $casts = [
        'rating' => 'decimal:2',
        'total_projects' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photographers()
    {
        return $this->belongsToMany(PhotographerProfile::class, 'studio_photographers', 'studio_id', 'photographer_id')
            ->withPivot(['role_in_studio', 'base_salary_idr', 'commission_percentage', 'is_available']);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
}
