<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EscrowAccount extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'escrow_reference',
        'booking_id',
        'client_id',
        'photographer_id',
        'total_amount_idr',
        'held_amount_idr',
        'photographer_amount_idr',
        'platform_commission_idr',
        'hotel_referral_idr',
        'status',
        'deposit_due_at',
        'funds_locked_at',
        'release_initiated_at',
        'released_at',
        'dispute_opened_at',
        'payment_due_at',
        'auto_cancel_at',
        'release_after_days',
        'auto_release_enabled',
        'payment_gateway_txn_id',
        'payout_gateway_txn_id',
        'notes',
    ];

    protected $casts = [
        'deposit_due_at' => 'datetime',
        'funds_locked_at' => 'datetime',
        'release_initiated_at' => 'datetime',
        'released_at' => 'datetime',
        'dispute_opened_at' => 'datetime',
        'payment_due_at' => 'datetime',
        'auto_cancel_at' => 'datetime',
        'total_amount_idr' => 'decimal:2',
        'held_amount_idr' => 'decimal:2',
        'photographer_amount_idr' => 'decimal:2',
        'platform_commission_idr' => 'decimal:2',
        'hotel_referral_idr' => 'decimal:2',
        'auto_release_enabled' => 'boolean',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'escrow_account_id');
    }
}
}
