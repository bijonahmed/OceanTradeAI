<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserMiningRental extends Model
{
    use HasFactory;

    protected $table = 'user_mining_rentals';

    protected $fillable = [
        'user_id',
        'mining_machine_id',
        'mining_rental_package_id',
        'legacy_purchase_id',
        'rental_price',
        'duration_days',
        'started_at',
        'expires_at',
        'duration_boost_level',
        'power_boost_level',
        'status',
    ];

    protected $casts = [
        'rental_price' => 'float',
        'duration_days' => 'integer',
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'duration_boost_level' => 'integer',
        'power_boost_level' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function machine()
    {
        return $this->belongsTo(MiningMachine::class, 'mining_machine_id');
    }

    public function package()
    {
        return $this->belongsTo(MiningRentalPackage::class, 'mining_rental_package_id');
    }

    public function boosts()
    {
        return $this->hasMany(UserMiningBoost::class, 'user_mining_rental_id');
    }

    public function boostFor(string $type)
    {
        return $this->hasOne(UserMiningBoost::class, 'user_mining_rental_id')->where('boost_type', $type);
    }

    public function cycles()
    {
        return $this->hasMany(MiningCycleHistory::class, 'user_mining_rental_id');
    }
}
