<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiningCycleHistory extends Model
{
    use HasFactory;

    protected $table = 'mining_cycle_history';

    protected $fillable = [
        'user_mining_rental_id',
        'user_id',
        'mining_machine_id',
        'started_at',
        'ends_at',
        'stopped_at',
        'completed_at',
        'planned_duration_seconds',
        'power_per_second',
        'duration_boost_level',
        'power_boost_level',
        'mined_seconds',
        'reward_amount',
        'reward_claimed_at',
        'status',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ends_at' => 'datetime',
        'stopped_at' => 'datetime',
        'completed_at' => 'datetime',
        'reward_claimed_at' => 'datetime',
        'planned_duration_seconds' => 'integer',
        'power_per_second' => 'float',
        'duration_boost_level' => 'integer',
        'power_boost_level' => 'integer',
        'mined_seconds' => 'integer',
        'reward_amount' => 'float',
    ];

    public function rental()
    {
        return $this->belongsTo(UserMiningRental::class, 'user_mining_rental_id');
    }

    public function machine()
    {
        return $this->belongsTo(MiningMachine::class, 'mining_machine_id');
    }
}
