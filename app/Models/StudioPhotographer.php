<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudioPhotographer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'studio_id',
        'photographer_id',
        'role_in_studio',
        'base_salary_idr',
        'commission_percentage',
        'is_available',
    ];

    protected $casts = [
        'base_salary_idr' => 'decimal:2',
        'commission_percentage' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    public function photographer()
    {
        return $this->belongsTo(PhotographerProfile::class);
    }
}
}
