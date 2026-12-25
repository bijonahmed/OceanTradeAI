<?php

namespace App\Http\Controllers\Mining;

use Illuminate\Routing\Middleware\ThrottleRequests;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Validator;
use Helper;
use App\Models\User;
use App\Models\Categorys;
use App\Category;
use App\Models\AttributeValues;
use App\Models\Attribute;
use App\Models\BoostMiningSetting;
use App\Models\BotSetting;
use App\Models\Deposit;
use App\Models\MiningCategory;
use App\Models\MiningCategoryDuration;
use App\Models\MiningMachine;
use App\Models\UserMiningRental;
use App\Models\MiningHistory;
use App\Models\MiningProgress;
use App\Models\MiningServicesBuyHistory;
use App\Models\Mystore;
use App\Models\PostCategory;
use App\Models\SubAttribute;
use App\Models\ProductAttributes;
use App\Models\ProductAttributeValue;
use App\Models\Product;
use App\Models\TransactionHistory;
use App\Models\UserBotHistory;
use App\Models\UserMiningHistory;
use App\Models\UserMiningLog;
use Illuminate\Support\Str;
use App\Rules\MatchOldPassword;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\JsonResponse;
use DB;

class MiningController extends Controller
{
    protected $userid;
    public function __construct()
    {
        $this->middleware('auth:api');
        $id = auth('api')->user();
        if (!empty($id)) {
            $user = User::find($id->id);
            $this->userid = $user->id;
        }
    }


    public function updateBot(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name'                => 'required',
            'mining_categogy_id'  => 'required',
            'level_cost'          => 'required|integer',
            'total_seconds'       => 'required|integer',
            'hours'               => 'required',
            'status'              => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = array(
            'name'                       => $request->name,
            'mining_categogy_id'         => $request->mining_categogy_id,
            'level_cost'                 => $request->level_cost,
            'total_seconds'              => $request->total_seconds,
            'hours'                      => $request->hours,
            'status'                     => $request->status,
        );
        $resdata['id']                    = BotSetting::where('id', $request->id)->update($data);
        return response()->json($resdata);
    }


    public function updateBotMining(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name'                 => 'required',
            'mining_categogy_id'  => 'required',
            'level_cost'          => 'required|integer',
            'mining_per_seconds'  => 'required|integer',
            'sort'                => 'required',
            'status'              => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }


