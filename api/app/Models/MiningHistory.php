<?php
namespace App\Models;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use AuthorizesRequests;
use DB;
class MiningHistory extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    public $table = "mining_process_history";
    protected $fillable = [
        'start_time',
        'end_time',
        'duration',
        'user_id',
        'ip',
        'status',
        'mining_category_id',
        'boost_boot_setting_id',
        'entry_by',
        'claimed_at',
        'reward_amount',
    ];

    protected $casts = [
        'claimed_at'    => 'datetime',
        'reward_amount' => 'decimal:8',
    ];
}
