<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Package extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'photographer_id',
        'name',
        'slug',
        'description',
        'highlights',
        'price_idr',
        'price_usd',
        'is_negotiable',
        'min_price_idr',
        'duration_hours',
        'duration_display',
        'includes',
        'exclusions',
        'is_bestseller',
        'is_featured',
        'display_order',
        'is_active',
        'cover_image_url',
        'gallery_images',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'highlights' => 'array',
        'includes' => 'array',
        'exclusions' => 'array',
        'gallery_images' => 'array',
        'price_idr' => 'decimal:2',
        'price_usd' => 'decimal:2',
        'is_negotiable' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'duration_hours' => 'integer',
    ];

    public function photographer()
    {
        return $this->belongsTo(PhotographerProfile::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
}
