<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiningUpgradeCost extends Model
{
    use HasFactory;

    protected $table = 'mining_upgrade_costs';

    protected $fillable = [
        'mining_boost_configuration_id',
        'level',
        'token_cost',
    ];

    protected $casts = [
        'level' => 'integer',
        'token_cost' => 'float',
    ];

    public function configuration()
    {
        return $this->belongsTo(MiningBoostConfiguration::class, 'mining_boost_configuration_id');
    }
}
