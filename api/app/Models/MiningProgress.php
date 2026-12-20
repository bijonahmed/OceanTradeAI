<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiningProgress extends Model
{
    use HasFactory;

    public $table = "mining_progress";

    protected $fillable = [
        'user_id',
        'mining_history_id',
        'mining_category_id',
        'progress_percent',
    ];

    protected $casts = [
        'progress_percent' => 'float',
    ];
}
