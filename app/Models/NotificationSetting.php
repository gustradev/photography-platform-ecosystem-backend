<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NotificationSetting extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'channel_email',
        'channel_whatsapp',
        'channel_inapp',
        'booking_new',
        'booking_accepted',
        'booking_delivered',
        'payment_released',
        'review_received',
        'system_announcement',
    ];

    protected $casts = [
        'channel_email' => 'boolean',
        'channel_whatsapp' => 'boolean',
        'channel_inapp' => 'boolean',
        'booking_new' => 'boolean',
        'booking_accepted' => 'boolean',
        'booking_delivered' => 'boolean',
        'payment_released' => 'boolean',
        'review_received' => 'boolean',
        'system_announcement' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
}
