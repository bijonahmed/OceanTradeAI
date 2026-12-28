<?php

namespace App\Http\Controllers\User;

use App\Services\DownlineService;
use App\Http\Controllers\Controller;
use App\Models\AffiliateSetup;
use App\Models\BuyToken;
use App\Models\Community;
use App\Models\Deposit;
use App\Models\ExpenseHistory;
use App\Models\LoanPayHistory;
use App\Models\LoanRequest;
use App\Models\LoanReturn;
use App\Models\ManualAdjustment;
use App\Models\ManualAdjustmentDelete;
use App\Models\MiningBalanceSum;
use App\Models\MiningServicesBuyHistory;
use App\Models\MystoreHistory;
use App\Models\Order;
use Illuminate\Http\Request;
use Auth;
use Validator;
use Helper;
use App\Models\User;
use App\Models\Profile;
use App\Models\RuleModel;
use App\Models\SendReceived;
use App\Models\TransactionHistory;
use App\Models\WalletAddress;
use App\Models\kyc;
use App\Models\Notification;
use App\Models\Setting;
use App\Models\SwapHistory;
use App\Models\Trade;
use App\Models\UserPaymentAddress;
use App\Models\Withdraw;
use Illuminate\Support\Str;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use DB;
use File;
use PhpParser\Node\Stmt\TryCatch;
use function Ramsey\Uuid\v1;
use Illuminate\Http\JsonResponse;
use PDO;

class UserController extends Controller
{
    protected $frontend_url;
    protected $userid;
    protected $email;
    public function __construct(Request $request)
    {
        $this->middleware('auth:api');
        $id = auth('api')->user();
        if (!empty($id)) {
            $user = User::find($id->id);
            $this->userid = $user->id;
            $this->email = $user->email;
        }
    }



    
    public function checkPayment(){
 
 
        $chkPoint = UserPaymentAddress::where('user_id',$this->userid)->first();

         // Initialize the data array with default values
        $data = [
            'wallet_address' => '',
            'status'         => 0,
        ];
        // Update the data if the record exists
        if (!is_null($chkPoint)) {
            $data['wallet_address'] = $chkPoint->wallet_address;
            $data['status']         = 1;
        }

        // Return the JSON response
    return response()->json($data);
        
    }

    public function insertKycDriving(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'selectedOptionDriving'    => 'required|string|max:255',
            'frontFile' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'backFile' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',

        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data['name']           = !empty($request->selectedOptionDriving) ? $request->selectedOptionDriving : "";
        $data['user_id']        = $this->userid;

        if (!empty($request->file('frontFile'))) {
            $files = $request->file('frontFile');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['drivingFrontFile'] = $file_url;
        }

        if (!empty($request->file('backFile'))) {
            $files = $request->file('backFile');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['drivingBackFile'] = $file_url;
        }
        // New documents always return the account to the review queue, and they
        // are stored on the single KYC row of the user instead of inserting a
        // duplicate row on every submission (checkycData reads one row only).
        $payload = $data + ['status' => 0];
        $kyc = kyc::where('user_id', $this->userid)->orderByDesc('id')->first();
        if (!empty($kyc)) {
            $kyc->update($payload);
        } else {
            kyc::create($payload);
        }

        return response()->json([
            'success' => true,
            'message' => 'Documents submitted successfully. Your KYC is pending review.',
        ]);
    }

    public function insertKycPassport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'selectedOptionPassport'    => 'required|string|max:255',
            'passportFile' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',

        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data['name']           = !empty($request->selectedOptionPassport) ? $request->selectedOptionPassport : "";
        $data['user_id']        = $this->userid;

        if (!empty($request->file('passportFile'))) {
            $files = $request->file('passportFile');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['passportFile'] = $file_url;
        }
        // New documents always return the account to the review queue, and they
        // are stored on the single KYC row of the user instead of inserting a
        // duplicate row on every submission (checkycData reads one row only).
        $payload = $data + ['status' => 0];
        $kyc = kyc::where('user_id', $this->userid)->orderByDesc('id')->first();
        if (!empty($kyc)) {
            $kyc->update($payload);
        } else {
            kyc::create($payload);
        }

