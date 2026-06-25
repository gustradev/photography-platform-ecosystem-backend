<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Deliverable extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_id',
        'photographer_id',
        'type',
        'files',
        'cloud_url',
        'offline_proof_url',
        'offline_proof_description',
        'notes',
        'delivered_at',
    ];

    protected $casts = [
        'files' => 'array',
        'delivered_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function photographer()
    {
        return $this->belongsTo(PhotographerProfile::class, 'photographer_id');
    }
}
}
