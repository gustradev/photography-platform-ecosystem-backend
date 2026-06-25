<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CoverageArea extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'photographer_id',
        'area_name',
        'zone',
        'extra_fee_idr',
        'latitude',
        'longitude',
        'radius_km',
        'is_active',
        'requires_approval',
    ];

    protected $casts = [
        'extra_fee_idr' => 'decimal:2',
        'latitude' => 'float',
        'longitude' => 'float',
        'is_active' => 'boolean',
        'requires_approval' => 'boolean',
    ];

    public function photographer()
    {
        return $this->belongsTo(PhotographerProfile::class);
    }
}
}
