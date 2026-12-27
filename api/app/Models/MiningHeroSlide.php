<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiningHeroSlide extends Model
{
    use HasFactory;

    protected $table = 'mining_hero_slides';

    protected $fillable = [
        'badge',
        'title',
        'text',
        'image',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'status'     => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
