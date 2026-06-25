<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_id',
        'sender_id',
        'sender_type',
        'content',
        'attachment_urls',
        'content_scanned',
        'scan_result',
        'contains_pii',
        'contains_external_ref',
        'is_read',
        'is_deleted',
        'is_system_message',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'attachment_urls' => 'array',
        'scan_result' => 'array',
        'read_at' => 'datetime',
        'content_scanned' => 'boolean',
        'contains_pii' => 'boolean',
        'contains_external_ref' => 'boolean',
        'is_read' => 'boolean',
        'is_deleted' => 'boolean',
        'is_system_message' => 'boolean',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
}
