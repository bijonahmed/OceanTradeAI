<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * affiliate_setup — one row per affiliate level shown on the dashboard.
 *
 * Columns: level (tree depth), name (card label),
 * trade_profit_comission (value in the card badge), status (1 = visible).
 */
class AffiliateSetup extends Model
{
    use HasFactory;

    public $table = "affiliate_setup";

    protected $fillable = [
        'level',
        'name',
        'trade_profit_comission',
        'status',
    ];

    /**
     * Levels walked when the table has no active rows (pre-migration state),
     * so older consumers of level data keep working unchanged.
     */
    public const FALLBACK_MAX_LEVEL = 10;

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Deepest active level = how far the referral tree has to be walked.
     */
    public static function maxActiveLevel(): int
    {
        $max = static::query()->active()->max('level');

        return $max ? (int) $max : self::FALLBACK_MAX_LEVEL;
    }
}