        return response()->json([
            'success' => true,
            'message' => 'Documents submitted successfully. Your KYC is pending review.',
        ]);
    }

    public function insertKycCnic(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'selectedOptionCnic'    => 'required|string|max:255',
            'frontFile' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'backFile' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',

        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data['name']           = !empty($request->selectedOptionCnic) ? $request->selectedOptionCnic : "";
        $data['user_id']        = $this->userid;

        if (!empty($request->file('frontFile'))) {
            $files = $request->file('frontFile');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['cnicFrontFile'] = $file_url;
        }

        if (!empty($request->file('backFile'))) {
            $files = $request->file('backFile');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['cnicBackFile'] = $file_url;
        }

        // New documents always return the account to the review queue, and they
        // are stored on the single KYC row of the user instead of inserting a
        // duplicate row on every submission (checkycData reads one row only).
        $payload = $data + ['status' => 0];
        $kyc = kyc::where('user_id', $this->userid)->orderByDesc('id')->first();
        if (!empty($kyc)) {
            $kyc->update($payload);
        } else {
            kyc::create($payload);
        }

        return response()->json([
            'success' => true,
            'message' => 'Documents submitted successfully. Your KYC is pending review.',
        ]);
    }

    public function transactionHistory()
    {

        $active_matching = MiningServicesBuyHistory::where('user_id', $this->userid)->first();
        $tranHistory     = TransactionHistory::where('user_id', $this->userid)->get();

        $today_date = date("Y-m-d");
        if ($active_matching && $active_matching->end_date >= $today_date) {
            $enddate = $active_matching->end_date;
            $service_price =  !empty($active_matching->service_price) ? $active_matching->service_price : 0;
            $machinestatus = "Active";
        } else {
            $service_price = 0;
            $machinestatus = "Not active";
        }

        $tran = [];
        foreach ($tranHistory as $v) {
            $depositrow = Deposit::where('id', $v->last_Id)->select('status')->first();
            if ($v->type == 1) {
                if ($depositrow->status == 0) {
                    $dpstatus = 'Review';
                } elseif ($depositrow->status == 1) {
                    $dpstatus = 'Approved';
                } elseif ($depositrow->status == 2) {
                    $dpstatus = 'Reject';
                }
            }

            $tran[] = [
                'id'             => $v->id,
                'user_id'        => $v->user_id,
                'type'           => $v->type,
                'depositStatus'  => !empty($dpstatus) ? $dpstatus : "",
                'dep_status'     => !empty($depositrow->status) ? $depositrow->status : "",
                'machinestatus'  => $machinestatus,
                'description'    => $v->description,
                'amount'         => $v->amount,
                'created_at'     => date("d-m-Y H:i:s", strtotime($v->created_at)),
            ];
        }

        $data['transactionhistory']     = $tran;
        return response()->json($data);
    }

    public function allNotification()
    {

        try {
            $notification = Notification::get();
            $msg = [];
            foreach ($notification as $v) {
                $msg[] = [
                    'id'             => $v->id,
                    'name'           => $v->name,
                    'created_at'     => date("d-m-Y H:i:s", strtotime($v->created_at)),
                ];
            }
            $data['count']         = count($msg);
            $data['notification']  = $msg;
            return response()->json($data);
            // Do something with the $users collection if needed
        } catch (\Exception $e) {
            // Log the exception message
            $data['error'] =  $e->getMessage();
            return response()->json($data);
        }
    }

    public function allTopUicHolders()
    {

        try {
            $users = User::select('id', 'uic_address', 'mining_amount')
                ->orderBy('mining_amount', 'desc')
                ->get();

            $userrows = [];
            foreach ($users as $v) {
                $userrows[] = [
                    'id'             => $v->id,
                    'uic_address'    => $v->uic_address,
                    'mining_amount'    => !empty($v->mining_amount) ? number_format($v->mining_amount, 7) : '0.000000',
                ];
            }

            $data['totalHolders'] = count($users);
            $data['users']        = $userrows;

            return response()->json($data);
            // Do something with the $users collection if needed
        } catch (\Exception $e) {
            // Log the exception message
            Log::error('Failed to fetch users: ' . $e->getMessage());

            // Optionally, you can handle the exception further, like returning a response or rethrowing it
        }
    }

    /**
     * Some tables referenced by the models below were never created in this
     * database, so querying them throws SQLSTATE[42S02] and takes the whole
     * balance payload down with it. Check once per request and fall back.
     */
    private function tableExists(string $table): bool
    {
        static $cache = [];

        if (!array_key_exists($table, $cache)) {
            try {
                $cache[$table] = Schema::hasTable($table);
            } catch (\Throwable $e) {
                $cache[$table] = false;
            }
        }

        return $cache[$table];
    }

    public function getBalances($userid)
    {

        $user_id = $userid;

        $active_matching        = MiningServicesBuyHistory::where('user_id', $user_id)->get();
        $adj_type_sum           = ManualAdjustment::where('user_id', $user_id)->where('adjustment_type', 1)->sum('adjustment_amount'); // adjustment_type==1 (Sum)
        $adj_type_minus         = ManualAdjustment::where('user_id', $user_id)->where('adjustment_type', 2)->sum('adjustment_amount'); // adjustment_type==1 (Minus)

        $setting                = Setting::find(1)->first();

        $today_date             = date("Y-m-d");
        $service_price          = 0;
        foreach ($active_matching as $matching) {
            if ($matching->end_date >= $today_date) {
                $service_price += !empty($matching->service_price) ? $matching->service_price : 0;
            }
        }

        // OCN token balance for this user, using the same formula as the
        // user-facing dashboard (BalanceController::getBalance): mining balance
        // sum plus purchased tokens.
        $miningBalanceSum       = MiningBalanceSum::where('user_id', $user_id)
            ->whereNotNull('ocn_balance')
            ->sum('ocn_balance');
        $tokenBalance           = BuyToken::where('user_id', $user_id)->sum('get_token');
        $ocnBalance             = $miningBalanceSum + $tokenBalance;

        // Current OCN price, using the same formula as TradingController::getCurrentPrice.
        $buyTokenAll            = BuyToken::sum('usdt_amount');
        $totalSupply            = !empty($setting->total_supply) ? $setting->total_supply : 0;
        $liquidityTotalSupply   = !empty($setting->liquidity_total_supply) ? $setting->liquidity_total_supply : 0;
        $priceResult            = floatval($liquidityTotalSupply) + floatval($buyTokenAll);
        $currentPrice           = $totalSupply ? ($priceResult / $totalSupply) : 0;
        // The swap ledger table was never created in this database, so these
        // queries would throw SQLSTATE[42S02] and fail the whole payload.
        $swap_tran              = collect();
        $swap_type_2_frm        = $swap_type_2_to = $swap_type_1_frm = $swap_type_1_to = 0;
        $swaptype2to            = $swaptype1frm   = 0;

        if ($this->tableExists('swapHistory')) {
            $swap_tran              = SwapHistory::where('user_id', $user_id)->get();
            //user wise
            $swap_type_2_frm        = SwapHistory::where('user_id', $user_id)->where('type', 2)->sum(\DB::raw("REPLACE(frm_amount, ',', '')")); //USDT 
            $swap_type_2_to         = SwapHistory::where('user_id', $user_id)->where('type', 2)->sum(\DB::raw("REPLACE(to_amount, ',', '')")); //UIC 

            $swap_type_1_frm        = SwapHistory::where('user_id', $user_id)->where('type', 1)->sum(\DB::raw("REPLACE(frm_amount, ',', '')")); //UIC 
            $swap_type_1_to         = SwapHistory::where('user_id', $user_id)->where('type', 1)->sum(\DB::raw("REPLACE(to_amount, ',', '')")); //USDT 
            // without user
            $swaptype2to            = SwapHistory::where('type', 2)->sum(\DB::raw("REPLACE(to_amount, ',', '')")); //UIC 
            $swaptype1frm           = SwapHistory::where('type', 1)->sum(\DB::raw("REPLACE(frm_amount, ',', '')")); //UIC 
        }

        $row                    = User::find($user_id);
        $deposit                = Deposit::where('user_id', $user_id)->where('status', 1)->sum('deposit_amount');

        // The withdraw table stores the amount in `withdrawal_amount`; it has no
        // usd_amount / uic_amount columns, and every request is USDT (TRC20).
        $withdraw_usdt          = Withdraw::where('user_id', $user_id)->where('status', 1)->sum('withdrawal_amount');
        $withdraw_uic           = 0;

        $bot_bost               = \App\Models\UserBotHistory::where('user_id', $user_id)->sum('level_cost');
        $mining_bost            = \App\Models\UserMiningHistory::where('user_id', $user_id)->sum('level_cost');
        $trading                = \App\Models\Trade::where('user_id', $user_id)->whereIn('status', [0, 1])->sum('tradeAmount');
        $tradingComplete        = \App\Models\Trade::where('user_id', $user_id)->where('status', 1)->sum('return_amount');
        $buyToken               = \App\Models\BuyToken::where('user_id', $user_id)->sum('usdt_amount');
        $loanApproved           = (float) \App\Models\LoanRequest::where('user_id', $user_id)->where('status', 1)->sum('loan_value');
        $loanReturned           = (float) \App\Models\LoanReturn::where('user_id', $user_id)->where('status', 1)->sum('receivable_amount');
        $loanBalance            = $loanApproved - $loanReturned;
        $rewardAmount           = 0;
        if ($this->tableExists('reward_center_request') && $this->tableExists('rewards_centers_settings')) {
            $rewardAmount        = (float) DB::table('reward_center_request')
                ->join('rewards_centers_settings', 'reward_center_request.reward_center_id', '=', 'rewards_centers_settings.id')
                ->where('reward_center_request.user_id', $user_id)
                ->where('reward_center_request.status', 1)
                ->sum('rewards_centers_settings.value');
        }

        $reciv_usdt_amount      = 0;
        $usdtAmount             = 0;
        if ($this->tableExists('send_received')) {
            $reciv_usdt_amount  = SendReceived::where('receiver_user_id', $user_id)->where('wallet_type', 2)->sum('amount');
            $usdtAmount         = SendReceived::where('user_id', $user_id)->where('wallet_type', 2)->sum('amount');
        }
        $usdt_amount            = $deposit - $service_price - $bot_bost - $mining_bost - $trading - $buyToken - $withdraw_usdt + $tradingComplete + $loanBalance + $rewardAmount - $usdtAmount + $reciv_usdt_amount - $swap_type_2_frm + $swap_type_1_to;

        $row                    = User::where('id', $user_id)->first();
        $mining_amount          = User::where('status', 1)->sum('mining_amount');
        $uicAmount              = $mining_amount + $swap_type_2_to - $swap_type_1_frm + $adj_type_sum - $adj_type_minus;
        $uicAmountBalance       = $swaptype2to - $swaptype1frm;

        $circulatingSupply      = User::where('status', 1)->sum('mining_amount');
        $beganing_price         = $setting->beganing_price;
        $register_bonus         = $setting->register_bonus;
        $marketCap              = $setting->liquidity_total_supply * $beganing_price;

        $data['available_balance']        = !empty($row->available_balance) ? $row->available_balance : 0;
        $data['ocn_token']                = $ocnBalance;
        $data['ocn_current_price']        = number_format($currentPrice, 10, '.', '');

        if (!empty($user_id)) {
            $data['mining_amount']          = number_format($uicAmount, 2);
            $data['miningamount']           = $uicAmount;
        } else {
            $data['mining_amount']          = number_format($uicAmountBalance, 2);
            $data['miningamount']           = $uicAmountBalance;
        }

        $data['deposit_sum']            = $deposit;
        $data['usdt_amount']            = number_format($usdt_amount, 2); //USDT Amount
        $data['usdtamount']             = $usdt_amount; //USDT Amount
        $data['wallet_address']         = !empty($setting->crypto_wallet_address) ? $setting->crypto_wallet_address : "";
        $data['circulatingSupply']      = number_format($uicAmount, 2); //$circulatingSupply;
        $data['marketCap']              = $marketCap;
        $data['currentPrice']           = $beganing_price;
        $data['withdraw_usdt']          = $withdraw_usdt;
        $data['withdraw_uic']           = $withdraw_uic;
        $data['register_bonus']         = $register_bonus;
        $data['adj_type_sum']           = $adj_type_sum;
        $data['adj_type_minus']         = $adj_type_minus;
        $data['service_price']          = $service_price;
        $data['swap_tran']              = $swap_tran;

        return response()->json($data);
    }

    public function getBalance()
    {

        $active_matching        = MiningServicesBuyHistory::where('user_id', $this->userid)->first();
        $adj_type_sum           = ManualAdjustment::where('user_id', $this->userid)->where('adjustment_type', 1)->sum('adjustment_amount'); // adjustment_type==1 (Sum)
        $adj_type_minus         = ManualAdjustment::where('user_id', $this->userid)->where('adjustment_type', 2)->sum('adjustment_amount'); // adjustment_type==1 (Minus)

        $setting                = Setting::find(1)->first();

        $today_date             = date("Y-m-d");
        $service_price          = $active_matching && $active_matching->end_date >= $today_date ? (!empty($active_matching->service_price) ? $active_matching->service_price : 0) : 0;

        // The swap ledger table was never created in this database, so these
        // queries would throw SQLSTATE[42S02] and fail the whole payload.
        $swap_tran              = collect();
        $swap_type_2_frm        = $swap_type_2_to = $swap_type_1_frm = $swap_type_1_to = 0;
        $swaptype2to            = $swaptype1frm   = 0;

        if ($this->tableExists('swapHistory')) {
            $swap_type_2_frm        = SwapHistory::where('user_id', $this->userid)->where('type', 2)->sum(\DB::raw("REPLACE(frm_amount, ',', '')")); //USDT 
            $swap_type_2_to         = SwapHistory::where('user_id', $this->userid)->where('type', 2)->sum(\DB::raw("REPLACE(to_amount, ',', '')")); //UIC 

            $swap_type_1_frm        = SwapHistory::where('user_id', $this->userid)->where('type', 1)->sum(\DB::raw("REPLACE(frm_amount, ',', '')")); //UIC 
            $swap_type_1_to         = SwapHistory::where('user_id', $this->userid)->where('type', 1)->sum(\DB::raw("REPLACE(to_amount, ',', '')")); //USDT 
            // without user
            $swaptype2to            = SwapHistory::where('type', 2)->sum(\DB::raw("REPLACE(to_amount, ',', '')")); //UIC 
            $swaptype1frm           = SwapHistory::where('type', 1)->sum(\DB::raw("REPLACE(frm_amount, ',', '')")); //UIC 
        }

        $row                    = User::find($this->userid);
        $deposit                = Deposit::where('user_id', $this->userid)->where('status', 1)->sum('deposit_amount');

        $reciv_usdt_amount      = 0;
        $usdtAmount             = 0;
        if ($this->tableExists('send_received')) {
            $reciv_usdt_amount  = SendReceived::where('receiver_user_id', $this->userid)->where('wallet_type', 2)->sum('amount');
            $usdtAmount         = SendReceived::where('user_id', $this->userid)->where('wallet_type', 2)->sum('amount');
        }
        $usdt_amount            = $deposit - $service_price - $usdtAmount + $reciv_usdt_amount - $swap_type_2_frm + $swap_type_1_to;

        $row                    = User::where('id', $this->userid)->first();
        $mining_amount          = User::where('status', 1)->sum('mining_amount');
        $uicAmount              = $mining_amount + $swap_type_2_to - $swap_type_1_frm + $adj_type_sum - $adj_type_minus;
        $uicAmountBalance       = $swaptype2to - $swaptype1frm;

        $circulatingSupply      = User::where('status', 1)->sum('mining_amount');
        $beganing_price         = $setting->beganing_price;
        $marketCap              = $setting->liquidity_total_supply * $beganing_price;

        $data['available_balance']        = !empty($row->available_balance) ? $row->available_balance : 0;

        if (!empty($this->userid)) {
            $data['mining_amount']          = number_format($uicAmount, 2);
            $data['miningamount']           = $uicAmount;
        } else {
            $data['mining_amount']          = number_format($uicAmountBalance, 2);
            $data['miningamount']           = $uicAmountBalance;
        }

        $data['usdt_amount']            = number_format($usdt_amount, 2); //USDT Amount
        $data['usdtamount']             = $usdt_amount; //USDT Amount
        $data['wallet_address']         = !empty($setting->crypto_wallet_address) ? $setting->crypto_wallet_address : "";
        $data['circulatingSupply']      = number_format($uicAmount, 2); //$circulatingSupply;
        $data['marketCap']              = $marketCap;
        $data['currentPrice']           = $beganing_price;
        return response()->json($data);
    }

    public function addUserPaymentWallet(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'               => 'required',
            'wallet_address'     => 'required',

        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

       $data = array(
            'user_id'           => $this->userid,
            'name'              => $request->name,
            'wallet_address'    => $request->wallet_address,
        );

        UserPaymentAddress::insert($data);
        return response()->json(['message' => 'Successfully add your wallet address'], 200);
    }

    public function checkWalletType(Request $request)
    {

        $wallet_type         =  $request->wallet_type;
        $response       = app('App\Http\Controllers\User\UserController')->getBalance();
        if ($wallet_type == 1) {
            $uic_amount        = $response instanceof JsonResponse ? $response->getData(true)['mining_amount'] : 0;
            $data['amount']    = $uic_amount;
        }

        if ($wallet_type == 2) {
            $usdt_amount    = $response instanceof JsonResponse ? $response->getData(true)['usdt_amount'] : 0;
            $data['amount'] = $usdt_amount;
        }
        return response()->json($data);
    }

    public function me()
    {
        $me = auth('api')->user();
        return response()->json($me);
    }
    public function getCommunity()
    {

        try {
            $categories = Community::where('status', 1)->get();
            return response()->json($categories);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function adujustmentrow($id)
    {
        $row = ManualAdjustment::where('manual_adjustment.id', (int)$id)
            ->select('manual_adjustment.*', 'users.name', 'users.email')
            ->leftJoin('users', 'manual_adjustment.user_id', '=', 'users.id')
            ->first();
        $response = [
            'data' => $row,
            'message' => 'success'
        ];
        return response()->json($response, 200);
    }

    public function checkminusAmount()
    {

        $usersWithNegativeBalance = User::where('available_balance', '<', 0)->get();
        $response = [
            'data' => $usersWithNegativeBalance,
            'message' => 'success'
        ];
        return response()->json($response, 200);
    }

    public function saveRole(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $data = User::addEditRole($request->all());
        $response = [
            'data' => $data,
            'message' => 'success'
        ];
        return response()->json($response, 200);
    }
    public function getUsersList(Request $request)
    {
        $data = User::getUsersList($request->all());
        $response = [
            'data' => $data,
            'message' => 'success'
        ];
        return response()->json($response, 200);
    }

    public function getDepartmentList(Request $request)
    {
        try {
            $rows = User::allDepartment($request->all());
            $response = [
                'data' => $rows,
                'message' => 'success'
            ];
        } catch (\Throwable $th) {
            $response = [
                'data' => [],
                'message' => 'failed'
            ];
        }
        return response()->json($response, 200);
    }
    public function typeofdoucments(Request $request)
    {
        try {
            $rows = User::alltypedocutms($request->all());
            $response = [
                'data' => $rows,
                'message' => 'success'
            ];
        } catch (\Throwable $th) {
            $response = [
                'data' => [],
                'message' => 'failed'
            ];
        }
        return response()->json($response, 200);
    }
    public function getDesignationList(Request $request)
    {
        try {
            $rows = User::allDesignation($request->all());
            $response = [
                'data' => $rows,
                'message' => 'success'
            ];
        } catch (\Throwable $th) {
            $response = [
                'data' => [],
                'message' => 'failed'
            ];
        }
        return response()->json($response, 200);
    }
    public function getEmployeeList(Request $request)
    {
        try {
            $rows = User::allEmployee($request->all());
            $response = [
                'data' => $rows,
                'message' => 'success'
            ];
        } catch (\Throwable $th) {
            $response = [
                'data' => [],
                'message' => 'failed'
            ];
        }
        return response()->json($response, 200);
    }

    public function AllPartnerList(Request $request)
    {

        $page = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);

        // Get search query from the request
        $searchQuery    = $request->searchQuery;
        $selectedFilter = (int)$request->selectedFilter;
        // dd($selectedFilter);
        $query = User::orderBy('users.id', 'desc')
            ->join('rule', 'users.role_id', '=', 'rule.id')
            ->select('users.ref_id', 'users.inviteCode', 'users.register_ip', 'users.lastlogin_country', 'users.lastlogin_ip', 'users.created_at', 'users.role_id', 'users.id', 'users.id as userid', 'users.name', 'users.email', 'users.phone_number', 'users.show_password', 'users.status', 'rule.name as rulename');
        if ($searchQuery !== null) {
            $query->where('users.name', 'like', '%' . $searchQuery . '%');
        }

        if ($selectedFilter !== null) {

            $query->where('users.status', $selectedFilter);
        }
        $query->whereNotIn('users.role_id', [1]);
        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        $modifiedCollection = $paginator->getCollection()->map(function ($item) {

            $lastDeposit            = 100;
            $totalDeposit           = 120;
            $totalreward            = 5;
            $lastWithdraw           = 20;
            $total_withdraw         = 21;
            $totalexpance           = 30;
            $runningNumberofOrder   = 5;
            $orderAmount            = 75;
            $total_profit           = 10;
            $formula_result_1 = $totalDeposit + $totalreward + $total_profit;
            $formula_result_2 = $total_withdraw + $totalexpance + $orderAmount;
            $result           = $formula_result_1 - $formula_result_2;
            $refby            = User::where('id', $item->ref_id)->first();
            //$status  = 'Active';
            return [
                'id'            => $item->id,
                'userid'        => $item->userid,
                'name'          => substr($item->name, 0, 250),
                'rulename'      => substr($item->rulename, 0, 250),
                'email'         => $item->email,
                'created_at'    => date("d/m/Y H:i:s", strtotime($item->created_at)),
                'phone_number'  => $item->phone_number,
                'show_password' => $item->show_password,
                'lastDeposit'   => $lastDeposit,
                'totalDeposit'  => $totalDeposit,
                'reward'        => $totalreward,
                'lastWithdraw'  => $lastWithdraw,
                'total_withdraw' => $total_withdraw,
                'expance'       => $totalexpance,
                'balance'       => $result,
                'run_order'     => $runningNumberofOrder,
                'orderAmount'   => $orderAmount,
                'total_profit'  => $total_profit,
                'lastloginIp'   => $item->lastlogin_ip,
                'lastloginCountry' => $item->lastlogin_country,
                'register_ip'   => $item->register_ip,
                'inviteCode'    => $item->inviteCode,
                'name'          => $item->name,
                'refby'         => !empty($refby) ? $refby->name : "",
                'status'        => $item->status == 1 ? 'Active' : 'Inactive',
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

    public function allrolelist()
    {
        $activeRule = RuleModel::where('status', 1)->whereNot('id', 3)->get();
        return response()->json($activeRule);
    }
    public function allrolelistsInfo()
    {
        $activeRule = RuleModel::where('status', 1)->get();
        return response()->json($activeRule);
    }

    public function getRoleList(Request $request)
    {
        //RuleModel::all();

        $page = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);

        // Get search query from the request
        $searchQuery    = $request->searchQuery;
        $selectedFilter = (int)$request->selectedFilter;
        // dd($selectedFilter);
        $query = RuleModel::orderBy('rule.id', 'desc');
        if ($searchQuery !== null) {
            $query->where('rule.name', 'like', '%' . $searchQuery . '%');
        }

        if ($selectedFilter !== null) {

            $query->where('rule.status', $selectedFilter);
        }
        // $query->whereNotIn('users.role_id', [2]);
        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        $modifiedCollection = $paginator->getCollection()->map(function ($item) {
            return [
                'id'            => $item->id,
                'name'          => $item->name,
                'created_at'    => date("Y-M-d H:i:s", strtotime($item->created_at)),
                'updated_at'    => date("Y-M-d H:i:s", strtotime($item->updated_at)),
                'status'        => $item->status == 1 ? 'Active' : 'Inactive',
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

    public function getUserWiseCurrentBalance(Request $request)
    {
        $userid = $request->userid;
        $response       = app('App\Http\Controllers\Dropshipping\DropUserController')->getCurrentBalanceCheckAdminIndivUser($userid);
        $currentBalance = $response instanceof JsonResponse ? $response->getData(true)['current_balance'] : 0;
        return response()->json($currentBalance);
    }

    public function findUserDetails(Request $request)
    {

        $userid             = $request->id;
        $response           = app('App\Http\Controllers\User\UserController')->getBalances($userid);
        $usdt_amount        = $response instanceof JsonResponse ? $response->getData(true)['usdt_amount'] : 0;
        $uic_amount         = $response instanceof JsonResponse ? $response->getData(true)['mining_amount'] : 0;
        $deposit_amount     = $response instanceof JsonResponse ? $response->getData(true)['deposit_sum'] : 0;
        $withdraw_usdt      = $response instanceof JsonResponse ? $response->getData(true)['withdraw_usdt'] : 0;
        $withdraw_uic       = $response instanceof JsonResponse ? $response->getData(true)['withdraw_uic'] : 0;
        $airdrop            = $response instanceof JsonResponse ? $response->getData(true)['available_balance'] : 0;
        $ocn_token          = $response instanceof JsonResponse ? $response->getData(true)['ocn_token'] : 0;
        $ocn_current_price  = $response instanceof JsonResponse ? $response->getData(true)['ocn_current_price'] : 0;
        $register_bonus     = $response instanceof JsonResponse ? $response->getData(true)['register_bonus'] : 0;
        $adj_type_sum       = $response instanceof JsonResponse ? $response->getData(true)['adj_type_sum'] : 0;
        $adj_type_minus     = $response instanceof JsonResponse ? $response->getData(true)['adj_type_minus'] : 0;
        $swap_tran          = $response instanceof JsonResponse ? $response->getData(true)['swap_tran'] : "";

        // UnauthenticatedController::settingrowClient() does not exist in this
        // codebase, so the market figures come from the balance payload and the
        // setting row directly.
        $settingRow         = Setting::find(1);
        $circulatingSupply  = $response instanceof JsonResponse ? $response->getData(true)['circulatingSupply'] : 0;
        $marketCap          = $response instanceof JsonResponse ? $response->getData(true)['marketCap'] : 0;
        $currentPrice_top   = $ocn_current_price ?: ($response instanceof JsonResponse ? $response->getData(true)['currentPrice'] : 0);
        $maximum_supply     = $settingRow->maximum_supply ?? 0;
        $total_supply       = $settingRow->total_supply ?? 0;

        $commission_sum         = 0; //$commission_resp instanceof JsonResponse ? $commission_resp->getData(true)['commission_sum'] : 0; service_price
        $profit_amount          = 0; //Order::where('user_id', $request->id)->whereIn('order_status', [6])->sum('profit');

        $epense                 = MiningServicesBuyHistory::where('user_id', $request->id)->sum('service_price');

        // Loan summary for this user. Balance uses the exact same formula the
        // user-facing dashboard uses (LoanController::getAdminSendingLoan):
        // approved loan requests minus approved repayments.
        $loanApproved      = (float) LoanRequest::where('user_id', $userid)->where('status', 1)->sum('loan_value');
        $loanReturned      = (float) LoanReturn::where('user_id', $userid)->where('status', 1)->sum('receivable_amount');
        $loanPendingQuery  = LoanRequest::where('user_id', $userid)->where('status', 0);
        $loanPendingAmount = (float) $loanPendingQuery->sum('loan_value');
        $loanPendingCount  = (int) $loanPendingQuery->count();
        $loanRejectedCount = (int) LoanRequest::where('user_id', $userid)->where('status', 2)->count();
        $loanRequestCount  = (int) LoanRequest::where('user_id', $userid)->count();
        $loanBalance       = $loanApproved - $loanReturned;

        $item = User::join('rule', 'users.role_id', '=', 'rule.id')
            ->select(
                'users.doc_file', 'users.created_at', 'users.updated_at', 'users.lastlogin_datetime',
                'users.email_verified_at', 'users.wallet_balance', 'users.real_name', 'users.address',
                'users.gender', 'users.date_of_birth', 'users.inviteCode',
                'lastlogin_country', 'register_ip', 'lastlogin_ip', 'users.ref_id', 'users.telegram',
                'users.whtsapp', 'users.role_id', 'users.id', 'users.name', 'users.email',
                'users.phone_number', 'users.show_password', 'users.status', 'rule.name as rulename'
            )
            ->where('users.id', $request->id)
            ->first();

        $telegram       = !empty($item->telegram) ? $item->telegram : "None";
        $phone          = !empty($item->phone_number) ? $item->phone_number : "";
        $whatsapp       = !empty($item->whtsapp) ? $item->whtsapp : "None";
        $status         = $item->status == 1 ? 'Active' : "Inactive";
        $ref_id         = !empty($item->ref_id) ? $item->ref_id : "";
        $chkInviteUser  = User::where('id', $ref_id)->select('name', 'phone_number', 'email')->first();
        $registerIP     = $item->register_ip;
        $ipdat          = @json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=" . $registerIP));

        if (!function_exists('convertScientificToDecimal')) {
            function convertScientificToDecimal($value)
            {
                // Check if the value is in scientific notation
                if (stripos($value, 'e') !== false) {
                    list($base, $exponent) = explode('e', strtolower($value));
                    // Calculate the number of decimal places
                    $decimals = abs((int)$exponent);
                    $number = bcmul($base, bcpow(10, $exponent, $decimals + strlen($base)));
                    return rtrim(rtrim($number, '0'), '.');
                }
                return $value;
            }
        }

        $swaptran = [];
        foreach ($swap_tran as $v) {

            $toamount = $v['to_amount'];
            $extractSignificantDigits = function ($value) {
                if (is_numeric($value) && stripos($value, 'e') !== false) {
                    list($base, $exponent) = explode('e', strtolower($value));
                    return $base;
                }
                return $value;
            };
            $convertedToAmount = $extractSignificantDigits($toamount);
            //echo "Original: $toamount, Converted: $convertedAmount<br>";

            $swaptran[] = [
                'id'                           => $v['id'],
                'user_id'                      => $v['user_id'],
                'type'                         => $v['type'],
                'wallet_type_frm'              => $v['wallet_type_frm'],
                'wallet_type_to'               => $v['wallet_type_to'],
                'frm_amount'                   => number_format($v['frm_amount'], 2),
                'to_amount'                    => $convertedToAmount,
                'created_at'                   => date("d-m-Y H:i:s", strtotime($v['created_at'])),
            ];
        }

        // Format a DB timestamp; returns "" (not the 1970 epoch) when the
        // stored value is empty/invalid, because strtotime() returns false.
        $fmtTs = function ($value) {
            $ts = $value ? strtotime($value) : false;
            return $ts ? date("Y-M-d H:i:s", $ts) : "";
        };

        $data = [
            'marketCap'         => $marketCap,
            'currentPrice_top'  => $currentPrice_top,
            'maximum_supply'    => $maximum_supply,
            'total_supply'      => $total_supply,
            'circulatingSupply' => $circulatingSupply,
            'usdt_amount' => $usdt_amount,
            'uic_amount' => $uic_amount,
            'user_id'    => $item->id,
            'name'       => substr($item->name, 0, 250),
            'rulename'   => substr($item->rulename, 0, 250),
            'userInfo_1' => $item->name,
            'userInfo_2' => $phone,
            'userInfo_3' => $item->email,
            'userInfo_4' => $telegram,
            'userInfo_5' => $whatsapp,
            'invite_user_1' => ($chkInviteUser && !empty($chkInviteUser->name)) ? $chkInviteUser->name : "",
            'invite_user_2' => ($chkInviteUser && !empty($chkInviteUser->phone_number)) ? $chkInviteUser->phone_number : "",
            'invite_user_3' => ($chkInviteUser && !empty($chkInviteUser->email)) ? $chkInviteUser->email : "",
            'email'         => $item->email,
            'register_ip'   => $item->register_ip,
            'lastlogin_ip'  => $item->lastlogin_ip,
            'register_country'  => isset($ipdat->geoplugin_countryName) ? $ipdat->geoplugin_countryName : "",
            'lastlogin_country' => $item->lastlogin_country,
            'created_at'        => $fmtTs($item->created_at),
            'updated_at'        => $fmtTs($item->updated_at),
            'phone_number'      => $item->phone_number,
            'show_password'     => $item->show_password,
            'u_details_user_id'  => $item->id,

            'u_details_kyc'     => !empty($item->doc_file) ? url($item->doc_file) : "",
            'status'            => $status,
            'total_success_deposit'       => '$' . number_format($deposit_amount, 2),
            'total_success_withdraw'      =>  'UIC:' . number_format($withdraw_uic, 2) . ', USDT: ' . number_format($withdraw_usdt, 2),

            'total_airdrop'               => '$' . number_format($airdrop, 2),
            'ocn_token'                   => $ocn_token,
            'total_profit'                => '$' . number_format($profit_amount, 2),
            'total_commission'            => '$' . number_format($commission_sum, 2),

            'total_expense'               => '$' . number_format($epense, 2),
            'register_bonus'              => '$' . number_format($register_bonus, 2),
            'adj_type_sum'                => 'UIC: ' . number_format($adj_type_sum, 2),
            'adj_type_minus'              => 'UIC: ' . number_format($adj_type_minus, 2),

            // Loan summary (approved - repaid), plus the request breakdown.
            'loan_balance'                => number_format($loanBalance, 2),
            'loan_approved'               => number_format($loanApproved, 2),
            'loan_returned'               => number_format($loanReturned, 2),
            'loan_pending_amount'         => number_format($loanPendingAmount, 2),
            'loan_pending_count'          => $loanPendingCount,
            'loan_rejected_count'         => $loanRejectedCount,
            'loan_request_count'          => $loanRequestCount,

            // Extra account / profile information.
            'real_name'                   => !empty($item->real_name) ? $item->real_name : "",
            'address'                     => !empty($item->address) ? $item->address : "",
            'gender'                      => !empty($item->gender) ? $item->gender : "",
            'date_of_birth'               => !empty($item->date_of_birth) ? date("d-M-Y", strtotime($item->date_of_birth)) : "",
            'wallet_balance'              => number_format((float) $item->wallet_balance, 2),
            'lastlogin_datetime'          => $fmtTs($item->lastlogin_datetime),
            'email_verified'              => !empty($item->email_verified_at) ? 'Verified' : 'Not verified',
            'kyc_status'                  => !empty($item->doc_file) ? 'Submitted' : 'Not submitted',
            'invite_code'                 => !empty($item->inviteCode) ? $item->inviteCode : "",

            'swap_tran'                   => $swaptran,
        ];

        // dd($data);
        return response()->json($data);
    }

    public function allAgent(Request $request)
    {
        $page = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);

        // Get search query from the request
        $searchQuery    = trim((string) $request->input('searchQuery', ''));
        $selectedFilter = $request->input('selectedFilter', '');

        $query = User::orderBy('users.id', 'desc')
            ->join('rule', 'users.role_id', '=', 'rule.id')
            ->select('users.created_at', 'users.updated_at', 'users.remarks', 'users.lastlogin_datetime', 'lastlogin_country', 'register_ip', 'lastlogin_ip', 'users.ref_id', 'users.telegram', 'users.whtsapp', 'users.role_id', 'users.id', 'users.name', 'users.email', 'users.phone_number', 'users.show_password', 'users.status', 'rule.name as rulename');

        if ($searchQuery !== '') {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('users.name', 'like', '%' . $searchQuery . '%')
                    ->orWhere('users.email', 'like', '%' . $searchQuery . '%');
            });
        }

        if ($selectedFilter !== '' && $selectedFilter !== null) {
            $query->where('users.status', (int) $selectedFilter);
        }
        $query->where('users.role_id', 4);
        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        $modifiedCollection = $paginator->getCollection()->map(function ($item) {

            $status = $item->status == 1 ? 'Active' : "Inactive";

            return [
                'id'            => $item->id,
                'name'          => substr($item->name, 0, 250),
                'rulename'      => substr($item->rulename, 0, 250),
                'email'         => $item->email,
                'phone_number'  => $item->phone_number,
                'show_password' => $item->show_password,
                'remarks'       => !empty($item->remarks) ? $item->remarks : "",
                'status'        => $status,
                'created_at'    => $item->created_at,
                'lastlogin_datetime' => !empty($item->lastlogin_datetime) ? $item->lastlogin_datetime : "",
                'register_ip'   => $item->register_ip,
                'lastlogin_ip'  => $item->lastlogin_ip,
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

    public function allAdmin(Request $request)
    {

        $page = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);

        // Get search query from the request
        $searchQuery    = $request->searchQuery;
        $selectedFilter = (int)$request->selectedFilter;
        // dd($selectedFilter);
        $query = User::orderBy('users.id', 'desc')
            ->join('rule', 'users.role_id', '=', 'rule.id')
            ->select('users.created_at', 'users.updated_at', 'lastlogin_country', 'register_ip', 'lastlogin_ip', 'users.ref_id', 'users.telegram', 'users.whtsapp', 'users.role_id', 'users.id', 'users.name', 'users.email', 'users.phone_number', 'users.show_password', 'users.status', 'rule.name as rulename');
        if ($searchQuery !== null) {
            $query->where('users.name', 'like', '%' . $searchQuery . '%');
        }

        if ($selectedFilter !== null) {
            $query->where('users.status', $selectedFilter);
        }
        $query->where('users.role_id', 3);
        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        $modifiedCollection = $paginator->getCollection()->map(function ($item) {

            $status         = $item->status == 1  ? 'Active' : "None";
            $ref_id         = !empty($item->ref_id) ? $item->ref_id : ""; //$item->ref_id == 1  ? 'Active' : "None";
            $chkInviteUser  = User::where('id', $ref_id)->select('name', 'phone_number', 'email')->first();
            $registerIP     = $item->register_ip;
            $ipdat = @json_decode(file_get_contents(
                "http://www.geoplugin.net/json.gp?ip=" . $registerIP
            ));

            return [
                'id'            => $item->id,
                'name'          => substr($item->name, 0, 250),
                'rulename'      => substr($item->rulename, 0, 250),
                'email'         => $item->email,
                'phone_number'  => $item->phone_number,
                'show_password' => $item->show_password,
                'status'        => $status,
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
    public function allSuperAdmin(Request $request)
    {

        $page = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);

        // Get search query from the request
        $searchQuery    = $request->searchQuery;
        $selectedFilter = (int)$request->selectedFilter;
        // dd($selectedFilter);
        $query = User::orderBy('users.id', 'desc')
            ->join('rule', 'users.role_id', '=', 'rule.id')
            ->select('users.created_at', 'users.updated_at', 'lastlogin_country', 'register_ip', 'lastlogin_ip', 'users.ref_id', 'users.telegram', 'users.whtsapp', 'users.role_id', 'users.id', 'users.name', 'users.email', 'users.phone_number', 'users.show_password', 'users.status', 'rule.name as rulename');
        if ($searchQuery !== null) {
            $query->where('users.name', 'like', '%' . $searchQuery . '%');
        }

        if ($selectedFilter !== null) {
            $query->where('users.status', $selectedFilter);
        }
        $query->where('users.role_id', 1);
        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        $modifiedCollection = $paginator->getCollection()->map(function ($item) {

            $status         = $item->status == 1  ? 'Active' : "None";
            $ref_id         = !empty($item->ref_id) ? $item->ref_id : ""; //$item->ref_id == 1  ? 'Active' : "None";
            $chkInviteUser  = User::where('id', $ref_id)->select('name', 'phone_number', 'email')->first();
            $registerIP     = $item->register_ip;
            $ipdat = @json_decode(file_get_contents(
                "http://www.geoplugin.net/json.gp?ip=" . $registerIP
            ));

            return [
                'id'            => $item->id,
                'name'          => substr($item->name, 0, 250),
                'rulename'      => substr($item->rulename, 0, 250),
                'email'         => $item->email,
                'phone_number'  => $item->phone_number,
                'show_password' => $item->show_password,
                'status'        => $status,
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

    public function autocompleteUser(Request $request)
    {

        $query  = $request->query('query', ''); // Get the 'query' parameter from the request
        $roleId = $request->query('role_id');

        // Retrieve users whose email contains the search query, case-insensitive
        $usersQuery = User::where('email', 'LIKE', "%{$query}%");

        if ($roleId !== null && $roleId !== '') {
            $usersQuery->where('role_id', $roleId);
        }

        $users = $usersQuery->get(['id', 'name', 'email']);

        return response()->json($users); // Return the result as JSON

    }

    public function inactiveUser(Request $request)
    {

        $userId = $request->user_id;
        $data['status'] = 0;
        User::where('id', $userId)->update($data);
        return response()->json("Update successfully");
    }

    public function AllUsersList(Request $request)
    {

        $page = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);

        // Get search query from the request
        $searchQuery    = trim((string) $request->input('searchQuery', ''));
        $selectedFilter = $request->input('selectedFilter', '');

        $query = User::orderBy('users.id', 'desc')
            ->join('rule', 'users.role_id', '=', 'rule.id')
            ->select('users.created_at', 'users.updated_at', 'lastlogin_country', 'register_ip', 'lastlogin_ip', 'users.ref_id', 'users.telegram', 'users.whtsapp', 'users.role_id', 'users.id', 'users.name', 'users.email', 'users.phone_number', 'users.show_password', 'users.status', 'rule.name as rulename');

        // Partial search on email or name. Skipped when empty, otherwise an empty
        // string would be matched literally and return zero rows.
        if ($searchQuery !== '') {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('users.email', 'like', '%' . $searchQuery . '%')
                    ->orWhere('users.name', 'like', '%' . $searchQuery . '%')
                    ->orWhere('users.phone_number', 'like', '%' . $searchQuery . '%');
                if (ctype_digit($searchQuery)) {
                    $q->orWhere('users.id', (int) $searchQuery);
                }
            });
        }

        // Only filter on status when the caller actually sent a value.
        if ($selectedFilter !== '' && $selectedFilter !== null) {
            $query->where('users.status', (int) $selectedFilter);
        }
        $query->where('users.role_id', 2);
        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        // Status counts for the header tiles — same search term, ignoring the
        // status filter so both tiles always reflect the current search.
        $countsQuery = User::join('rule', 'users.role_id', '=', 'rule.id')
            ->where('users.role_id', 2);
        if ($searchQuery !== '') {
            $countsQuery->where(function ($q) use ($searchQuery) {
                $q->where('users.email', 'like', '%' . $searchQuery . '%')
                    ->orWhere('users.name', 'like', '%' . $searchQuery . '%')
                    ->orWhere('users.phone_number', 'like', '%' . $searchQuery . '%');
                if (ctype_digit($searchQuery)) {
                    $q->orWhere('users.id', (int) $searchQuery);
                }
            });
        }
        $activeCount   = (clone $countsQuery)->where('users.status', 1)->count();
        $inactiveCount = (clone $countsQuery)->where('users.status', 0)->count();

        // Format a DB timestamp; returns "" (not the 1970 epoch) when the
        // stored value is empty/invalid, because strtotime() returns false.
        $fmtTs = function ($value) {
            $ts = $value ? strtotime($value) : false;
            return $ts ? date("Y-M-d H:i:s", $ts) : "";
        };

        $modifiedCollection = $paginator->getCollection()->map(function ($item) use ($fmtTs) {

            $telegram       = !empty($item->telegram) ? $item->telegram : "None";
            $phone          = !empty($item->phone_number) ? $item->phone_number : "";
            $whtsapp        = !empty($item->whtsapp) ? $item->whtsapp : "None";
            $status         = $item->status == 1  ? 'Active' : "Inactive";
            $ref_id         = !empty($item->ref_id) ? $item->ref_id : ""; //$item->ref_id == 1  ? 'Active' : "None";
            $chkInviteUser  = User::where('id', $ref_id)->select('name', 'phone_number', 'email')->first();
            $registerIP     = $item->register_ip;
            $ipdat = @json_decode(file_get_contents(
                "http://www.geoplugin.net/json.gp?ip=" . $registerIP
            ));

            return [
                'id'            => $item->id,
                'role_id'       => $item->role_id,
                'name'          => substr($item->name, 0, 250),
                'rulename'      => substr($item->rulename, 0, 250),
                'userInfo_1'    => "Name:" . $item->name,
                'userInfo_2'    => "Phone:" . $phone,
                'userInfo_3'    => "Email:" . $item->email,
                'userInfo_4'    => "Telegram:" . $telegram,
                'userInfo_5'    => "WhatsApp:" . $whtsapp,
                'invite_user_1' => ($chkInviteUser && !empty($chkInviteUser->name)) ? "Name:" . $chkInviteUser->name : "",
                'invite_user_2' => ($chkInviteUser && !empty($chkInviteUser->phone_number)) ? "Cell Phone:" . $chkInviteUser->phone_number : "",
                'invite_user_3' => ($chkInviteUser && !empty($chkInviteUser->email)) ? "Email:" . $chkInviteUser->email : "",
                'referrer_name'  => ($chkInviteUser && !empty($chkInviteUser->name)) ? $chkInviteUser->name : "",
                'referrer_email' => ($chkInviteUser && !empty($chkInviteUser->email)) ? $chkInviteUser->email : "",
                'email'         => $item->email,
                'register_ip'   => $item->register_ip,
                'lastlogin_ip'  => $item->lastlogin_ip,

                'register_country'   => !empty($ipdat->geoplugin_countryName) ? $ipdat->geoplugin_countryName : "",
                'lastlogin_country'  => !empty($item->lastlogin_country) ?: "",

                'created_at'  => $fmtTs($item->created_at),
                'updated_at'  => $fmtTs($item->updated_at),

                'phone_number'  => $item->phone_number,
                'show_password' => $item->show_password,
                'status'        => $status,
            ];
        });

        // Return the modified collection along with pagination metadata
        return response()->json([
            'data' => $modifiedCollection,
            'current_page' => $paginator->currentPage(),
            'total_pages' => $paginator->lastPage(),
            'total_records' => $paginator->total(),
            'active_records' => $activeCount,
            'inactive_records' => $inactiveCount,
        ], 200);
    }

    public function getNotifications(Request $request)
    {

        $page = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);

        // Get search query from the request
        $searchQuery    = $request->searchQuery;
        $selectedFilter = (int)$request->selectedFilter;
        // dd($selectedFilter);
        $query = Notification::orderBy('id', 'desc');

        if ($searchQuery !== null) {
            //$query->where('users.email', 'like', '%' . $searchQuery . '%');
            $query->where('notification.name', $searchQuery);
        }

        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);
        $modifiedCollection = $paginator->getCollection()->map(function ($item) {

            return [
                'id'            => $item->id,
                'name'          => substr($item->name, 0, 250),
                'created_at'  => date("Y-M-d H:i:s", strtotime($item->created_at)), //$item->created_at,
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

    public function allemployeeType(Request $request)
    {
        try {
            $rows = User::allEmpType($request->all());
            $response = [
                'data' => $rows,
                'message' => 'success'
            ];
        } catch (\Throwable $th) {
            $response = [
                'data' => [],
                'message' => 'failed'
            ];
        }
        return response()->json($response, 200);
    }

    public function editUserId($id)
    {
        $data = User::checkUserRow($id);

        $response = [
            'data' => $data,
            'dataImg'  => !empty($data->image) ? url($data->image) : "",
            'doc_file' => !empty($data->doc_file) ? url($data->doc_file) : "",
            'message'  => 'success'
        ];
        return response()->json($response, 200);
    }
    public function employeeRow($id)
    {
        $data = User::checkEmployeRow($id);
        $response = [
            'data'                   => $data,
            'image'                  => !empty($data->image) ? url($data->image) : "",
            'type_of_doc'            => !empty($data->type_of_doc) ? url($data->type_of_doc) : "",
            'passport_upload_docs'   => !empty($data->passport_upload_docs) ? url($data->passport_upload_docs) : "",
            'visa_upload_documents'  => !empty($data->visa_upload_documents) ? url($data->visa_upload_documents) : "",
            'euss_upload_documents'  => !empty($data->euss_upload_documents) ? url($data->euss_upload_documents) : "",
            'nid_upload_documents'   => !empty($data->nid_upload_documents) ? url($data->nid_upload_documents) : "",
            'other_upload_documents' => !empty($data->other_upload_documents) ? url($data->other_upload_documents) : "",
            'message' => 'success'
        ];

        return response()->json($response, 200);
    }

    public function selectOrganisationProfile()
    {
        $email = auth('api')->user()->email;
        $data       = User::orgProfile();
        //dd($data);
        $data_two   = User::orgProfiletwo();
        $data_three = User::orgProfilethree();

        $response = [
            'data'                => $data,
            'email'               => $email,
            'data_two'            => $data_two,
            'data_three'          => $data_three,
            'your_logo'           => !empty($data->your_logo) ? url($data->your_logo) : "",
            'auth_person_prof_id' => !empty($data->auth_person_prof_id) ? url($data->auth_person_prof_id) : "",
            'level_1_prof_id'     => !empty($data->level_1_prof_id) ? url($data->level_1_prof_id) : "",
            'key_contact_prof_id' => !empty($data->key_contact_prof_id) ? url($data->key_contact_prof_id) : "",
            'data_three_docs_1'     => !empty($data_three->type_of_doc_1) ? url($data_three->type_of_doc_1) : "",
            'data_three_docs_2'     => !empty($data_three->type_of_doc_2) ? url($data_three->type_of_doc_2) : "",
            'data_three_docs_3'     => !empty($data_three->type_of_doc_3) ? url($data_three->type_of_doc_3) : "",
            'data_three_docs_4'     => !empty($data_three->type_of_doc_4) ? url($data_three->type_of_doc_4) : "",
            'data_three_docs_5'     => !empty($data_three->type_of_doc_5) ? url($data_three->type_of_doc_5) : "",
            'data_three_docs_6'     => !empty($data_three->type_of_doc_6) ? url($data_three->type_of_doc_6) : "",
            'data_three_docs_7'     => !empty($data_three->type_of_doc_7) ? url($data_three->type_of_doc_7) : "",
            'data_three_docs_8'     => !empty($data_three->type_of_doc_8) ? url($data_three->type_of_doc_8) : "",
            'data_three_docs_9'     => !empty($data_three->type_of_doc_9) ? url($data_three->type_of_doc_9) : "",
            'data_three_docs_10'    => !empty($data_three->type_of_doc_10) ? url($data_three->type_of_doc_10) : "",
            'data_three_docs_11'    => !empty($data_three->type_of_doc_11) ? url($data_three->type_of_doc_11) : "",
            'data_three_docs_12'    => !empty($data_three->type_of_doc_12) ? url($data_three->type_of_doc_12) : "",
            'data_three_docs_13'    => !empty($data_three->type_of_doc_13) ? url($data_three->type_of_doc_13) : "",
            'data_three_docs_14'    => !empty($data_three->type_of_doc_14) ? url($data_three->type_of_doc_14) : "",
            'data_three_docs_15'    => !empty($data_three->type_of_doc_15) ? url($data_three->type_of_doc_15) : "",
            'data_three_docs_16'    => !empty($data_three->type_of_doc_16) ? url($data_three->type_of_doc_16) : "",
            'data_three_docs_17'    => !empty($data_three->type_of_doc_17) ? url($data_three->type_of_doc_17) : "",
            'data_three_docs_18'    => !empty($data_three->type_of_doc_18) ? url($data_three->type_of_doc_18) : "",
            'message' => 'success'
        ];
        //dd($response);
        return response()->json($response, 200);
    }

    public function roleCheck($id)
    {
        $data = User::checkRoleRow($id);
        $response = [
            'data' => $data,
            'message' => 'success'
        ];
        return response()->json($response, 200);
    }
    public function departmentCheck($id)
    {
        $data = User::checkDepartmentRow($id);
        $response = [
            'data' => $data,
            'message' => 'success'
        ];
        return response()->json($response, 200);
    }
    public function designationCheck($id)
    {
        $data = User::checkDesignationRow($id);
        $response = [
            'data' => $data,
            'message' => 'success'
        ];
        return response()->json($response, 200);
    }
    public function checkUserDetails($id)
    {
        $data = User::checkRoleRow($id);
        $response = [
            'data' => $data,
            'message' => 'success'
        ];
        return response()->json($response, 200);
    }
    public function getCountry()
    {
        $data = User::countryList();
        $response = [
            'data' => $data,
            'message' => 'success'
        ];
        return response()->json($response, 200);
    }
    public function getTime()
    {
        $data = User::getTimes();
        $response = [
            'data' => $data,
            'message' => 'success'
        ];
        return response()->json($response, 200);
    }
    public function inactiveEmployee()
    {
        $data = User::inactiveEmployees();
        $response = [
            'data' => $data,
            'message' => 'success'
        ];
        return response()->json($response, 200);
    }
    public function saveDepartment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $data = array(
            'name'     => !empty($request->name) ? $request->name : "",
            'entry_by' => $this->userid,
            'status'   => $request->status,
        );
        if (empty($request->id)) {
            $id = DB::table('department')->insertGetId($data);
        } else {
            $id = $request->id;
            DB::table('department')->where('id', $request->id)->update($data);
        }
        $response = [
            'message' => 'User register successfully insert UserID:' . $id
        ];
        return response()->json($response);
    }
    public function saveDesignation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $data = array(
            'name' => !empty($request->name) ? $request->name : "",
            'entry_by' => $this->userid,
            'status' => $request->status,
        );
        if (empty($request->id)) {
            $id = DB::table('designation')->insertGetId($data);
        } else {
            $id = $request->id;
            DB::table('designation')->where('id', $request->id)->update($data);
        }
        $response = [
            'message' => 'Successfull:' . $id,
        ];
        return response()->json($response);
    }

    public function updateUserProfileImg(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            //'file'    => 'required',
            'file' => 'required|image|mimes:jpeg,png,jpg,gif', // Adjust max file size as needed
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        if (!empty($request->file('file'))) {
            $files = $request->file('file');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['image'] = $file_url;
            DB::table('users')->where('id', $this->userid)->update($data);
            $response = [
                'dataImg' => !empty($file_url) ? url($file_url) : "",
                'message' => 'success'
            ];
        } else {
            $response = [
                'dataImg' =>  "",
                'message' => 'failed'
            ];
        }
        return response()->json($response);
    }

    public function updateUser(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'role_id'    => 'required',
            'name'       => 'required',
            'phone'      => 'required',
            'email'      => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::find($this->userid);
        if ($request->email === $user->email) {
            // $unqie=uniqid();
            //  $email= $request->email.$unqie;
        } else {
            $email = $request->email;
        }

        $data['role_id']        = !empty($request->role_id) ? $request->role_id : "";
        $data['name']           = !empty($request->name) ? $request->name : "";
        $data['address']        = !empty($request->addres) ? $request->addres : "";
        $data['phone_number']   = !empty($request->phone) ? $request->phone : "";
        $data['email']          = $email;
        $data['status']         = !empty($request->status) ? $request->status : "";
        $data['remarks']        = $request->remarks ?? "";
        $data['entry_by']       = !empty($request->entry_by) ? $request->entry_by : "";

        if (!empty($request->file('file'))) {
            $files = $request->file('file');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['image'] = $file_url;
        }

        DB::table('users')->where('id', $request->id)->update($data);
        $response = [
            'message' => 'User register successfully insert UserID:',
        ];
        return response()->json($response);
    }

    public function sendUserManualAdjst(Request $request)
    {

        //dd($request->all());
        $validator = Validator::make($request->all(), [
            'userId'             => 'required',
            'adjustment_type'   => 'required',
            'adjustment_amount' => 'required',
            'detailed_remarks'  => 'required',

        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $data = array(
            'user_id'           => !empty($request->userId) ? $request->userId : "",
            'adjustment_type'   => !empty($request->adjustment_type) ? $request->adjustment_type : "",
            'adjustment_amount' => !empty($request->adjustment_amount) ? $request->adjustment_amount : "",
            'detailed_remarks'  => !empty($request->detailed_remarks) ? $request->detailed_remarks : "",
            // 'status'        => $request->status,
            'entry_by'      => $this->userid,
        );

        $last_id = ManualAdjustment::insertGetId($data);

        if ($request->adjustment_type == 1) {
            $expData['operation_type']      =  "Debited";
            $expData['charge_description']  =  "$request->detailed_remarks [ID: $last_id] ";
        }

        if ($request->adjustment_type == 2) {
            $expData['operation_type']      =  "Credited";
            $expData['charge_description']  =  "$request->detailed_remarks [ID: $last_id] ";
        }

        $expData['user_id']             =  $request->userId;
        $expData['operation_amount']    =  $request->adjustment_amount;
        $expData['operation_date']      =  date("Y-m-d");
        //dd($expData);
        ExpenseHistory::insertGetId($expData);

        $response = [
            'message' => 'Adjustment Done:' . $last_id
        ];
        return response()->json($response);
    }

    public function deleteManualAdjusment(Request $request)
    {

        $row =  ManualAdjustment::where('id', $request->id)->first();
        $data = array(
            'delete_adj_id'     => $row->id,
            'user_id'           => $row->user_id,
            'adjustment_type'   => $row->adjustment_type,
            'adjustment_amount' => $row->adjustment_amount,
            'detailed_remarks'  => $row->detailed_remarks,
            'entry_by'          => $row->entry_by,
            'delete_by'         => $this->userid,
        );
        // ManualAdjustmentDelete::insertGetId($data);

        $manualAdjustment = ManualAdjustment::find($request->id);
        if ($manualAdjustment) {
            // Delete the record
            $manualAdjustment->delete();
        }
        $response = [
            'message' => 'Successfully delete.',
        ];
        return response()->json($response);
    }

    public function deletewithdrawalAddress(Request $request)
    {

        $manualAdjustment = WalletAddress::find($request->id);
        if ($manualAdjustment) {
            // Delete the record
            $manualAdjustment->delete();
        }
        $response = [
            'message' => 'Successfully delete.',
        ];
        return response()->json($response);
    }

    public function deleteNotification($id)
    {

        $manualAdjustment = Notification::find($id);
        if ($manualAdjustment) {
            // Delete the record
            $manualAdjustment->delete();
        }
        $response = [
            'message' => 'Successfully delete.',
        ];
        return response()->json($response);
    }

    public function editsendUserManualAdjst(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'userId'             => 'required',
            'adjustment_type'   => 'required',
            'adjustment_amount' => 'required',
            'detailed_remarks'  => 'required',

        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $data = array(
            'user_id'           => !empty($request->userId) ? $request->userId : "",
            'adjustment_type'   => !empty($request->adjustment_type) ? $request->adjustment_type : "",
            'adjustment_amount' => !empty($request->adjustment_amount) ? $request->adjustment_amount : "",
            'detailed_remarks'  => !empty($request->detailed_remarks) ? $request->detailed_remarks : "",
            // 'status'        => $request->status,
            'entry_by'      => $this->userid,
        );

        $manualAdjustment = ManualAdjustment::find($request->id);
        if ($manualAdjustment) {
            $manualAdjustment->update($data);
        }
        $response = [
            'message' => 'Adjustment update done:',
        ];
        return response()->json($response);
    }

    public function saveUser(Request $request)
    {
        //dd($request->all());
        $validator = Validator::make($request->all(), [
            'role_id'    => 'required',
            'name'       => 'required',
            'phone'      => 'required',
            'email'      => 'required|email',
            // 'email' => 'required|email|unique:users',
            'password' => 'min:2|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:2'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $data = array(
            'role_id'       => !empty($request->role_id) ? $request->role_id : "",
            'name'          => !empty($request->name) ? $request->name : "",
            'address'       => !empty($request->address) ? $request->address : "",
            'phone_number'  => !empty($request->phone) ? $request->phone : "",
            'email'         => !empty($request->email) ? $request->email : "",
            'password'      => !empty($request->password) ? Hash::make($request->password) : "",
            'show_password' => !empty($request->password) ? $request->password : "",
            'status'        => $request->status,
            'entry_by'      => $this->userid,
        );
        if (!empty($request->file('file'))) {
            $files = $request->file('file');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['image'] = $file_url;
        }

        if (empty($request->id)) {
            $userId = DB::table('users')->insertGetId($data);
        } else {
            $userId = $request->id;
            DB::table('users')->where('id', $request->id)->update($data);
        }
        $response = [
            'message' => 'User register successfully insert UserID:' . $userId
        ];
        return response()->json($response);
    }
    public function assignToUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role_id'    => 'required',
            'employee_id' => 'required',
            'name'       => 'required',
            'phone'      => 'required',
            'email'      => 'required|email',
            // 'email' => 'required|email|unique:users',
            'password' => 'min:2|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:2'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $data = array(
            'role_id'       => !empty($request->role_id) ? $request->role_id : "",
            'employee_id'   => !empty($request->employee_id) ? $request->employee_id : "",
            'name'          => !empty($request->name) ? $request->name : "",
            'address'       => !empty($request->address) ? $request->address : "",
            'phone_number'  => !empty($request->phone) ? $request->phone : "",
            'email'         => !empty($request->email) ? $request->email : "",
            'password'      => !empty($request->password) ? Hash::make($request->password) : "",
            'show_password' => $request->password,
            'status'        => $request->status,
            'entry_by'      => $this->userid,
        );
        if (!empty($request->file('file'))) {
            $files = $request->file('file');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['image'] = $file_url;
        }

        $userId = DB::table('users')->insertGetId($data);

        // if (empty($request->id)) {
        //     $userId = DB::table('users')->insertGetId($data);
        // } else {
        //     $userId = $request->id;
        //     DB::table('users')->where('id', $request->id)->update($data);
        // }
        $response = [
            'message' => 'Successfully Assign to User. UserID:' . $userId
        ];
        return response()->json($response);
    }
    public function saveEmployee(Request $request)
    {
        ///dd($request->all());
        $validator = Validator::make($request->all(), [
            //'name'              => 'required',
            'phone'             => 'required',
            'age'               => 'required',
            'email'             => 'required|email',
            'gender'            => 'required',
            'joning_date'       => 'required',
            'date_of_birth'     => 'required',
            'department_id'     => 'required',
            'designation_id'    => 'required',
            'salary'            => 'required',
            'marital_status'    => 'required',
            'employee_code'     => 'required',
            'first_name'        => 'required',
            'middle_name'       => 'required',
            'last_name'         => 'required',
            'country_id'        => 'required',
            'employee_type'     => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $data = array(
            'name'             => "$request->first_name $request->middle_name $request->last_name",
            'email'            => !empty($request->email) ? $request->email : "",
            'address'          => !empty($request->address) ? $request->address : "",
            'phone'            => !empty($request->phone) ? $request->phone : "",
            'department_id'    => !empty($request->department_id) ? $request->department_id : "",
            'designation_id'   => !empty($request->designation_id) ? $request->designation_id : "",
            'salary'           => !empty($request->salary) ? $request->salary : "",
            'employee_code'    => !empty($request->employee_code) ? $request->employee_code : "",
            'first_name'       => !empty($request->first_name) ? $request->first_name : "",
            'middle_name'      => !empty($request->middle_name) ? $request->middle_name : "",
            'last_name'        => !empty($request->last_name) ? $request->last_name : "",
            'ni_no'            => !empty($request->ni_no) ? $request->ni_no : "",
            'marital_status'   => !empty($request->marital_status) ? $request->marital_status : "",
            'country_id'           => !empty($request->country_id) ? $request->country_id : "",
            'employee_type'        => !empty($request->employee_type) ? $request->employee_type : "",
            'date_of_confirmation' => !empty($request->date_of_confirmation) ? $request->date_of_confirmation : "",
            'contact_start_date'   => !empty($request->contact_start_date) ? $request->contact_start_date : "",
            'contact_end_date'     => !empty($request->contact_end_date) ? $request->contact_end_date : "",
            'job_location'         => !empty($request->job_location) ? $request->job_location : "",
            'reporting_authority'  => !empty($request->reporting_authority) ? $request->reporting_authority : "",
            'leave_sanction_auth'  => !empty($request->leave_sanction_auth) ? $request->leave_sanction_auth : "",
            'education_details'    => !empty($request->education_details) ? $request->education_details : "",
            'job_details'          => !empty($request->job_details) ? $request->job_details : "",
            'key_respons'          => !empty($request->key_respons) ? $request->key_respons : "",
            'age'                  => !empty($request->age) ? $request->age : "",
            'joning_date'          => !empty($request->joning_date) ? date("Y-m-d", strtotime($request->joning_date)) : "",
            'date_of_birth'        => !empty($request->date_of_birth) ? date("Y-m-d", strtotime($request->date_of_birth)) : "",
            'gender'               => !empty($request->gender) ? $request->gender : "",
            'status'               => $request->status,
            'training_details'     => !empty($request->training_details) ? $request->training_details : "",
            //Emgergency
            'emger_contact_name'   => !empty($request->emger_contact_name) ? $request->emger_contact_name : "",
            'emger_email'          => !empty($request->emger_email) ? $request->emger_email : "",
            'emger_contact_no'     => !empty($request->emger_contact_no) ? $request->emger_contact_no : "",
            'emger_address'        => !empty($request->emger_address) ? $request->emger_address : "",
            //Certificate
            'certifi_title'        => !empty($request->certifi_title) ? $request->certifi_title : "",
            'certifi_license_number' => !empty($request->certifi_license_number) ? $request->certifi_license_number : "",
            'certifi_start_date'   => !empty($request->certifi_start_date) ? $request->certifi_start_date : "",
            'certifi_end_date'     => !empty($request->certifi_end_date) ? $request->certifi_end_date : "",
            //Contact
            'contact_info_post_code'   => !empty($request->contact_info_post_code) ? $request->contact_info_post_code : "",
            'contact_info_address'     => !empty($request->contact_info_address) ? $request->contact_info_address : "",
            'contact_info_address_1'   => !empty($request->contact_info_address_1) ? $request->contact_info_address_1 : "",
            'contact_info_address_2'   => !empty($request->contact_info_address_2) ? $request->contact_info_address_2 : "",
            'contact_info_address_3'   => !empty($request->contact_info_address_3) ? $request->contact_info_address_3 : "",
            'contact_info_city_country' => !empty($request->contact_info_city_country) ? $request->contact_info_city_country : "",
            'contact_info_country_id'  => !empty($request->contact_info_country_id) ? $request->contact_info_country_id : "",
            'certifi_title'            => !empty($request->certifi_title) ? $request->certifi_title : "",
            //Pass
            'pass_no'                 => !empty($request->pass_no) ? $request->pass_no : "",
            'pass_nationality'        => !empty($request->pass_nationality) ? $request->pass_nationality : "",
            'pass_place_birth'        => !empty($request->pass_place_birth) ? $request->pass_place_birth : "",
            'pass_issued_by'          => !empty($request->pass_issued_by) ? $request->pass_issued_by : "",
            'pass_date'               => !empty($request->pass_date) ? $request->pass_date : "",
            'pass_expire_date'        => !empty($request->pass_expire_date) ? $request->pass_expire_date : "",
            'pass_review_date'        => !empty($request->pass_review_date) ? $request->pass_review_date : "",
            'contact_info_post_code'  => !empty($request->contact_info_post_code) ? $request->contact_info_post_code : "",
            //VISA
            'visa_brp_np'              => !empty($request->visa_brp_np) ? $request->visa_brp_np : "",
            'visa_nationality'         => !empty($request->visa_nationality) ? $request->visa_nationality : "",
            'visa_country_residence'   => !empty($request->visa_country_residence) ? $request->visa_country_residence : "",
            'visa_issuedby'            => !empty($request->visa_issuedby) ? $request->visa_issuedby : "",
            'visa_issued_date'         => !empty($request->visa_issued_date) ? $request->visa_issued_date : "",
            'visa_expire_date'         => !empty($request->visa_expire_date) ? $request->visa_expire_date : "",
            'visa_eligbible_review_date' => !empty($request->visa_eligbible_review_date) ? $request->visa_eligbible_review_date : "",
            'visa_current_yesno'       => !empty($request->visa_current_yesno) ? $request->visa_current_yesno : "",
            'visa_remarks'             => !empty($request->visa_remarks) ? $request->visa_remarks : "",
            //ESS
            'ess_ref_no'               => !empty($request->ess_ref_no) ? $request->ess_ref_no : "",
            'ess_nationality'          => !empty($request->ess_nationality) ? $request->ess_nationality : "",
            'ess_issued_by'            => !empty($request->ess_issued_by) ? $request->ess_issued_by : "",
            'ess_issued_date'          => !empty($request->ess_issued_date) ? $request->ess_issued_date : "",
            'ess_expire_date'          => !empty($request->ess_expire_date) ? $request->ess_expire_date : "",
            'ess_eligible_review_date' => !empty($request->ess_eligible_review_date) ? $request->ess_eligible_review_date : "",
            'ess_current_visa'         => !empty($request->ess_current_visa) ? $request->ess_current_visa : "",
            'ess_remarks'              => !empty($request->ess_remarks) ? $request->ess_remarks : "",
            //NID
            'nid_number'               => !empty($request->nid_number) ? $request->nid_number : "",
            'nid_nationality'          => !empty($request->nid_nationality) ? $request->nid_nationality : "",
            'nid_country_residence'    => !empty($request->nid_country_residence) ? $request->nid_country_residence : "",
            'nid_issue_date'           => !empty($request->nid_issue_date) ? $request->nid_issue_date : "",
            'nid_expire_date'          => !empty($request->nid_expire_date) ? $request->nid_expire_date : "",
            'nid_eli_review_date'      => !empty($request->nid_eli_review_date) ? $request->nid_eli_review_date : "",
            'nid_current_visa'         => !empty($request->nid_current_visa) ? $request->nid_current_visa : "",
            'nid_remarks'              => !empty($request->nid_remarks) ? $request->nid_remarks : "",
            //Othres
            'others_doc_name'          => !empty($request->others_doc_name) ? $request->others_doc_name : "",
            'others_ref_name'          => !empty($request->others_ref_name) ? $request->others_ref_name : "",
            'others_nationality'       => !empty($request->others_nationality) ? $request->others_nationality : "",
            'others_issue_date'        => !empty($request->others_issue_date) ? $request->others_issue_date : "",
            'others_expire_date'       => !empty($request->others_expire_date) ? $request->others_expire_date : "",
            'others_eligb_review_date' => !empty($request->others_eligb_review_date) ? $request->others_eligb_review_date : "",
            'others_visa_sts'          => !empty($request->others_visa_sts) ? $request->others_visa_sts : "",
            'others_remarks'           => !empty($request->others_remarks) ? $request->others_remarks : "",
            //Pay
            'pay_group'                => !empty($request->pay_group) ? $request->pay_group : "",
            'pay_annual_pay'           => !empty($request->pay_annual_pay) ? $request->pay_annual_pay : "",
            'pay_wedges_pay_mode'      => !empty($request->pay_wedges_pay_mode) ? $request->pay_wedges_pay_mode : "",
            'pay_payment_type'         => !empty($request->pay_payment_type) ? $request->pay_payment_type : "",
            'pay_basic_daily_wedges'   => !empty($request->pay_basic_daily_wedges) ? $request->pay_basic_daily_wedges : "",
            'pay_min_working_hour'     => !empty($request->pay_min_working_hour) ? $request->pay_min_working_hour : "",
            'pay_tax_code'             => !empty($request->pay_tax_code) ? $request->pay_tax_code : "",
            'pay_tax_ref'              => !empty($request->pay_tax_ref) ? $request->pay_tax_ref : "",
            'pay_percentage'           => !empty($request->pay_percentage) ? $request->pay_percentage : "",
            'pay_payment_mode'         => !empty($request->pay_payment_mode) ? $request->pay_payment_mode : "",
            'pay_bank_name'            => !empty($request->pay_bank_name) ? $request->pay_bank_name : "",
            'pay_branch_name'          => !empty($request->pay_branch_name) ? $request->pay_branch_name : "",
            'pay_account_no'           => !empty($request->pay_account_no) ? $request->pay_account_no : "",
            'pay_sort_code'            => !empty($request->pay_sort_code) ? $request->pay_sort_code : "",
            'pay_remarks'              => !empty($request->pay_remarks) ? $request->pay_remarks : "",
            //Payment
            'payment_da'               => !empty($request->payment_da) ? $request->payment_da : "",
            'payment_hra'              => !empty($request->payment_hra) ? $request->payment_hra : "",
            'payment_conven_ta'        => !empty($request->payment_conven_ta) ? $request->payment_conven_ta : "",
            'payment_perfomance'       => !empty($request->payment_perfomance) ? $request->payment_perfomance : "",
            'payment_monthly_al'       => !empty($request->payment_monthly_al) ? $request->payment_monthly_al : "",
            //NI
            'ni_dedu_da'               => !empty($request->ni_dedu_da) ? $request->ni_dedu_da : "",
            'ni_dedu_hra'              => !empty($request->ni_dedu_hra) ? $request->ni_dedu_hra : "",
            'ni_dedu_conven_ta'        => !empty($request->ni_dedu_conven_ta) ? $request->ni_dedu_conven_ta : "",
            'ni_dedu_perfomance'       => !empty($request->ni_dedu_perfomance) ? $request->ni_dedu_perfomance : "",
            'ni_dedu_monthly_al'       => !empty($request->ni_dedu_monthly_al) ? $request->ni_dedu_monthly_al : "",
            'entry_by'                 => $this->userid,
        );
        // dd($data);
        if (!empty($request->file('file'))) {
            $files = $request->file('file');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['image'] = $file_url;
        }
        if (!empty($request->file('type_of_doc'))) {
            $files = $request->file('type_of_doc');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['type_of_doc'] = $file_url;
        }
        if (!empty($request->file('passport_upload_docs'))) {
            $files = $request->file('passport_upload_docs');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['passport_upload_docs'] = $file_url;
        }
        if (!empty($request->file('visa_upload_documents'))) {
            $files = $request->file('visa_upload_documents');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['visa_upload_documents'] = $file_url;
        }
        if (!empty($request->file('euss_upload_documents'))) {
            $files = $request->file('euss_upload_documents');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['euss_upload_documents'] = $file_url;
        }
        if (!empty($request->file('nid_upload_documents'))) {
            $files = $request->file('nid_upload_documents');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['nid_upload_documents'] = $file_url;
        }
        if (!empty($request->file('other_upload_documents'))) {
            $files = $request->file('other_upload_documents');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['other_upload_documents'] = $file_url;
        }
        //type_of_doc
        // dd($data);
        if (empty($request->id)) {
            $id = DB::table('employee')->insertGetId($data);
        } else {
            $id = $request->id;
            DB::table('employee')->where('id', $request->id)->update($data);
        }
        $response = [
            'message' => 'Successfully:' . $id
        ];
        return response()->json($response);
    }

    public function checkUicAddress(Request $request)
    {

        $uic_address =  $request->uic_address;
        $row    = User::where('uic_address', $uic_address)->first();
        if (!empty($row)) {
            $data['status']     = 1;
            $data['response']   = $row;
        } else {
            $data['status']     = 0;
            $data['response']   = "";
        }
        return response()->json($data);
    }

    /**
     * Level wise referral history for one user (admin screen).
     *
     * Walks the tree exactly as deep as affiliate_setup is configured, so the
     * admin sees every level instead of the old hard coded three. Each level
     * carries its own name, trade profit commission and member list; the
     * legacy level_1 / level_2 / level_3 keys are kept for older consumers.
     */
    public function checkLevelHistorys(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'             => 'required|email',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $chkUser = User::where('email', $request->email)->first();
        if (empty($chkUser)) {
            // Previously `$chkUser->id` blew up with a 500 on an unknown email.
            return response()->json(['message' => 'No user found for this email'], 404);
        }

        $userId    = $chkUser->id;
        $setting   = Setting::find(1);
        // Trade commission columns exist for levels 1..10 only.
        $maxLevel  = DownlineService::MAX_LEVELS;
        $setupRows = AffiliateSetup::all()->keyBy(function ($row) {
            return (int) $row->level;
        });

        $levels    = [];
        $parentIds = [$userId];
        $visited   = [(int) $userId => true];

        for ($level = 1; $level <= $maxLevel; $level++) {
            // Members of this level = everyone referred by the previous level.
            // `ocn_id` / `ocn_address` — the users table has no uic_address
            // column, selecting it made this endpoint 500 on every call.
            $memberIds = [];
            if (!empty($parentIds)) {
                $members = User::whereIn('ref_id', $parentIds)
                    ->whereNotIn('id', array_keys($visited))
                    ->select('id', 'ocn_id', 'ocn_address', 'name', 'email', 'created_at', 'ref_id')
                    ->get();
            } else {
                $members = collect();
            }

            $setup      = $setupRows->get($level);
            $bonus      = $this->getLevelBonus($setting, $level);
            $commission = $setup ? (float) $setup->trade_profit_comission : (float) $bonus;

            $members->transform(function ($item) use ($bonus) {
                $item['level_commision'] = $bonus;
                return $item;
            });

            $levels[] = [
                'level'      => $level,
                'name'       => $setup ? $setup->name : ('Level ' . $level),
                'commission' => $commission,
                'bonus'      => $bonus,
                'count'      => $members->count(),
                'members'    => $members,
            ];

            $memberIds = $members->pluck('id')->map(function ($id) {
                return (int) $id;
            })->all();
            foreach ($memberIds as $memberId) {
                $visited[$memberId] = true;
            }
            $parentIds = $memberIds;
        }

        // Trade totals per downline member — one aggregate query per level, no N+1.
        foreach ($levels as $index => $lvl) {
            $level      = (int) $lvl['level'];
            $memberIds  = $lvl['members']->pluck('id')->map(function ($id) {
                return (int) $id;
            })->values()->all();
            $statsByUser = [];

            if ($memberIds) {
                $statRows = DB::table('trade')
                    ->whereIn('user_id', $memberIds)
                    ->selectRaw(
                        "user_id, COUNT(*) AS total_trades, " .
                        "COALESCE(SUM(tradeAmount), 0) AS total_trade_amount, " .
                        "COALESCE(SUM(CASE WHEN status IN (0, 1) THEN COALESCE(lv{$level}_profit_commission, 0) ELSE 0 END), 0) AS total_profit_commission"
                    )
                    ->groupBy('user_id')
                    ->get();

                foreach ($statRows as $statRow) {
                    $statsByUser[(int) $statRow->user_id] = [
                        'total_trades'            => (int) $statRow->total_trades,
                        'total_trade_amount'      => round((float) $statRow->total_trade_amount, 6),
                        'total_profit_commission' => round((float) $statRow->total_profit_commission, 6),
                    ];
                }

                // Approved deposit total (status = 1) per downline member — one query per level.
                $depositRows = DB::table('deposit')
                    ->whereIn('user_id', $memberIds)
                    ->where('status', 1)
                    ->selectRaw('user_id, COALESCE(SUM(deposit_amount), 0) AS total_deposit')
                    ->groupBy('user_id')
                    ->get();

                foreach ($depositRows as $depositRow) {
                    $statsByUser[(int) $depositRow->user_id]['total_deposit'] =
                        round((float) $depositRow->total_deposit, 2);
                }
            }

            $levels[$index]['members']->transform(function ($member) use ($statsByUser) {
                $stats = $statsByUser[(int) $member->id] ?? [];
                $member['total_trades'] = $stats['total_trades'] ?? 0;
                $member['total_trade_amount'] = $stats['total_trade_amount'] ?? 0;
                $member['total_profit_commission'] = $stats['total_profit_commission'] ?? 0;
                $member['total_deposit'] = $stats['total_deposit'] ?? 0;
                return $member;
            });
        }

        $data['levels']    = $levels;
        $data['user']      = [
            'id'    => $chkUser->id,
            'name'  => $chkUser->name,
            'email' => $chkUser->email,
        ];
        $data['max_level'] = $maxLevel;

        // Legacy keys kept so nothing that still reads level_1 .. level_3 breaks.
        $data['level_1']       = $levels[0]['members'] ?? collect();
        $data['level_2']       = $levels[1]['members'] ?? collect();
        $data['level_3']       = $levels[2]['members'] ?? collect();
        $data['level_1_count'] = $levels[0]['count'] ?? 0;
        $data['level_2_count'] = $levels[1]['count'] ?? 0;
        $data['level_3_count'] = $levels[2]['count'] ?? 0;
        $data['total']         = array_sum(array_column($levels, 'count'));

        return response()->json($data);
    }

    /**
     * Level-wise affiliate trade history (admin affiliate report screen).
     *
     * Walks the selected user's referral tree (users.ref_id) down 10 affiliate
     * levels, then returns every trade made by a user in that downline. Each
     * trade is labelled with the trader's affiliate level relative to the
     * selected user and reads that level's commission snapshot columns
     * (lvN_commission_percent / lvN_profit_commission).
     *
     * - One row per trade (trades are filtered by trade.user_id, so a trade can
     *   never be listed twice).
     * - NULL commission values are handled with COALESCE.
     * - Circular referral data is ignored by the downline walker.
     * - `user_id` is optional: without it the authenticated caller's own
     *   downline history is returned (never a hard coded id).
     *
     * GET /api/user/levelTradeHistory?user_id=&level=&start_date=&end_date=&page=&pageSize=
     */
    public function levelTradeHistory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'    => 'nullable|integer',
            'level'      => 'nullable|integer|min:1|max:10',
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date'   => 'nullable|date_format:Y-m-d',
            'search'     => 'nullable|string|max:255',
            'page'       => 'nullable|integer|min:1',
            'pageSize'   => 'nullable|integer|min:1|max:100',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // No id supplied -> the authenticated user's own downline history.
        $userId    = (int) ($request->input('user_id') ?: $this->userid);
        $affiliate = $userId ? User::find($userId) : null;
        if (empty($affiliate)) {
            return response()->json(['message' => 'No user found for this id'], 404);
        }

        $page      = max(1, (int) $request->input('page', 1));
        $pageSize  = min(100, max(1, (int) $request->input('pageSize', 10)));
        $level     = $request->filled('level') ? (int) $request->input('level') : null;
        if ($level !== null && ($level < 1 || $level > 10)) {
            $level = null;
        }
        $startDate = $request->filled('start_date') ? $request->input('start_date') : null;
        $endDate   = $request->filled('end_date') ? $request->input('end_date') : null;
        $search    = trim((string) $request->input('search', ''));

        $userInfo = [
            'id'    => (int) $affiliate->id,
            'name'  => $affiliate->name,
            'email' => $affiliate->email,
        ];

        // Searching the selected user's own email or name shows all downline trades.
        if ($search !== '') {
            $rootIdentity = [(string) $affiliate->name, (string) $affiliate->email];
            foreach ($rootIdentity as $rootField) {
                if ($rootField !== '' && stripos($rootField, $search) !== false) {
                    $search = '';
                    break;
                }
            }
        }

        $emptyLevels = [];
        for ($l = 1; $l <= 10; $l++) {
            $emptyLevels[] = ['level' => $l, 'count' => 0, 'commission' => 0];
        }

        $emptyResponse = function () use ($userInfo, $page, $emptyLevels) {
            return response()->json([
                'user'                    => $userInfo,
                'data'                    => [],
                'current_page'            => $page,
                'total_pages'             => 0,
                'total_records'           => 0,
                'total_profit_commission' => 0,
                'levels'                  => $emptyLevels,
            ], 200);
        };

        // The 10-level snapshot only exists after the commission migration ran.
        if (!Schema::hasColumn('trade', 'lv1_inviter_id')) {
            return $emptyResponse();
        }

        // Downline users of the selected user keyed by id -> level/identity.
        $downline = (new DownlineService())->build($userId);
        if ($level !== null) {
            $downline = array_filter($downline, function ($info) use ($level) {
                return (int) $info['level'] === $level;
            });
        }
        if (empty($downline)) {
            return $emptyResponse();
        }

        $downlineIds = array_keys($downline);

        // Downline users whose id, name, email or ocn_id matches the search.
        $searchDownlineIds = [];
        if ($search !== '') {
            foreach ($downline as $id => $info) {
                $fields = [
                    (string) $id,
                    (string) ($info['name'] ?? ''),
                    (string) ($info['email'] ?? ''),
                    (string) ($info['ocn_id'] ?? ''),
                ];
                foreach ($fields as $field) {
                    if ($field !== '' && stripos($field, $search) !== false) {
                        $searchDownlineIds[] = (int) $id;
                        break;
                    }
                }
            }
        }

        $applyFilters = function ($query) use ($startDate, $endDate, $search, $searchDownlineIds) {
            if ($startDate) {
                $query->whereDate('trade.created_at', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('trade.created_at', '<=', $endDate);
            }
            if ($search !== '') {
                $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) . '%';
                $pairSearch = trim((string) preg_replace('/\/usdt$/i', '', $search));
                $pairLike = $pairSearch !== ''
                    ? '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $pairSearch) . '%'
                    : $like;

                $query->where(function ($q) use ($like, $pairLike, $searchDownlineIds) {
                    $q->where('trade.tradeID', 'like', $like)
                        ->orWhere('trading_category.name', 'like', $pairLike)
                        ->orWhere('trading_subcategory.name', 'like', $pairLike);
                    if (!empty($searchDownlineIds)) {
                        $q->orWhereIn('trade.user_id', $searchDownlineIds);
                    }
                });
            }
        };

        /* ---------- paginated list ---------- */
        $query = Trade::query()
            ->leftJoin('trading_category', 'trade.category_id', '=', 'trading_category.id')
            ->leftJoin('trading_subcategory', 'trade.subcategory_id', '=', 'trading_subcategory.id')
            ->whereIn('trade.user_id', $downlineIds)
            ->whereIn('trade.status', [0, 1])
            ->select(
                'trade.*',
                'trading_category.name as category_name',
                'trading_subcategory.name as subcategory_name'
            )
            ->orderBy('trade.created_at', 'desc')
            ->orderBy('trade.id', 'desc');
        $applyFilters($query);

        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        /* ---------- rows ---------- */
        $statusLabels = [0 => 'Running', 1 => 'Completed', 2 => 'Failed', 3 => 'Cancelled'];

        $rows = $paginator->getCollection()->map(function ($item) use ($downline, $statusLabels) {
            $traderId    = (int) $item->user_id;
            $info        = $downline[$traderId] ?? null;
            $traderLevel = $info ? (int) $info['level'] : null;

            $commissionPercent = null;
            $profitCommission  = 0.0;
            if ($traderLevel !== null) {
                $percent = $item->{"lv{$traderLevel}_commission_percent"} ?? null;
                $amount  = $item->{"lv{$traderLevel}_profit_commission"} ?? null;
                $commissionPercent = ($percent === null) ? null : round((float) $percent, 2);
                $profitCommission  = ($amount === null) ? 0.0 : round((float) $amount, 6);
            }

            $pair = $item->subcategory_name
                ? $item->subcategory_name . '/USDT'
                : ($item->category_name ?: '—');

            $duration = $item->durationDay ?: $this->formatTradeDuration($item->durationHours);
            $status   = (int) $item->status;

            return [
                'id'                 => (int) $item->id,
                'trade_id'           => $item->tradeID ?: ('#' . $item->id),
                'tradeID'            => $item->tradeID ?: null,
                'trader_id'          => $traderId,
                'trader_ocn_id'      => $info['ocn_id'] ?? null,
                'trader_name'        => $info['name'] ?? null,
                'trader_email'       => $info['email'] ?? null,
                'username'           => ($info['name'] ?? null) ?: ($info['email'] ?? null),
                'trade_pair'         => $pair,
                'subcategory_name'   => $item->subcategory_name ?: null,
                'category_name'      => $item->category_name ?: null,
                'trade_amount'       => round((float) ($item->tradeAmount ?? 0), 2),
                'trade_duration'     => $duration,
                'duration'           => $duration,
                'profit_percent'     => (float) ($item->durationPercentage ?? 0),
                'profit_amount'      => round((float) ($item->net_profit ?? 0), 6),
                'estProfit'          => round((float) ($item->estProfit ?? 0), 2),
                'status'             => $status,
                'status_label'       => $statusLabels[$status] ?? 'Unknown',
                'level'              => $traderLevel,
                'affiliate_level'    => $traderLevel,
                'commission_percent' => $commissionPercent,
                'profit_commission'  => $profitCommission,
                'commission_percent_column' => $traderLevel !== null ? "lv{$traderLevel}_commission_percent" : null,
                'profit_commission_column'  => $traderLevel !== null ? "lv{$traderLevel}_profit_commission" : null,
                'trade_date'         => !empty($item->created_at)
                    ? date('Y-m-d H:i:s', strtotime($item->created_at))
                    : '—',
                'created_at'         => (string) $item->created_at,
            ];
        })->values();

        /* ---------- per level summary + total over filtered set ---------- */
        $levels          = [];
        $totalCommission = 0.0;
        for ($lv = 1; $lv <= 10; $lv++) {
            $levelIds = [];
            foreach ($downline as $id => $info) {
                if ((int) $info['level'] === $lv) {
                    $levelIds[] = $id;
                }
            }

            $count      = 0;
            $commission = 0.0;
            if ($levelIds) {
                $summaryQuery = Trade::query()
                    ->leftJoin('trading_category', 'trade.category_id', '=', 'trading_category.id')
                    ->leftJoin('trading_subcategory', 'trade.subcategory_id', '=', 'trading_subcategory.id')
                    ->whereIn('trade.user_id', $levelIds)
                    ->whereIn('trade.status', [0, 1]);
                $applyFilters($summaryQuery);
                $summaryRow = $summaryQuery
                    ->selectRaw("COUNT(*) AS level_count, COALESCE(SUM(COALESCE(trade.lv{$lv}_profit_commission, 0)), 0) AS level_commission")
                    ->first();
                $count      = (int) ($summaryRow->level_count ?? 0);
                $commission = round((float) ($summaryRow->level_commission ?? 0), 6);
            }

            $levels[] = [
                'level'      => $lv,
                'count'      => $count,
                'commission' => $commission,
            ];

            if ($level === null || $level === $lv) {
                $totalCommission += $commission;
            }
        }

        return response()->json([
            'user'                    => $userInfo,
            'data'                    => $rows,
            'current_page'            => $paginator->currentPage(),
            'total_pages'             => $paginator->lastPage(),
            'total_records'           => $paginator->total(),
            'total_profit_commission' => round($totalCommission, 6),
            'levels'                  => $levels,
        ], 200);
    }

    /**
     * Human readable trade duration. The configured duration name
     * (trading_duration.name, stored in durationDay) wins, otherwise the
     * stored seconds are expanded to 1d 2h 30m.
     */
    protected function formatTradeDuration($seconds)
    {
        $seconds = (int) $seconds;
        if ($seconds <= 0) {
            return '—';
        }

        $days    = intdiv($seconds, 86400);
        $hours   = intdiv($seconds % 86400, 3600);
        $minutes = intdiv($seconds % 3600, 60);

        $parts = [];
        if ($days) {
            $parts[] = $days . 'd';
        }
        if ($hours) {
            $parts[] = $hours . 'h';
        }
        if ($minutes) {
            $parts[] = $minutes . 'm';
        }
        if (!$parts) {
            $parts[] = $seconds . 's';
        }

        return implode(' ', $parts);
    }

    public function checkLevelHistory()
    {

        $userId           = $this->userid;

        $checkL1          = User::where('ref_id', $userId)->select('id', 'ocn_id', 'ocn_address', 'name', 'email', 'created_at', 'ref_id')->get();
        $checkL1->transform(function ($item) {
            $gloabl_setting   = Setting::find(1);
            $item['level_commision'] = $gloabl_setting->level_1_bonus; // Adding the extra key with value 6
            return $item;
        });

        $level1_ids       = $checkL1->pluck('id')->toArray();
        // Fetch level 2 users based on level 1 IDs
        $checkL2          = User::whereIn('ref_id', $level1_ids)->select('id', 'name', 'email', 'created_at', 'ref_id')->get();
        $checkL2->transform(function ($item) {
            $gloabl_setting   = Setting::find(1);
            $item['level_commision'] = $gloabl_setting->level_2_bonus; // Adding the extra key with value 6
            return $item;
        });

        $level2_ids       = $checkL2->pluck('id')->toArray();

        $checkL3          = User::whereIn('ref_id', $level2_ids)->select('id', 'name', 'email', 'created_at', 'ref_id')->get();
        $checkL3->transform(function ($item) {
            $gloabl_setting   = Setting::find(1);
            $item['level_commision'] = $gloabl_setting->level_2_bonus; // Adding the extra key with value 6
            return $item;
        });
        $level3_ids       = $checkL3->pluck('id')->toArray();

        $data['level_1']  = $checkL1;
        $data['level_2']  = $checkL2;
        $data['level_3']  = $checkL3;
        $data['total']    = count($level1_ids) + count($level2_ids) + count($level3_ids);

        return response()->json($data);
    }

    /**
     * Bonus configured for a level. Only level_1_bonus .. level_3_bonus exist
     * in the settings table, every deeper level falls back to 0.
     */
    protected function getLevelBonus($setting, $level)
    {
        if (!$setting) {
            return 0;
        }

        return $setting->{'level_' . $level . '_bonus'} ?? 0;
    }

    public function getLevelDetails()
    {
        $userId           = $this->userid;
        $gloabl_setting   = Setting::find(1);
        // The tree is walked exactly as deep as affiliate_setup is configured:
        // every active row is one level card on the dashboard (10 when the
        // table is still empty, so legacy consumers keep getting 10 levels).
        $maxLevel         = AffiliateSetup::maxActiveLevel();

        $levelStats       = [];
        $levelOneMembers  = collect();
        $totalMembers     = 0;
        $totalEarnings    = 0;
        $allMemberIds     = [];
        $parentIds        = [$userId];

        for ($level = 1; $level <= $maxLevel; $level++) {
            // Walk one deeper in the tree on every iteration.
            $members = empty($parentIds)
                ? collect()
                : User::whereIn('ref_id', $parentIds)
                    ->select('id', 'ocn_id', 'ocn_address', 'name', 'email', 'created_at', 'ref_id')
                    ->when($level === 1, function ($query) {
                        // Newest first, so the dashboard can show the last referrals.
                        $query->orderByDesc('created_at')->orderByDesc('id');
                    })
                    ->get();

            if ($level === 1) {
                $levelOneMembers = $members;
            }

            $count  = $members->count();
            $bonus  = $this->getLevelBonus($gloabl_setting, $level);
            $earning = $count * $bonus;

            $levelStats[] = [
                'level'   => $level,
                'count'   => $count,
                'bonus'   => $bonus,
                'earning' => $earning,
            ];

            $totalMembers  += $count;
            $totalEarnings += $earning;
            $allMemberIds   = array_merge($allMemberIds, $members->pluck('id')->toArray());
            $parentIds      = $members->pluck('id')->toArray();

            // No members at this level means every deeper level is empty too,
            // fill the remaining levels with zeroes instead of querying again.
            if ($count === 0) {
                for ($emptyLevel = $level + 1; $emptyLevel <= $maxLevel; $emptyLevel++) {
                    $levelStats[] = [
                        'level'   => $emptyLevel,
                        'count'   => 0,
                        'bonus'   => $this->getLevelBonus($gloabl_setting, $emptyLevel),
                        'earning' => 0,
                    ];
                }
                break;
            }
        }

        // Legacy keys kept so older consumers keep working unchanged.
        $data['level_1']  = $levelStats[0]['count'] ?? 0;
        $data['level_2']  = $levelStats[1]['count'] ?? 0;
        $data['level_3']  = $levelStats[2]['count'] ?? 0;
        // Approved deposit total (status = 1) per level-1 member, so the
        // dashboard can show each referred member's deposit amount.
        if ($levelOneMembers->isNotEmpty()) {
            $depositRows = DB::table('deposit')
                ->whereIn('user_id', $levelOneMembers->pluck('id')->all())
                ->where('status', 1)
                ->selectRaw('user_id, COALESCE(SUM(deposit_amount), 0) AS total_deposit')
                ->groupBy('user_id')
                ->get();

            $depositsByUser = [];
            foreach ($depositRows as $depositRow) {
                $depositsByUser[(int) $depositRow->user_id] = round((float) $depositRow->total_deposit, 2);
            }

            foreach ($levelOneMembers as $member) {
                $member->total_deposit = $depositsByUser[(int) $member->id] ?? 0;
            }

            $data['level_1_deposit_total'] = round((float) $depositRows->sum('total_deposit'), 2);
        } else {
            $data['level_1_deposit_total'] = 0;
        }

        // Only the 3 newest level-1 referrals are sent down to the dashboard,
        // the complete level-1 size travels in level_1_total (badge count).
        $data['levels']   = $levelOneMembers->take(3)->values();
        $data['level_1_total'] = count($levelOneMembers);
        $data['numberOfperson'] = $totalMembers;
        $data['levelBonus'] = $this->getLevelBonus($gloabl_setting, 1);

        // total referral earning
        $data['total_referal_warnings'] = $totalEarnings;

        // Total approved deposit (status = 1) across the whole downline team.
        $totalDeposit = 0;
        if (!empty($allMemberIds)) {
            $totalDeposit = (float) DB::table('deposit')
                ->whereIn('user_id', $allMemberIds)
                ->where('status', 1)
                ->sum('deposit_amount');
        }
        $data['total_deposit'] = round($totalDeposit, 2);

        // Dynamic payload: Level 1 ... Level 10.
        $data['level_stats'] = $levelStats;

        return response()->json($data);
    }

    public function changeEmailPartner(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'        => 'required',
            'password'     => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        // Find the user by ID
        $user = User::find($this->userid);
        // Check if the provided password matches the user's password
        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['errors' => ['password' => ['Invalid password']]], 422);
        }
        // Update the phone number
        $user->email = $request->email;
        $user->save();

        $response = "Phone number successfully updated!";
        return response()->json($response);
    }

    public function changeMobileNumPartner(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required',
            'password'     => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        // Find the user by ID
        $user = User::find($this->userid);
        // Check if the provided password matches the user's password
        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['errors' => ['password' => ['Invalid password']]], 422);
        }
        // Update the phone number
        $user->phone_number = $request->phone_number;
        $user->save();

        $response = "Phone number successfully updated!";
        return response()->json($response);
    }

    public function pinUpdateClient(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'old_pin'          => 'required|min:6|max:6',
            'new_pin'          => 'required|min:6|max:6',
            'pin_confirmation' => 'required|min:6|max:6|same:new_pin',
        ]);

        $user = User::find($this->userid);

        if ($user->old_pin) {
            // If the user already has an old_pin, validate it
            $validator->after(function ($validator) use ($request, $user) {
                if ($request->old_pin !== $user->old_pin) {
                    $validator->errors()->add('old_pin', 'The old PIN is incorrect.');
                }
            });
        } else {
            // If it's the first time setting a PIN, old_pin is required but doesn't need to be validated
            $validator->setRules(array_merge($validator->getRules(), [
                'old_pin' => 'required|min:4',
            ]));
        }

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Set the new PIN
        $user->old_pin = $request->new_pin;
        $user->new_pin      = $request->new_pin;
        $user->save();

        // $user = User::find($this->userid);

        // $user->old_pin      = $request->old_pin;
        // $user->new_pin      = $request->new_pin; // Consider removing this line for security reasons
        // $user->save();

        $response = "PIN successfully changed!";
        return response()->json($response);
    }

    public function changePasswordClient(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'password'              => 'required|min:2|confirmed', // Use 'confirmed' rule for password confirmation
            'password_confirmation' => 'required|min:2',
            'old_password'          => 'required|min:2', // Add validation for old password
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::find($this->userid);

        // Validate old password before updating
        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json(['errors' => ['old_password' => ['The old password does not match.']]], 422);
        }

        $user->password = Hash::make($request->password);
        $user->show_password = $request->password; // Consider removing this line for security reasons
        $user->save();

        $response = "Password successfully changed!";
        return response()->json($response);
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'password' => 'min:2|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:2'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $user = User::find($request->id);
        $user->password = Hash::make($request->password);
        $user->show_password = $request->password;
        $user->save();
        $response = "Password successfully changed!";
        return response()->json($response);
    }

    public function cancelAccount(Request $request)
    {

        $data['status']         = !empty($request->status) ? $request->status : "";
        DB::table('users')->where('id', $this->userid)->update($data);
        $response = [
            'message' => 'cancel Account',
        ];
        return response()->json($response);
    }

    public function updateUserProPass(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            //'file'    => 'required',
            'doc_file' => 'required|image|mimes:jpeg,png,jpg,gif', // Adjust max file size as needed
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        if (!empty($request->file('doc_file'))) {
            $files = $request->file('doc_file');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName . '.' . $ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath . $path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath . $path;
            $data['doc_file'] = $file_url;
            DB::table('users')->where('id', $this->userid)->update($data);
            $response = [
                'doc_file' => !empty($file_url) ? url($file_url) : "",
                'message' => 'success'
            ];
        } else {
            $response = [
                'doc_file' =>  "",
                'message' => 'failed'
            ];
        }
        return response()->json($response);
    }

    public function withdrawPasswordByAdmin(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:6'
        ]);
        if ($validator->fails()) {
            return response()->json(['witherrors' => $validator->errors()], 422);
        }

        $data['with_password']      = Hash::make($request->password);
        $data['with_show_password'] = $request->password;

        User::where('id', $request->id)->update($data);

        $response = "Password successfully changed!";
        return response()->json($response);
    }

    public function withdrawPasswordPartner(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:6'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Retrieve the user from the database
        $user = User::find($this->userid);
        // Update the password
        $user->with_password = Hash::make($request->password);
        $user->with_show_password = $request->password;
        $user->save();

        $response = "Password successfully changed!";
        return response()->json($response);
    }

    public function changePasswordPartner(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'password' => 'min:4|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:4'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Retrieve the user from the database
        $user = User::find($this->userid);
        // Check if the old password matches
        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json(['errors' => ['old_password' => ['The old password is incorrect.']]], 422);
        }

        // Update the password
        $user->password = Hash::make($request->password);
        $user->show_password = $request->password;
        $user->save();

        $response = "Password successfully changed!";
        return response()->json($response);
    }

    public function getInviteCode()
    {
        $response = User::where('id', $this->userid)->first();

        if (empty($response)) {
            return response()->json(['inviteCode' => null], 404);
        }

        // Legacy / imported accounts can exist without an invite code, which
        // produced referral links like "/invite-code/?code=null". Generate a
        // unique code on first use so every account always has one.
        if (empty($response->inviteCode)) {
            $response->inviteCode = $this->generateUniqueInviteCode($response->id);
            $response->save();
        }

        // Never hand credentials (plain text password / otp / pins) to the client.
        $response->makeHidden(['show_password', 'otp', 'old_pin', 'new_pin']);

        return response()->json($response);
    }

    /**
     * Build an invite code that is unique across all users.
     * Format matches registration: <userId><7 digits>.
     */
    private function generateUniqueInviteCode($userId)
    {
        do {
            $code = $userId . random_int(1000000, 9999999);
        } while (User::where('inviteCode', $code)->exists());

        return $code;
    }

    /**
     * Verification state of the current user.
     *
     * Returns one coherent payload for the KYC page: whether anything was
     * submitted, the review state (0 = pending, 1 = approved), which documents
     * are already on file, and the raw record for backwards compatibility.
     */
    public function checkycData()
    {
        $rows = kyc::where('user_id', $this->userid)->orderByDesc('id')->get();

        $fileColumns = ['cnicFrontFile', 'cnicBackFile', 'passportFile', 'drivingFrontFile', 'drivingBackFile'];
        $merged      = [];

        // Legacy data can contain several rows per user - merge them, newest wins.
        foreach ($rows as $row) {
            foreach ($fileColumns as $column) {
                if (!empty($row->{$column})) {
                    $merged[$column] = $row->{$column};
                }
            }
        }

        $approved  = $rows->contains(function ($row) {
            return (int) $row->status === 1;
        });
        $submitted = !empty($merged);

        return response()->json([
            'submitted'    => $submitted,
            'status'       => $approved ? 1 : 0,
            'status_label' => $approved ? 'Approved' : ($submitted ? 'In review' : 'Not submitted'),
            'documents'    => [
                'cnic'     => array_filter([
                    'front' => $merged['cnicFrontFile'] ?? '',
                    'back'  => $merged['cnicBackFile'] ?? '',
                ]),
                'passport' => array_filter([
                    'file' => $merged['passportFile'] ?? '',
                ]),
                'driving'  => array_filter([
                    'front' => $merged['drivingFrontFile'] ?? '',
                    'back'  => $merged['drivingBackFile'] ?? '',
                ]),
            ],
            'kyc' => $rows->first(),
        ]);
    }

    public function getFastLevel()
    {

        $response  = User::where('ref_id', $this->userid)->get();
        return response()->json($response);
    }

    public function addrealname(request $request)
    {
        $validator = Validator::make($request->all(), [
            'real_name' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::findOrFail($this->userid);
        $user->update([
            'real_name' => $request->input('real_name'),
        ]);
        return response()->json(['data' => 'Real name updated successfully'], 200);
    }

    public function sendNotification(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name'                       => 'required',

        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check if a category with the same name already exists

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->input('name'))));
        $data = array(
            'name'                       => $request->name,

        );
        $resdata['id']                    = Notification::insertGetId($data);
        return response()->json($resdata);
    }

    public function getwalletAddress(Request $request)
    {

        $page = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);
        // Get search query from the request
        $searchQuery    = $request->searchQuery;
        $selectedFilter = (int)$request->selectedFilter;
        // dd($selectedFilter);
        $query = UserPaymentAddress::orderBy('add_user_payment_address.id', 'desc') // Base query
            ->join('users', 'add_user_payment_address.user_id', '=', 'users.id') // Join on user_id
            ->select( // Select the relevant columns
                'add_user_payment_address.*', // Select all columns from ManualAdjustment
                'users.name', // Additional user data
                'users.email',
                'users.id as userid'
            );

        if (!empty($searchQuery)) {
            // $query->where('depositID', 'like', '%' . $searchQuery . '%');
            $query->where('users.email', $searchQuery);
        }

       
        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        $modifiedCollection = $paginator->getCollection()->map(function ($item) {
            $userrow = User::find($item->user_id);
            return [
                'id'                  => $item->id,
                'user_id'             => $item->userid,
                'name'                => !empty($userrow->name) ?  $userrow->name : "N/A",
                'email'               => !empty($userrow->email) ?  $userrow->email : "N/A",
                'phone'               => !empty($userrow->phone_number) ?  $userrow->phone_number : "N/A",
                'wallet_address'      => $item->wallet_address ,
                'created_at'          => date("Y-m-d", strtotime($item->created_at)),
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

}
