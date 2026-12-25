<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiningBoostLevel extends Model
{
    use HasFactory;

    protected $table = 'mining_boost_levels';

    protected $fillable = [
        'mining_boost_configuration_id',
        'level',
        'percentage',
        'status',
    ];

    protected $casts = [
        'level' => 'integer',
        'percentage' => 'float',
        'status' => 'integer',
    ];

    public function configuration()
    {
        return $this->belongsTo(MiningBoostConfiguration::class, 'mining_boost_configuration_id');
    }
}