        $data = array(
            'name'                       => $request->name,
            'mining_categogy_id'         => $request->mining_categogy_id,
            'level_cost'                 => $request->level_cost,
            'mining_per_seconds'         => $request->mining_per_seconds,
            'sort'                       => $request->sort,
            'status'                     => $request->status,
        );
        $resdata['id']                   =  BoostMiningSetting::where('id', $request->id)->update($data);
        return response()->json($resdata);
    }



    public function insertBot(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name'                => 'required',
            'mining_categogy_id'  => 'required',
            'level_cost'          => 'required|integer',
            'total_seconds'       => 'required|integer',
            'hours'               => 'required',
            'status'              => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check if a category with the same name already exists
        $existingName = BotSetting::where('name', $request->input('name'))->first();
        if ($existingName) {
            return response()->json(['errors_name' => 'Name already exists'], 422);
        }
        $data = array(
            'name'                       => $request->name,
            'mining_categogy_id'         => $request->mining_categogy_id,
            'level_cost'                 => $request->level_cost,
            'total_seconds'              => $request->total_seconds,
            'hours'                      => $request->hours,
            'status'                     => $request->status,
        );
        $resdata['id']                    = BotSetting::insertGetId($data);
        return response()->json($resdata);
    }

    public function insertBotMining(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'                       => 'required',
            'mining_categogy_id'  => 'required',
            'level_cost'          => 'required|integer',
            'mining_per_seconds'  => 'required|integer',
            'sort'                => 'required',
            'status'              => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check if a category with the same name already exists
        $existingCategory = BoostMiningSetting::where('name', $request->input('name'))->first();
        if ($existingCategory) {
            return response()->json(['errors_name' => 'Name already exists'], 422);
        }
        $data = array(
            'name'                       => $request->name,
            'mining_categogy_id'         => $request->mining_categogy_id,
            'level_cost'                 => $request->level_cost,
            'mining_per_seconds'         => $request->mining_per_seconds,
            'sort'                       => $request->sort,
            'status'                     => $request->status,
        );
        $resdata['id']                    = BoostMiningSetting::insertGetId($data);
        return response()->json($resdata);
    }


    public function allMniningCategorys()
    {

        $allCategories = MiningCategory::where('status', 1)->get();
        $response = [
            'categories'  => $allCategories,
        ];
        return response()->json($response, 200);
    }

    public function timerUpdate(Request $request)
    {

        $mining_category_id = $request->id;
        $miningLastRecor    = UserMiningHistory::where('mining_category_id', $mining_category_id)->where('user_id', $this->userid)->orderBy('id', 'desc')->first();
        $response = [
            'message' => 'success',
            'id'                    => !empty($miningLastRecor->id) ? $miningLastRecor->id : "",
            'mining_category_id'    => !empty($miningLastRecor->mining_category_id) ? $miningLastRecor->mining_category_id : "",
            'boost_mining_id'       => !empty($miningLastRecor->boost_mining_id) ? $miningLastRecor->boost_mining_id : "",
            'mining_per_seconds'    => !empty($miningLastRecor->mining_per_seconds) ? $miningLastRecor->mining_per_seconds : 1,
        ];
        return response()->json($response, 200);
    }

    public function insertBotCatWise(Request $request)
    {
        $userId  = $this->userid;
        $mCatrow = MiningCategory::where('slug', $request->slug)->first();

        $data    = array(
            'user_id'                      => $userId,
            'mining_category_id'           => $request->mining_category_id,
            'boost_setting_id'             => $request->boost_setting_id,
            'name'                         => $request->name,
            'level_cost'                   => $request->level_cost,
            'hours'                        => $request->hours,

        );

        $response          = app('App\Http\Controllers\Balance\BalanceController')->getBalance();
        $usdtdepositAmount = $response instanceof JsonResponse ? $response->getData(true)['usdtamount'] : 0;
        $prices            = !empty($request->level_cost) ? $request->level_cost : "";

        if ($prices > $usdtdepositAmount) {
            return response()->json(['invalid_amount' => "Sorry, invalid request. Your balance is now $usdtdepositAmount."], 422);
        }

        if (!empty($request->boost_setting_id)) {
            UserBotHistory::insert($data);
        }
        //insert table : mining_process_history 
        $mining_category_id   = $request->mining_category_id;
        $firstCheck           = MiningHistory::where('user_id', $this->userid)->where('mining_category_id', $mining_category_id)->first();
        $userBoot             = UserBotHistory::where('mining_category_id', $mining_category_id)->where('user_id', $this->userid)->orderBy('id', 'desc')->first();

        if (!empty($firstCheck)) {
            $inactiveMin['status'] = 0;
            MiningHistory::where('id', $firstCheck->id)->update($inactiveMin);
        }

        $customTimeZone = 'Asia/Dhaka';
        $currentTime    = Carbon::now($customTimeZone);
        $endTime        = Carbon::now($customTimeZone);
        if (in_array($userBoot->boost_setting_id, [2, 3, 4, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16])) {
            $endTime->addHours($userBoot->hours);
            // Format the datetime as needed
            $currentTimeFormatted = $currentTime->format('Y-m-d H:i:s');
            $duration_in_hour     = $userBoot->hours;
            $endTimeFormatted     = $endTime->format('Y-m-d H:i:s');
        }
        $data = [
            'start_time'        => $currentTimeFormatted,
            'end_time'          => $endTimeFormatted,
            'duration'          => $duration_in_hour,
            'user_id'           => $this->userid,
            'status'            => 1,
            'ip'                => $_SERVER['REMOTE_ADDR'],
            'boost_boot_setting_id'  => !empty($userBoot) ? $userBoot->boost_setting_id : "",
            'mining_category_id' => $mining_category_id
        ];
        MiningHistory::insertGetId($data);
        //END 

        $mCatId = $mCatrow->id;
        $countRows = UserBotHistory::where('mining_category_id', $mCatId)->where('user_id', $userId)->count();
        $response = [
            'message' => 'success',
            'countRows' => $countRows
        ];
        return response()->json($response, 200);
    }

    public function getOcnBalanceCatWise(Request $request)
    {

        $mining_category_id = $request->id;
        $ocnBalance         = UserMiningLog::where('mining_cat_id', $mining_category_id)->where('user_id', $this->userid)->sum('ocn_balance');

        $response = [
            'message' => 'success',
            'ocnBalance' => $ocnBalance
        ];
        return response()->json($response, 200);
    }

    public function increastMiningCountdownBalance(Request $request)
    {
        // Disabled: this old endpoint trusted an OCN amount sent by the browser.
        // Mining rewards are now added only by claimMiningReward(), after the
        // server checks the run owner, the end time and the claim state.
        return response()->json([
            'message' => 'Direct balance updates are disabled. Collect mining rewards from the mining page.',
        ], 403);
    }

    public function getusdtBalance()
    {

        $response                = app('App\Http\Controllers\Balance\BalanceController')->getBalance();
        $usdtdepositAmount       = $response instanceof JsonResponse ? $response->getData(true)['usdtamount'] : 0;
        $res['usdt_balance']     = $usdtdepositAmount;
        return response()->json($res, 200);
    }

    public function buyForFriend(Request $request)
    {

        $userid = $request->userid;

        $response          = app('App\Http\Controllers\Balance\BalanceController')->getBalance();
        $usdtdepositAmount = $response instanceof JsonResponse ? $response->getData(true)['usdtamount'] : 0;

        $durationId        = $request->durationId;
        $row_duration      = MiningCategoryDuration::where('id', $durationId)->first();
        $prices            = !empty($row_duration->prices) ? $row_duration->prices : 0;

        if ($prices > $usdtdepositAmount) {
            return response()->json(['invalid_amount' => "Sorry, invalid request. Your balance is now $usdtdepositAmount."], 422);
        }

        //Start Logic 
        $startDate                    = Carbon::today(); // Today's date
        $totalDays                    = (int)$row_duration->duration;
        $months                       = intdiv($totalDays, 30);
        $days                         = $totalDays % 30;
        // Add the months and then the days
        $endDate                      = $startDate->copy()->addMonthsNoOverflow($months)->addDays($days);
        $customTimeZone = 'Asia/Dhaka';
        $currentTime    = Carbon::now($customTimeZone);
        //$endDate        = Carbon::now($customTimeZone);
        $currentTime    = $currentTime->format('Y-m-d');
        $sdate          = $startDate->format('Y-m-d');
        $edate          = $endDate->format('Y-m-d');

        //echo "Start Date: $sdate------END Date: $edate-----Current Date: $currentTime";
        // Check if there's any overlapping record
        $existingMining = MiningServicesBuyHistory::where('user_id', $userid)
            ->where('mining_category_id', $row_duration->mining_category_id)
            //->where('mining_category_duration_id', $request->selected_duration_id)
            ->where('start_date', '<=', $edate)
            ->where('end_date', '>=', $sdate)
            ->where('end_date', '>=', $currentTime)
            ->first();
        // If there's an overlapping record, return a message
        if ($existingMining) {
            $res['status']     = 0;
            $res['msg']        = "Your mining matchine still now running";
            $res['notify']     = "You already have an active mining package. Please wait until your current session ends before purchasing a new package for the same machine. However, you can still purchase packages for other mining machines. Thank you for your understanding."; //"Expire Date: {$edate}";
            return response()->json($res, 200);
        } else {
            $data['user_id']                        = $userid;
            $data['mining_category_id']             = $row_duration->mining_category_id;
            $data['mining_category_duration_id']    = $row_duration->id;
            $data['duration']                       = $row_duration->duration;
            $data['service_price']                  = $row_duration->prices;
            $data['purchase_by']                    = $this->userid;
            $data['start_date']                     = $startDate->format('Y-m-d');
            $data['end_date']                       = $endDate->format('Y-m-d');

            $duration  = $row_duration->duration;
            $last_Id   = MiningServicesBuyHistory::insertGetId($data);

            //MiningServicesBuyHistory::create($data);
            $miningCategoryRow   = MiningCategory::where('id', $row_duration->mining_category_id)->first();
            $m_cate_row          = !empty($miningCategoryRow->name) ? $miningCategoryRow->name : "";

            $tran['user_id']     = $userid;
            $tran['type']        = 3; //Mining Machine purchage 
            $tran['last_Id']     = $last_Id;
            $tran['amount']      = $row_duration->prices;
            $tran['description'] = "Mining Machine : [$m_cate_row], Duration : {$duration}";
            TransactionHistory::insert($tran);

            $res['status']     = 1;
            $res['msg']        = "Mining machine successfully purchased";
            $res['notify']     = "Mining machine successfully purchased"; //"Start Date : {$startDate}--End Date: {$endDate}--Days: {$totalDays}";
            return response()->json($res, 200);
        }
    }

    public function buyForMe(Request $request)
    {

        $response          = app('App\Http\Controllers\Balance\BalanceController')->getBalance();
        $usdtdepositAmount = $response instanceof JsonResponse ? $response->getData(true)['usdtamount'] : 0;

        $durationId        = $request->durationId;
        $row_duration      = MiningCategoryDuration::where('id', $durationId)->first();
        $prices            = !empty($row_duration->prices) ? $row_duration->prices : 0;

        if ($prices > $usdtdepositAmount) {
            return response()->json(['invalid_amount' => "Sorry, invalid request. Your balance is now $usdtdepositAmount."], 422);
        }

        //Start Logic 
        $startDate                    = Carbon::today(); // Today's date
        $totalDays                    = (int)$row_duration->duration;
        $months                       = intdiv($totalDays, 30);
        $days                         = $totalDays % 30;
        // Add the months and then the days
        $endDate                      = $startDate->copy()->addMonthsNoOverflow($months)->addDays($days);
        $customTimeZone = 'Asia/Dhaka';
        $currentTime    = Carbon::now($customTimeZone);
        //$endDate        = Carbon::now($customTimeZone);
        $currentTime    = $currentTime->format('Y-m-d');
        $sdate          = $startDate->format('Y-m-d');
        $edate          = $endDate->format('Y-m-d');

        //echo "Start Date: $sdate------END Date: $edate-----Current Date: $currentTime";
        // Check if there's any overlapping record
        $existingMining = MiningServicesBuyHistory::where('user_id', $this->userid)
            ->where('mining_category_id', $row_duration->mining_category_id)
            //->where('mining_category_duration_id', $request->selected_duration_id)
            ->where('start_date', '<=', $edate)
            ->where('end_date', '>=', $sdate)
            ->where('end_date', '>=', $currentTime)
            ->first();
        // If there's an overlapping record, return a message
        if ($existingMining) {
            $res['status']     = 0;
            $res['msg']        = "Your mining matchine still now running";
            $res['notify']     = "You already have an active mining package. Please wait until your current session ends before purchasing a new package for the same machine. However, you can still purchase packages for other mining machines. Thank you for your understanding."; //"Expire Date: {$edate}";
            return response()->json($res, 200);
        } else {
            $data['user_id']                        = $this->userid;
            $data['mining_category_id']             = $row_duration->mining_category_id;
            $data['mining_category_duration_id']    = $row_duration->id;
            $data['duration']                       = $row_duration->duration;
            $data['service_price']                  = $row_duration->prices;
            $data['start_date']                     = $startDate->format('Y-m-d');
            $data['end_date']                       = $endDate->format('Y-m-d');

            $duration  = $row_duration->duration;
            $last_Id   = MiningServicesBuyHistory::insertGetId($data);

            //MiningServicesBuyHistory::create($data);
            $miningCategoryRow   = MiningCategory::where('id', $row_duration->mining_category_id)->first();
            $m_cate_row          = !empty($miningCategoryRow->name) ? $miningCategoryRow->name : "";

            $tran['user_id']     = $this->userid;
            $tran['type']        = 3; //Mining Machine purchage 
            $tran['last_Id']     = $last_Id;
            $tran['amount']      = $row_duration->prices;
            $tran['description'] = "Mining Machine : [$m_cate_row], Duration : {$duration}";
            TransactionHistory::insert($tran);

            $res['status']     = 1;
            $res['msg']        = "Mining machine successfully purchased";
            $res['notify']     = "Mining machine successfully purchased"; //"Start Date : {$startDate}--End Date: {$endDate}--Days: {$totalDays}";
            return response()->json($res, 200);
        }
    }

    public function buyMiningDuration(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'mining_category_id'    => 'required',
            'selected_duration_id'  => 'required',
            'selectedDuration'      => 'required',
            'selectedPrice'         => 'required',

        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $startDate                    = Carbon::today(); // Today's date
        $totalDays                    = (int)$request->selectedDuration;
        $months                       = intdiv($totalDays, 30);
        $days                         = $totalDays % 30;
        // Add the months and then the days
        $endDate                      = $startDate->copy()->addMonthsNoOverflow($months)->addDays($days);
        $customTimeZone = 'Asia/Dhaka';
        $currentTime    = Carbon::now($customTimeZone);
        //$endDate        = Carbon::now($customTimeZone);
        $currentTime    = $currentTime->format('Y-m-d');
        $sdate          = $startDate->format('Y-m-d');
        $edate          = $endDate->format('Y-m-d');

        $sendRecived_usd        = Deposit::where('user_id', $this->userid)->where('status', 1)->sum('deposit_amount');

        if ($request->selectedPrice > $sendRecived_usd) {
            return response()->json(['errors' => ['error_amount' => ['Please make deposit. Your Deposit balance low']]], 422);
        }

        //echo "Start Date: $sdate------END Date: $edate-----Current Date: $currentTime";
        // Check if there's any overlapping record
        $existingMining = MiningServicesBuyHistory::where('user_id', $this->userid)
            ->where('mining_category_id', $request->mining_category_id)
            ->where('mining_category_duration_id', $request->selected_duration_id)
            ->where('start_date', '<=', $edate)
            ->where('end_date', '>=', $sdate)
            ->where('end_date', '>=', $currentTime)
            ->first();
        // If there's an overlapping record, return a message
        if ($existingMining) {
            $res['status']     = 0;
            $res['msg']        = "Your mining matchine still now running";
            $res['notify']     = "Expire Date: {$edate}";
            return response()->json($res, 200);
        } else {
            $data['user_id']                        = $this->userid;
            $data['mining_category_id']             = $request->mining_category_id;
            $data['mining_category_duration_id']    = $request->selected_duration_id;
            $data['duration']                       = $request->selectedDuration;
            $data['service_price']                  = $request->selectedPrice;
            $data['start_date']                     = $startDate->format('Y-m-d');
            $data['end_date']                       = $endDate->format('Y-m-d');

            $duration  = $request->selectedDuration;
            $last_Id   = MiningServicesBuyHistory::insertGetId($data);

            //MiningServicesBuyHistory::create($data);
            $miningCategoryRow   = MiningCategory::where('id', $request->mining_category_id)->first();
            $m_cate_row          = !empty($miningCategoryRow->name) ? $miningCategoryRow->name : "";

            $tran['user_id']     = $this->userid;
            $tran['type']        = 3; //Mining Machine purchage 
            $tran['last_Id']     = $last_Id;
            $tran['amount']      = $request->selectedPrice;
            $tran['description'] = "Mining Machine : [$m_cate_row], Duration : {$duration}";
            TransactionHistory::insert($tran);

            $res['status']     = 1;
            $res['msg']        = "Mining machine successfully purchased";
            $res['notify']     = "Start Date : {$startDate}--End Date: {$endDate}--Days: {$days}";
            return response()->json($res, 200);
        }
    }

    public function minningDurationrow($id)
    {
        $responseData['data']  = MiningCategoryDuration::join('mining_categogy', 'mining_categogy_duration.mining_category_id', '=', 'mining_categogy.id')->orderBy('id', 'desc')
            ->select('mining_categogy_duration.*', 'mining_categogy.name')->where('mining_categogy_duration.id', $id)->first();
        return response()->json($responseData);
    }

    public function insertBoostMiningCatWise(Request $request)
    {

        $userId  = $this->userid;
        $mCatrow = MiningCategory::where('slug', $request->slug)->first();

        $data    = array(
            'user_id'                      => $userId,
            'mining_category_id'           => $request->mining_category_id,
            'boost_mining_id'              => $request->boost_mining_id,
            'name'                         => $request->name,
            'level_cost'                   => $request->level_cost,
            'mining_per_seconds'           => $request->mining_per_seconds,

        );

        $response          = app('App\Http\Controllers\Balance\BalanceController')->getBalance();
        $usdtdepositAmount = $response instanceof JsonResponse ? $response->getData(true)['usdtamount'] : 0;
        $prices            = !empty($request->level_cost) ? $request->level_cost : "";

        if ($prices > $usdtdepositAmount) {
            return response()->json(['invalid_amount' => "Sorry, invalid request. Your balance is now $usdtdepositAmount."], 422);
        }

        if (!empty($request->boost_mining_id)) {
            UserMiningHistory::insert($data);
        }

        $mCatId = $mCatrow->id;
        $countRows = UserMiningHistory::where('mining_category_id', $mCatId)->where('user_id', $userId)->count();
        $response = [
            'message' => 'success',
            'countRows' => $countRows
        ];
        return response()->json($response, 200);
    }

    public function inserMiningDuration(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'mining_category_id'         => 'required',
            'packages_name'              => 'required',
            'duration'                   => 'required|integer',
            'prices'                     => 'required',
            'status'                     => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check if a category with the same name already exists
        if (empty($request->id)) {
            $existingCategory = MiningCategoryDuration::where('packages_name', $request->input('packages_name'))->first();
            if ($existingCategory) {
                return response()->json(['errors_name' => 'Packages name already exists'], 422);
            }
        }

        $data = array(
            'mining_category_id'           => $request->mining_category_id,
            'packages_name'                => $request->packages_name,
            'duration'                     => $request->duration,
            'prices'                       => $request->prices,
            'status'                       => 1,
        );
        if (empty($request->id)) {
            $resdata['id']                  = MiningCategoryDuration::insertGetId($data);
        } else {
            //update 
            $post = MiningCategoryDuration::find($request->id);
            $post->update($data);
            $resdata['id']                  = $request->id;
        }

        return response()->json($resdata);
    }

    public function allMiningDuration(Request $request)
    {

        $page     = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);

        // Get search query from the request
        $searchQuery    = $request->searchQuery;
        $status         = (int)$request->selectedFilter;
        //dd($status);
        $query = MiningCategoryDuration::join('mining_categogy', 'mining_categogy_duration.mining_category_id', '=', 'mining_categogy.id')->orderBy('id', 'desc')
            ->select('mining_categogy_duration.*', 'mining_categogy.name');

        if ($searchQuery !== null) {
            $query->where('mining_categogy_duration.packages_name', 'like', '%' . $searchQuery . '%');
        }

        if ($status !== null) {
            $query->where('mining_categogy_duration.status', $status);
        } else {
            $query->whereIn('mining_categogy_duration.status', $status);
        }

        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        $modifiedCollection = $paginator->getCollection()->map(function ($item) {
            return [
                'id'                        => $item->id,
                'name'                      => $item->name,
                'mining_category_id'        => $item->mining_category_id,
                'packages_name'             => $item->packages_name,
                'duration'                  => $item->duration,
                'prices'                    => $item->prices,
                'status'                    => $item->status,
            ];
        });

        // Return the modified collection along with pagination metadata
        return response()->json([
            'data' => $modifiedCollection,
            'current_page' => $paginator->currentPage(),
            'total_pages' => $paginator->lastPage(),
            'total_records' => $paginator->total(),
        ], 200);
    }

    public function checkMiningInfo()
    {

        $customTimeZone = 'Asia/Dhaka';
        $currentTime    = Carbon::now($customTimeZone);
        $currentTime    = $currentTime->format('Y-m-d');

        //$active_stores  = MiningServicesBuyHistory::where('user_id', $this->userid)->groupBy('mining_category_id')->get();
        $active_matching  = MiningServicesBuyHistory::where('user_id', $this->userid)->get();

        $current_date   = date("Y-m-d");
        $storeInfoList = [];
        foreach ($active_matching as $store) {
            if ($store->end_date >= $current_date) {
                $storeInfoList[] = [
                    'id'                    => $store->user_id,
                    'mining_category_id'    => $store->mining_category_id,
                    'start_date'            => date("Y-M-d", strtotime($store->start_date)),
                    'end_date'              => date("Y-M-d", strtotime($store->end_date)),
                    'status'                => "Active",
                ];
            }
        }

        // Extract unique mining_category_id values
        $uniqueMiningCategoryIds = array_values(array_unique(array_column($storeInfoList, 'mining_category_id')));
        // Initialize the data array
        $data = [];

        // Assign unique mining_category_id values to category_X keys
        for ($i = 1; $i <= 4; $i++) {
            // Check if $uniqueMiningCategoryIds contains $i
            if (in_array($i, $uniqueMiningCategoryIds)) {
                $data['category_' . $i] = $i;
            } else {
                $data['category_' . $i] = null;
            }
        }
        // Output the $output array as a JSON response
        return response()->json($data, 200);
    }
    public function getMiningDuration(Request $request)
    {
        $categoryId = (int) $request->categoryId;
        $duration = MiningCategoryDuration::where('mining_category_id', $categoryId)->where('status', 1)->get();
        foreach ($duration as $v) {
            $data[] = [
                'id'                           => $v->id,
                'mining_category_id'           => $v->mining_category_id,
                'packages_name'                => $v->packages_name,
                'duration'                     => $v->duration,
                'prices'                       => $v->prices,
            ];
        }

        return response()->json($data, 200);
    }

    public function getMiningCategory()
    {
        $data = [];

        $categoryData = MiningCategory::where('status', 1)->get();

        foreach ($categoryData as $v) {
            $active_matching = MiningServicesBuyHistory::where('user_id', $this->userid)
                ->where('mining_category_id', $v->id)->orderBy('created_at', 'desc')->first();

            $enddate = null; // Default value if no active matching is found
            $today_date = date("Y-m-d");
            if ($active_matching && $active_matching->end_date >= $today_date) {
                $enddate = $active_matching->end_date;
            }

            $data[] = [
                'id'                        => $v->id,
                'name'                      => $v->name,
                'offer_description'         => $v->offer_description,
                'mining_category_id'        => $v->mining_category_id,
                'duration_in_hour'          => $v->duration_in_hour,
                'minute'                    => $v->minute,
                'second'                    => $v->second,
                'minining_amount_per_secnd' => $v->minining_amount_per_secnd,
                'enddate'                   => $enddate,
            ];
        }
        return response()->json($data);
    }

    public function getMiningHistorys()
    {

        $checkRow                  = MiningHistory::where('user_id', $this->userid)->first();
        $data['mining_start_time'] = $checkRow->mining_start_time;
        return response()->json($data);
    }

    public function miningProcess(Request $request)
    {

        try {
            // Check and remove existing cache values
            if (Cache::has('current_userid')) {
                Cache::forget('current_userid');
            }
            if (Cache::has('current_mining_category_id')) {
                Cache::forget('current_mining_category_id');
            }

            // Store userid and mining_category_id in cache
            Cache::put('current_userid', $this->userid, now()->addHours(10));
            Cache::put('current_mining_category_id', $request->mining_category_id, now()->addHours(10));

            $mining_category_id = $request->mining_category_id;
            $get_row            = MiningCategory::where('id', $mining_category_id)->first();

            if (!$get_row) {
                return response()->json("Mining category not found", 404);
            }

            $customTimeZone = 'Asia/Dhaka';
            $currentTime    = Carbon::now($customTimeZone);
            $endTime        = Carbon::now($customTimeZone);
            $endTime->addHours($get_row->duration_in_hour);
            // Format the datetime as needed
            $currentTimeFormatted = $currentTime->format('Y-m-d H:i:s');
            $duration_in_hour     = $get_row->duration_in_hour;
            $endTimeFormatted     = $endTime->format('Y-m-d H:i:s');

            $firstCheck           = MiningHistory::where('user_id', $this->userid)->where('mining_category_id', $mining_category_id)->first();
            $userBoot             = UserBotHistory::where('mining_category_id', $mining_category_id)->where('user_id', $this->userid)->orderBy('id', 'desc')->first();

            if (!empty($firstCheck)) {
                $inactiveMin['status'] = 0;
                MiningHistory::where('id', $firstCheck->id)->update($inactiveMin);
            }



            // if (!empty($userBoot)) {
            //     if (in_array($userBoot->boost_setting_id, [2, 3, 4, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16])) {
            //         $endTime->addHours($userBoot->hours);
            //         // Format the datetime as needed
            //         $currentTimeFormatted = $currentTime->format('Y-m-d H:i:s');
            //         $duration_in_hour     = $userBoot->hours;
            //         $endTimeFormatted     = $endTime->format('Y-m-d H:i:s');
            //     }
            // }



            $data = [
                'start_time'        => $currentTimeFormatted,
                'end_time'          => $endTimeFormatted,
                'duration'          => !empty($get_row->duration_in_hour) ? $get_row->duration_in_hour: "", //$duration_in_hour,
                'user_id'           => $this->userid,
                'status'            => 1,
                'ip'                => $_SERVER['REMOTE_ADDR'],
                'boost_boot_setting_id'  => 0,// !empty($userBoot) ? $userBoot->boost_setting_id : "",
                'mining_category_id' => $mining_category_id
            ];

            //dd($data);

            $currentTimeFormatted = date('Y-m-d H:i:s');
            // Calculate the end time based on the duration
            $endTimeFormatted     = date('Y-m-d H:i:s', strtotime($currentTimeFormatted . ' + ' . $get_row->duration_in_hour . ' hours'));

            $start_time  = !empty($firstCheck->start_time) ? $firstCheck->start_time : ""; //"2024-05-29 18:46:00";
            $end_time    = !empty($firstCheck->end_time) ? $firstCheck->end_time : ""; //2024-05-29 19:46:00";
            $currentTime = $currentTime->format('Y-m-d H:i:s');
            // Check if there's any overlapping record
            // Check if there's any overlapping record
            $existingMining = MiningHistory::where('user_id', $this->userid)
                ->where('mining_category_id', $mining_category_id)
                ->where('start_time', '<=', $end_time)
                ->where('end_time', '>=', $start_time)
                ->where('end_time', '>=', $currentTime)
                ->first();

            // If there's an overlapping record, return a message
            if ($existingMining) {
                $res['status']     = 0;
                $res['msg']        = "Your mining is already running";
                $res['notify']     = "Start Time : {$currentTimeFormatted}--End Time: {$endTimeFormatted}--Duration hour: {$get_row->duration_in_hour}";
                return response()->json($res, 200);
            }

            $mining_id = MiningHistory::insertGetId($data);

            $res['data']       = $data;
            $res['mining_id']  = $mining_id;
            $res['status']     = 1;
            $res['msg']        = "Successfully processed and inserted";
            $res['notify']     = "Start Time : {$currentTimeFormatted}--End Time: {$endTimeFormatted}--Duration hour: {$get_row->duration_in_hour}";
            return response()->json($res, 200);
        } catch (\Exception $e) {
            // Log the exception if necessary
            \Log::error('Error inserting mining history: ' . $e->getMessage());
            // Return a JSON response with the error message and a 500 status code
            return response()->json("An error occurred: " . $e->getMessage(), 500);
        }
    }

    public function miningProcessState(Request $request)
    {

        $customTimeZone      = 'Asia/Dhaka';
        $currentTime         = Carbon::now($customTimeZone);
        $mining_category_id  = (int)$request->mining_category_id;
        $row                 = MiningHistory::orderBy('id', 'DESC')->where('user_id', $this->userid)->where('mining_category_id', $mining_category_id)->where('status', 1)->first();
        $data['start_time']  = !empty($row->start_time) ? $row->start_time : "";
        $data['end_time']    = !empty($row->end_time) ? $row->end_time : "";

        $data['server_time'] = $currentTime->format('Y-m-d H:i:s');

        return response()->json($data);
    }

    public function checkMiningProcess(Request $request)
    {
        $mining_category_id = !empty($request->mining_category_id) ? (int)$request->mining_category_id : 0;
        $checkrow  = MiningHistory::orderBy('id', 'DESC')->where('user_id', $this->userid)->where('mining_category_id', $mining_category_id)->first();
        if ($checkrow) {
            $mining_id = $checkrow->mining_category_id;
            $getminCategory = MiningCategory::where('id', $mining_id)->first();
            $customTimeZone = 'Asia/Dhaka';
            $currentTime    = Carbon::now($customTimeZone);
            //$currentTimeFormatted = $currentTime->format('Y-m-d H:i:s');
            // echo "Current time : {$currentTimeFormatted}-- End Time: {$checkrow->end_time}<br>";
            $end_time = $checkrow->end_time;
            // Check if the current time is less than the end time
            if ($currentTime->lessThan($end_time)) {
                $differenceInSeconds = $currentTime->diffInSeconds($end_time);
                $minutes = intdiv($differenceInSeconds, 60);
                $seconds = $differenceInSeconds % 60;
                //For Assets Calculation 
                $miningAmount = (float) $getminCategory->minining_amount_per_secnd;  // Convert to float first
                $miningAmount = number_format($miningAmount, 10); // Format for display (optional)
                $miningAmount = strval($miningAmount); // Convert back to string before bcmul

                $startCatTime = $checkrow->start_time;
                $getSeconds   = $currentTime->diffInSeconds($startCatTime);

                $assets       = $getSeconds * $miningAmount;
                $data['status']         = 1;
                $data['countdown']      = "{$minutes}:{$seconds}";
                $data['current_assets'] = number_format($assets, 8); // Specify 10 decimal places for precision

                $user = User::find($this->userid); // Replace 1 with the actual ID of the row you want to update
                $user->available_balance = $user->available_balance + number_format($assets, 8); // Update specific fields
                $user->save(); // Save the changes to the database
                // sleep(1);
                return response()->json($data, 200);
            } else {
                $data['status']   = 0;
                $data['messages'] = "current time is not small";
                return response()->json($data, 200);
            }
        } else {
            $data['status']   = 0;
            $data['messages'] = "No mining history record found!";
            return response()->json($data, 200);
        }
    }

    public function boostminingrow($id)
    {

        $row  = BoostMiningSetting::where('id', $id)->first();
        $response = [
            'data' => $row,
        ];
        return response()->json($response);
    }


    public function boostbotrow($id)
    {

        $row  = BotSetting::where('id', $id)->first();
        $response = [
            'data' => $row,
        ];
        return response()->json($response);
    }

    // Saved progress of the active mining run for the logged in user.
    // Restores the bar after reload, logout or a new device.
    public function getProgress(Request $request)
    {
        $customTimeZone   = 'Asia/Dhaka';
        $now              = Carbon::now($customTimeZone);
        $miningCategoryId = (int) $request->mining_category_id;

        $run = MiningHistory::where('user_id', $this->userid)
            ->where('mining_category_id', $miningCategoryId)
            ->where('status', 1)
            ->where('end_time', '>', $now->format('Y-m-d H:i:s'))
            ->orderBy('id', 'desc')
            ->first();

        if (!$run) {
            return response()->json([
                'running'            => false,
                'mining_history_id'  => null,
                'progress_percent'   => 0,
                'saved_percent'      => 0,
                'server_time'        => $now->format('Y-m-d H:i:s'),
            ]);
        }

        $start = Carbon::parse($run->start_time, $customTimeZone);
        $end   = Carbon::parse($run->end_time, $customTimeZone);
        $total = $end->getTimestamp() - $start->getTimestamp();
        $done  = $now->getTimestamp() - $start->getTimestamp();
        $timePercent = $total > 0 ? min(100, max(0, ($done / $total) * 100)) : 0;

        $row   = MiningProgress::where('user_id', $this->userid)
            ->where('mining_history_id', $run->id)
            ->first();
        $saved = $row ? (float) $row->progress_percent : 0;

        // Never move back: use the later of the saved value and the real time value
        $percent = round(min(100, max($timePercent, $saved)), 2);

        if (!$row || $percent > $saved) {
            MiningProgress::updateOrCreate(
                ['user_id' => $this->userid, 'mining_history_id' => $run->id],
                ['mining_category_id' => $miningCategoryId, 'progress_percent' => $percent]
            );
        }

        return response()->json([
            'running'           => true,
            'mining_history_id' => $run->id,
            'progress_percent'  => $percent,
            'saved_percent'     => $saved,
            'server_time'       => $now->format('Y-m-d H:i:s'),
        ]);
    }

    // Save the progress percent of a mining run. One row per user and run.
    public function saveProgress(Request $request)
    {
        $data = $request->validate([
            'mining_history_id' => 'required|integer',
            'progress_percent'  => 'required|numeric|min:0|max:100',
        ]);

        $run = MiningHistory::where('id', $data['mining_history_id'])
            ->where('user_id', $this->userid)
            ->first();

        if (!$run) {
            return response()->json(['status' => 0, 'message' => 'Mining process not found'], 404);
        }

        $row = MiningProgress::firstOrNew([
            'user_id'           => $this->userid,
            'mining_history_id' => $run->id,
        ]);
        $row->mining_category_id = $run->mining_category_id;

        $newPercent = round((float) $data['progress_percent'], 2);
        if (!$row->exists || $newPercent > (float) $row->progress_percent) {
            $row->progress_percent = $newPercent;
            $row->save();
        }

        return response()->json([
            'status'            => 1,
            'mining_history_id' => $run->id,
            'progress_percent'  => (float) $row->progress_percent,
        ]);
    }

    // State of the interactive mining button for one machine category.
    public function interactiveState(Request $request)
    {
        $machine = MiningMachine::where('id', (int) $request->mining_category_id)->first();

        if (!$machine) {
            return response()->json(['message' => 'Mining machine not found.'], 404);
        }

        $now = Carbon::now('Asia/Dhaka');

        return response()->json($this->interactiveStatePayload($machine, $now));
    }

    // Start a mining run. The server sets the duration and the reward.
    // A user can have only one unclaimed run per machine category.
    public function startMining(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mining_category_id' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'A valid mining category is required.'], 422);
        }

        $machine = MiningMachine::where('id', (int) $request->mining_category_id)->first();

        if (!$machine || (int) $machine->status !== 1) {
            return response()->json(['message' => 'Mining machine not found.'], 404);
        }

        // Only a user with an active machine for this category can start a run.
        if (!$this->hasActiveMiningAccess((int) $machine->id)) {
            return response()->json(['message' => 'You do not have an active mining machine for this category.'], 403);
        }

        $now = Carbon::now('Asia/Dhaka');

        DB::transaction(function () use ($machine, $now) {
            // Only the latest run for this user and machine is authoritative.
            $existing = MiningHistory::where('user_id', $this->userid)
                ->where('mining_category_id', $machine->id)
                ->orderBy('id', 'desc')
                ->lockForUpdate()
                ->first();

            // A running run or a finished run that is not claimed yet blocks a new run.
            if ($existing && (int) $existing->status === 1 && $existing->claimed_at === null) {
                return;
            }

            // Close stale active rows from older duplicate runs.
            MiningHistory::where('user_id', $this->userid)
                ->where('mining_category_id', $machine->id)
                ->where('status', 1)
                ->update(['status' => 0]);

            $seconds = (int) ($machine->second ?? 0);
            if ($seconds <= 0) {
                $seconds = (int) round(((float) $machine->duration_in_hour) * 3600);
            }
            if ($seconds <= 0) {
                $seconds = 3600;
            }

            $reward = round($seconds * (float) $machine->minining_amount_per_secnd, 8);
            $end    = $now->copy()->addSeconds($seconds);

            MiningHistory::create([
                'start_time'             => $now->format('Y-m-d H:i:s'),
                'end_time'               => $end->format('Y-m-d H:i:s'),
                'duration'               => !empty($machine->duration_in_hour) ? $machine->duration_in_hour : round($seconds / 3600, 2),
                'user_id'                => $this->userid,
                'status'                 => 1,
                'ip'                     => request()->ip() ?: ($_SERVER['REMOTE_ADDR'] ?? ''),
                'boost_boot_setting_id'  => 0,
                'mining_category_id'     => $machine->id,
                'reward_amount'          => $reward,
            ]);
        });

        return response()->json($this->interactiveStatePayload($machine, $now->copy()));
    }

    // Collect the reward of a finished run. Safe against double clicks, duplicate
    // claims and client-side reward values: the server checks the run owner,
    // the end time, the claim state and the reward amount inside a transaction.
    public function claimMiningReward(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'run_id' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'A valid mining run is required.'], 422);
        }

        $now = Carbon::now('Asia/Dhaka');

        try {
            $result = DB::transaction(function () use ($request, $now) {
                $run = MiningHistory::where('id', (int) $request->run_id)
                    ->where('user_id', $this->userid)
                    ->lockForUpdate()
                    ->first();

                if (!$run) {
                    return ['error' => 404, 'message' => 'Mining run not found.'];
                }

                if ($run->claimed_at !== null) {
                    return ['error' => 409, 'message' => 'This reward was already claimed.'];
                }

                if ((int) $run->status !== 1) {
                    return ['error' => 422, 'message' => 'This mining run is not active.'];
                }

                $end = Carbon::parse($run->end_time, 'Asia/Dhaka');
                if ($now->getTimestamp() < $end->getTimestamp()) {
                    return ['error' => 422, 'message' => 'Mining is still running.'];
                }

                $machine = MiningMachine::where('id', $run->mining_category_id)->first();
                if (!$machine) {
                    return ['error' => 404, 'message' => 'Mining machine not found.'];
                }

                if (!$this->hasActiveMiningAccess((int) $machine->id)) {
                    return ['error' => 403, 'message' => 'You do not have an active mining machine for this category.'];
                }

                $reward = $this->rewardForCategory($machine, $run);
                if ($reward <= 0) {
                    return ['error' => 422, 'message' => 'This run has no reward.'];
                }

                // One balance row per user and category. Lock it so two claims
                // can never overwrite each other.
                $log = UserMiningLog::where('user_id', $this->userid)
                    ->where('mining_cat_id', $run->mining_category_id)
                    ->lockForUpdate()
                    ->first();

                if (!$log) {
                    $log = UserMiningLog::create([
                        'user_id'       => $this->userid,
                        'mining_cat_id' => $run->mining_category_id,
                        'ocn_balance'   => '0',
                    ]);
                    $log = UserMiningLog::where('id', $log->id)->lockForUpdate()->first();
                }

                $current    = is_numeric($log->ocn_balance) ? (float) $log->ocn_balance : 0;
                $newBalance = round($current + $reward, 8);

                $log->ocn_balance = $this->formatOcnAmount($newBalance);
                $log->save();

                $run->claimed_at    = $now;
                $run->status        = 0;
                $run->reward_amount = $reward;
                $run->save();

                // Close older duplicate active rows so they can never be claimed.
                MiningHistory::where('user_id', $this->userid)
                    ->where('mining_category_id', $run->mining_category_id)
                    ->where('status', 1)
                    ->update(['status' => 0]);

                $this->storeRunProgress($run, 100);

                return [
                    'ok'                 => true,
                    'reward'             => $reward,
                    'category_balance'   => $newBalance,
                    'mining_category_id' => (int) $run->mining_category_id,
                ];
            });
        } catch (\Throwable $e) {
            \Log::error('Error claiming mining reward: ' . $e->getMessage());

            return response()->json(['message' => 'Could not collect the reward. Please try again.'], 500);
        }

        if (isset($result['error'])) {
            return response()->json(['message' => $result['message']], $result['error']);
        }

        $machine = MiningMachine::find($result['mining_category_id']);
        $state    = $machine
            ? $this->interactiveStatePayload($machine, $now->copy())
            : ['state' => 'idle', 'run_id' => null, 'progress_percent' => 0];

        $state['claimed_amount']    = $result['reward'];
        $state['claimed_formatted'] = $this->formatRewardAmount($result['reward']);

        return response()->json($state);
    }

    // Build the state for the mining button: idle, running or ready to claim.
    private function interactiveStatePayload(MiningMachine $machine, Carbon $now)
    {
        if (!$this->hasActiveMiningAccess((int) $machine->id)) {
            return $this->idleInteractiveState($machine, $now);
        }

        // Only the latest run counts. Older active rows are stale duplicates
        // and are closed, so they cannot be claimed after the latest run.
        $latest = MiningHistory::where('user_id', $this->userid)
            ->where('mining_category_id', $machine->id)
            ->orderBy('id', 'desc')
            ->first();

        $run = ($latest && (int) $latest->status === 1 && $latest->claimed_at === null)
            ? $latest
            : null;

        if ($latest && !$run) {
            MiningHistory::where('user_id', $this->userid)
                ->where('mining_category_id', $machine->id)
                ->where('status', 1)
                ->update(['status' => 0]);
        }

        $reward = $run
            ? $this->rewardForCategory($machine, $run)
            : $this->rewardForCategory($machine);

        $base = [
            'mining_category_id' => (int) $machine->id,
            'server_now_ms'      => $now->getTimestamp() * 1000,
            'reward_amount'      => $reward,
            'reward_formatted'   => $this->formatRewardAmount($reward),
        ];

        if (!$run) {
            return $this->idleInteractiveState($machine, $now);
        }

        $start = Carbon::parse($run->start_time, 'Asia/Dhaka');
        $end   = Carbon::parse($run->end_time, 'Asia/Dhaka');

        $startTs      = $start->getTimestamp();
        $endTs        = $end->getTimestamp();
        $nowTs        = $now->getTimestamp();
        $totalSeconds = max(0, $endTs - $startTs);

        if ($nowTs >= $endTs) {
            $this->storeRunProgress($run, 100);

            return array_merge($base, [
                'state'            => 'claimable',
                'run_id'           => (int) $run->id,
                'start_at_ms'      => $startTs * 1000,
                'end_at_ms'        => $endTs * 1000,
                'duration_seconds' => $totalSeconds,
                'progress_percent' => 100,
            ]);
        }

        $done        = max(0, $nowTs - $startTs);
        $timePercent = $totalSeconds > 0 ? min(100, max(0, ($done / $totalSeconds) * 100)) : 0;

        $row   = MiningProgress::where('user_id', $this->userid)
            ->where('mining_history_id', $run->id)
            ->first();
        $saved = $row ? (float) $row->progress_percent : 0;

        // Never move back: use the later of the saved value and the real time value.
        $percent = round(min(99.99, max($timePercent, $saved)), 2);

        if (!$row || $percent > $saved) {
            $this->storeRunProgress($run, $percent);
        }

        return array_merge($base, [
            'state'            => 'running',
            'run_id'           => (int) $run->id,
            'start_at_ms'      => $startTs * 1000,
            'end_at_ms'        => $endTs * 1000,
            'duration_seconds' => $totalSeconds,
            'progress_percent' => $percent,
        ]);
    }

    // Resolve a legacy MiningCategory from either its own id or a machine id.
    private function resolveMiningCategory(int $id): ?MiningCategory
    {
        $category = MiningCategory::where('id', $id)->first();
        if ($category) {
            return $category;
        }

        $machine = MiningMachine::where('id', $id)->first();
        if ($machine && $machine->legacy_category_id) {
            return MiningCategory::where('id', (int) $machine->legacy_category_id)->first();
        }

        return null;
    }

    // True when the user owns an active machine for this category.
    private function hasActiveMiningAccess(int $categoryId): bool
    {
        if (MiningServicesBuyHistory::where('user_id', $this->userid)
            ->whereIn('mining_category_id', [$categoryId, $categoryId + 20])
            ->where('end_date', '>=', Carbon::now('Asia/Dhaka')->format('Y-m-d'))
            ->exists()) {
            return true;
        }

        $machine = MiningMachine::where('legacy_category_id', $categoryId)->first();
        if (!$machine) {
            $machine = MiningMachine::where('id', $categoryId)->first();
        }
        if (!$machine) {
            return false;
        }

        return UserMiningRental::where('user_id', $this->userid)
            ->where('mining_machine_id', $machine->id)
            ->where('status', 'active')
            ->where('expires_at', '>=', Carbon::now('Asia/Dhaka'))
            ->exists();
    }

    private function idleInteractiveState(MiningMachine $machine, Carbon $now)
    {
        $reward  = $this->rewardForCategory($machine);
        $seconds = (int) ($machine->second ?? 0);
        if ($seconds <= 0) {
            $seconds = (int) round(((float) $machine->duration_in_hour) * 3600);
        }

        return [
            'mining_category_id' => (int) $machine->id,
            'server_now_ms'      => $now->getTimestamp() * 1000,
            'reward_amount'      => $reward,
            'reward_formatted'   => $this->formatRewardAmount($reward),
            'state'              => 'idle',
            'run_id'             => null,
            'start_at_ms'        => null,
            'end_at_ms'          => null,
            'duration_seconds'   => $seconds,
            'progress_percent'   => 0,
        ];
    }

    // Reward for one run, always calculated on the server.
    private function rewardForCategory(MiningMachine $machine, ?MiningHistory $run = null): float
    {
        if ($run && $run->reward_amount !== null && (float) $run->reward_amount > 0) {
            return round((float) $run->reward_amount, 8);
        }

        $seconds = 0;
        if ($run) {
            $start   = Carbon::parse($run->start_time, 'Asia/Dhaka');
            $end     = Carbon::parse($run->end_time, 'Asia/Dhaka');
            $seconds = max(0, $end->getTimestamp() - $start->getTimestamp());
        }

        if ($seconds <= 0) {
            $seconds = (int) ($machine->second ?? 0);
        }
        if ($seconds <= 0) {
            $seconds = (int) round(((float) $machine->duration_in_hour) * 3600);
        }

        return round($seconds * (float) $machine->minining_amount_per_secnd, 8);
    }

    private function storeRunProgress(MiningHistory $run, $percent): void
    {
        $row = MiningProgress::firstOrNew([
            'user_id'           => $this->userid,
            'mining_history_id' => $run->id,
        ]);
        $row->mining_category_id = $run->mining_category_id;

        $newPercent = round((float) $percent, 2);
        if (!$row->exists || $newPercent > (float) $row->progress_percent) {
            $row->progress_percent = $newPercent;
            $row->save();
        }
    }

    private function formatRewardAmount($amount): string
    {
        $amount = (float) $amount;

        if (abs($amount - round($amount)) < 0.00000001) {
            return number_format(round($amount), 0, '.', ',');
        }

        return rtrim(rtrim(number_format($amount, 8, '.', ','), '0'), '.');
    }

    private function formatOcnAmount($amount): string
    {
        $text = rtrim(rtrim(number_format((float) $amount, 8, '.', ''), '0'), '.');

        return $text === '' ? '0' : $text;
    }
}
