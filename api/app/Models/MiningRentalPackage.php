<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiningRentalPackage extends Model
{
    use HasFactory;

    protected $table = 'mining_rental_packages';

    protected $fillable = [
        'mining_machine_id',
        'legacy_duration_id',
        'package_name',
        'duration_days',
        'price',
        'status',
    ];

    protected $casts = [
        'duration_days' => 'integer',
        'price' => 'float',
        'status' => 'integer',
    ];

    public function machine()
    {
        return $this->belongsTo(MiningMachine::class, 'mining_machine_id');
    }

    public function rentals()
    {
        return $this->hasMany(UserMiningRental::class, 'mining_rental_package_id');
    }
}
