<?php

namespace App\Models;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\AttributeValues;
use AuthorizesRequests;
use DB;

class Trade extends Authenticatable
{
  use HasApiTokens, HasFactory, Notifiable;
  public $table = "trade";
  
  protected $fillable = [
    'tradeID',
    'unique_md5',
    'user_id',
    'category_id',
    'subcategory_id',
    'durationId',
    'durationDay',
    'durationHours',
    'durationPercentage',
    'estProfit',
    'tradeAmount',
    'trading_fee',
    'net_profit',
    'request_datetime',
    'start_datetime',
    'end_datetime',
    'return_amount',
    'status',
    'lv1_inviter_id',
    'lv2_inviter_id',
    'lv3_inviter_id',
    'lv4_inviter_id',
    'lv5_inviter_id',
    'lv6_inviter_id',
    'lv7_inviter_id',
    'lv8_inviter_id',
    'lv9_inviter_id',
    'lv10_inviter_id',
    'lv1_commission_percent',
    'lv2_commission_percent',
    'lv3_commission_percent',
    'lv4_commission_percent',
    'lv5_commission_percent',
    'lv6_commission_percent',
    'lv7_commission_percent',
    'lv8_commission_percent',
    'lv9_commission_percent',
    'lv10_commission_percent',
    'lv1_profit_commission',
    'lv2_profit_commission',
    'lv3_profit_commission',
    'lv4_profit_commission',
    'lv5_profit_commission',
    'lv6_profit_commission',
    'lv7_profit_commission',
    'lv8_profit_commission',
    'lv9_profit_commission',
    'lv10_profit_commission',
    'total_profit_commission',
    'commission_calculation_status',
    'commission_distribution_status',
    'commission_calculated_at',
];


}
