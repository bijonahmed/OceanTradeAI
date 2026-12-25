<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiningBoostConfiguration extends Model
{
    use HasFactory;

    protected $table = 'mining_boost_configurations';

    protected $fillable = [
        'mining_machine_id',
        'type',
        'base_percentage',
        'max_level',
        'base_value',
        'status',
    ];

    protected $casts = [
        'base_percentage' => 'float',
        'max_level' => 'integer',
        'base_value' => 'float',
        'status' => 'integer',
    ];

    public function machine()
    {
        return $this->belongsTo(MiningMachine::class, 'mining_machine_id');
    }

    public function levels()
    {
        return $this->hasMany(MiningBoostLevel::class, 'mining_boost_configuration_id')->orderBy('level');
    }

    public function upgradeCosts()
    {
        return $this->hasMany(MiningUpgradeCost::class, 'mining_boost_configuration_id')->orderBy('level');
    }
}
