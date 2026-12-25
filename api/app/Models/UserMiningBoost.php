<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserMiningBoost extends Model
{
    use HasFactory;

    protected $table = 'user_mining_boosts';

    protected $fillable = [
        'user_mining_rental_id',
        'boost_type',
        'level',
        'total_spent_tokens',
    ];

    protected $casts = [
        'level' => 'integer',
        'total_spent_tokens' => 'float',
    ];

    public function rental()
    {
        return $this->belongsTo(UserMiningRental::class, 'user_mining_rental_id');
    }
}
