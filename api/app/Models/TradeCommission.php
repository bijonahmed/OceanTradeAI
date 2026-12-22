<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Per-level profit commission ledger row for a trade.
 * status: 0 = pending, 1 = distributed (credited to inviter wallet).
 */
class TradeCommission extends Model
{
    public $table = "trade_commission";

    protected $fillable = [
        'trade_id',
        'user_id',
        'inviter_id',
        'level',
        'commission_percent',
        'profit_amount',
        'profit_commission',
        'status',
        'calculated_at',
        'distributed_at',
    ];

    protected $casts = [
        'commission_percent' => 'float',
        'profit_amount'      => 'float',
        'profit_commission'  => 'float',
        'status'             => 'integer',
        'calculated_at'      => 'datetime',
        'distributed_at'     => 'datetime',
    ];

    public function trade()
    {
        return $this->belongsTo(Trade::class, 'trade_id');
    }

    public function inviter()
    {
        return $this->belongsTo(User::class, 'inviter_id');
    }
}
