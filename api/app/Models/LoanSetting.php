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

class LoanSetting extends Authenticatable
{
  use HasApiTokens, HasFactory, Notifiable;
  public $table = "loan_settings";
  
  protected $fillable = [
    'name',
    'thumnail_img',
    'value',
    'status',
    'deposit_amount',
    'trade_amount',
    'minimum_referral_level',
    'minimum_referral_level_1',
    'minimum_referral_level_2',
    'minimum_referral_level_3',
    'minimum_referral_level_4',
    'minimum_referral_level_5',
    'minimum_referral_level_6',
    'minimum_referral_level_7',
    'minimum_referral_level_8',
    'minimum_referral_level_9',
    'minimum_referral_level_10',
    'minimum_number_of_mining'
  ];
 
 

}
