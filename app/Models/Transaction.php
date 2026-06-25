<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'transaction_uuid',
        'booking_id',
        'user_id',
        'escrow_account_id',
        'type',
        'amount_idr',
        'currency',
        'exchange_rate',
        'payment_method',
        'payment_gateway_ref',
        'payment_status',
        'balance_before_idr',
        'balance_after_idr',
        'description',
        'metadata',
        'initiated_at',
        'completed_at',
        'failed_at',
    ];

    protected $casts = [
        'initiated_at' => 'datetime',
        'completed_at' => 'datetime',
        'failed_at' => 'datetime',
        'metadata' => 'array',
        'amount_idr' => 'decimal:2',
        'exchange_rate' => 'decimal:4',
        'balance_before_idr' => 'decimal:2',
        'balance_after_idr' => 'decimal:2',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function escrow()
    {
        return $this->belongsTo(EscrowAccount::class, 'escrow_account_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
}
