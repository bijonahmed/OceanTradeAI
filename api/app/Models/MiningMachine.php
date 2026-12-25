<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiningMachine extends Model
{
    use HasFactory;

    protected $table = 'mining_machines';

    protected $fillable = [
        'legacy_category_id',
        'name',
        'slug',
        'image',
        'specifications',
        'daily_mining_amount',
        'duration_in_hour',
        'minute',
        'second',
        'minining_amount_per_secnd',
        'mining_value_mention_at_hour',
        'offer_description',
        'status',
        'entry_by',
    ];

    protected $casts = [
        'specifications' => 'array',
        'daily_mining_amount' => 'float',
        'minining_amount_per_secnd' => 'float',
        'mining_value_mention_at_hour' => 'float',
        'duration_in_hour' => 'integer',
        'minute' => 'integer',
        'second' => 'integer',
        'status' => 'integer',
    ];

    public function packages()
    {
        return $this->hasMany(MiningRentalPackage::class, 'mining_machine_id')->orderBy('duration_days');
    }

    public function boostConfigurations()
    {
        return $this->hasMany(MiningBoostConfiguration::class, 'mining_machine_id');
    }

    public function durationBoost()
    {
        return $this->hasOne(MiningBoostConfiguration::class, 'mining_machine_id')->where('type', 'duration');
    }

    public function powerBoost()
    {
        return $this->hasOne(MiningBoostConfiguration::class, 'mining_machine_id')->where('type', 'power');
    }

    public function rentals()
    {
        return $this->hasMany(UserMiningRental::class, 'mining_machine_id');
    }

    public function cycles()
    {
        return $this->hasMany(MiningCycleHistory::class, 'mining_machine_id');
    }
}
