<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CalendarEntry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'photographer_id',
        'date',
        'slot',
        'status',
        'booking_id',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function photographer()
    {
        return $this->belongsTo(PhotographerProfile::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
}
