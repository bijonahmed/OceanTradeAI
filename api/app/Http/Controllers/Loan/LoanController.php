<?php

namespace App\Http\Controllers\Loan;

use App\Http\Controllers\Controller;
use App\Models\LoanPayHistory;
use App\Models\LoanRequest;
use App\Models\LoanReturn;
use App\Models\LoanSetting;
use App\Models\Setting;
use App\Models\User;
use DB;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;

class LoanController extends Controller
{
    protected $userid;

    protected $name;

    public function __construct()
    {
        $this->middleware('auth:api');
        $user = $this->apiUser();
        $this->userid = $user->id;
        $this->name = $user->name;
    }

    public function userWiseLoanCheck()
    {

        $chkloanAmt = LoanPayHistory::where('type', 1)->where('user_id', $this->userid)->where('status', 0)->sum('amount');
        $loanAmount = abs($chkloanAmt);

        $chkPayloanAmt = LoanPayHistory::where('type', 2)->where('user_id', $this->userid)->where('status', 1)->sum('amount');
        $loanPayAmount = abs($chkPayloanAmt);

        $loanBalance = $loanAmount - $loanPayAmount;

        $response = [
            'loanBalance' => $loanBalance,
            'message' => 'success',
        ];

        return response()->json($response, 200);
    }

    public function insertLoanStatus(Request $request)
    {

        $data = [
            'loan_id' => $request->loan_id,
            'status' => $request->loan_status,
        ];

        // if ($request->loan_status == 2) {
        //     $data['status'] = 0;
        // }

        $chkrow = LoanRequest::where('id', $request->loan_id)->first();

        if ($request->loan_status == 1) {
            $tran['user_id'] = $request->user_id;
            $tran['referrance_name'] = 'loan_request';
            $tran['last_Id'] = $request->loan_id;
            $tran['type'] = 1; //Loan
            $tran['amount'] = '-'.$chkrow->loan_value;
            $tran['status'] = 0;
            LoanPayHistory::insert($tran);
            //TransactionHistory::insert($tran);
        }
        $tran['status'] = $request->loan_status;
        LoanRequest::where('id', $request->loan_id)->update($data);

        $response = [
            'message' => 'success',
        ];

        return response()->json($response, 200);
    }

    public function loanRequestList(Request $request)
    {

        $page = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);
        // Get search query from the request
        $searchQuery = $request->searchQuery;
        $selectedFilter = (int) $request->selectedFilter;
        $searchEmail = $request->searchEmail;

        // dd($selectedFilter);
        $query = LoanRequest::orderBy('loan_request.id', 'desc')
            ->join('users', 'loan_request.user_id', '=', 'users.id') // Join condition
            ->select('loan_request.*', 'users.id as user_id', 'users.email', 'users.name', 'users.phone_number')
            ->orderBy('loan_request.id', 'desc'); // Sorting by 'id' in descending order

        if (! empty($searchEmail)) {
            $query->where('users.email', $searchEmail);
        }

        // $cleanedSelectedFilter = isset($selectedFilter) ? (int) trim($selectedFilter) : null;

        if ($selectedFilter == 5) {
            $query->whereIn('loan_request.status', [0, 1, 2]);
        } else {
            $query->where('loan_request.status', $selectedFilter);
        }

        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        $modifiedCollection = $paginator->getCollection()->map(function ($item) {

            $status = '';
            if ($item->status == 0) {
                $status = 'Review';
            } elseif ($item->status == 1) {
                $status = 'Approved';
            } elseif ($item->status == 2) {
                $status = 'Rejected';
            }
            //Payment not received
            $userrow = User::find($item->user_id);
            $loanrow = LoanSetting::where('id', $item->loan_id)->first();

            return [
                'id' => $item->id,
                'user_id' => $item->user_id,
                'loanName' => ! empty($loanrow) ? $loanrow->name : '',
                'thumnail_img' => ! empty($loanrow->thumnail_img) ? url($loanrow->thumnail_img) : '',
                'loan_value' => $loanrow->value,
                'user_info_name' => ! empty($userrow->name) ? $userrow->name : 'N/A',
                'user_info_email' => ! empty($userrow->email) ? $userrow->email : 'N/A',
                'user_info_phone' => ! empty($userrow->phone_number) ? $userrow->phone_number : 'N/A',
                'created_at' => date('Y-m-d H:i:s', strtotime($item->created_at)),
                'status' => $status,
                'sts' => $item->status,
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

    public function sendrequest(Request $request)
    {

        // dd($request->id);

        $validator = Validator::make($request->all(), [
            'id' => 'required|numeric',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // One active request per user per loan plan: check the real request
        // history before inserting so duplicates are rejected even when the API
        // is called directly without going through the frontend. A rejected
        // request (status 2) allows the user to apply again.
        $existingRecord = LoanRequest::where('loan_id', $request->id)
            ->where('user_id', $this->userid)
            ->orderByDesc('id')
            ->first();

        if ($existingRecord && (int) $existingRecord->status !== 2) {
            return response()->json([
                'message' => 'You have already submitted a request for this loan plan.',
            ], 409);
        }

        $value_row = LoanSetting::where('id', $request->id)->first();
        if (empty($value_row)) {
            return response()->json(['message' => 'Loan plan not found.'], 404);
        }

        $data = [
            'loan_id' => $value_row->id,
            'loan_value' => ! empty($value_row->value) ? $value_row->value : '',
            'user_id' => $this->userid,
            'status' => 0,
        ];

        try {
            LoanRequest::insert($data);
        } catch (QueryException $e) {
            // Duplicate key hit by a concurrent request.
            if ((string) $e->getCode() === '23000') {
                return response()->json([
                    'message' => 'You have already submitted a request for this loan plan.',
                ], 409);
            }

            return response()->json(['message' => 'Database error occurred.'], 500);
        }

        return response()->json(['message' => 'success'], 200);
    }

    public function loanSettingrows($id)
    {
        $data = LoanSetting::where('id', $id)->first();

        $responseData['id'] = ! empty($data->id) ? $data->id : '';
        $responseData['name'] = ! empty($data->name) ? $data->name : '';
        $responseData['value'] = ! empty($data->name) ? $data->value : '';
        $responseData['status'] = ! empty($data->status) ? $data->status : '';
        $responseData['thumnail_img'] = ! empty($data->thumnail_img) ? url($data->thumnail_img) : '';
        $responseData['deposit_amount'] = $data->deposit_amount ?? 0;
        $responseData['trade_amount'] = $data->trade_amount ?? 0;
        $responseData['minimum_number_of_mining'] = $data->minimum_number_of_mining ?? 0;
        for ($level = 1; $level <= 10; $level++) {
            $responseData['minimum_referral_level_'.$level] = $data->{'minimum_referral_level_'.$level} ?? 0;
        }

        return response()->json($responseData);
    }

    public function insertloanSetting(Request $request)
    {
        // Shared eligibility rules: Trades Amount + per-level referral requirements
        $eligibilityRules = [
            'trade_amount' => 'required|numeric|min:0',
            'minimum_number_of_mining' => 'required|integer|min:0',
        ];
        for ($level = 1; $level <= 10; $level++) {
            $eligibilityRules['minimum_referral_level_'.$level] = 'required|integer|min:0';
        }

        if (empty($request->id)) {
            $validator = Validator::make($request->all(), array_merge([
                'name' => 'required',
                'value' => 'required',
                'status' => 'required',
                'files' => 'required|image',
            ], $eligibilityRules));
        } else {
            $validator = Validator::make($request->all(), array_merge([
                'name' => 'required',
                'status' => 'required',
                'value' => 'required',
            ], $eligibilityRules));
        }

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = [
            'name' => $request->name,
            'value' => $request->value,
            'status' => ! empty($request->status) ? $request->status : '',
            'deposit_amount' => $request->deposit_amount,
            'trade_amount' => $request->trade_amount,
            'minimum_number_of_mining' => $request->minimum_number_of_mining,
            //'selected_graph'             => !empty($request->selected_graph) ? $request->selected_graph : "",
        ];
        for ($level = 1; $level <= 10; $level++) {
            $data['minimum_referral_level_'.$level] = $request->input('minimum_referral_level_'.$level);
        }
        // dd($data);
        if (! empty($request->file('files'))) {
            $files = $request->file('files');
            $fileName = Str::random(20);
            $ext = strtolower($files->getClientOriginalExtension());
            $path = $fileName.'.'.$ext;
            $uploadPath = '/backend/files/';
            $upload_url = $uploadPath.$path;
            $files->move(public_path('/backend/files/'), $upload_url);
            $file_url = $uploadPath.$path;
            $data['thumnail_img'] = $file_url;
        }

        if (empty($request->id)) {
            LoanSetting::insert($data);
        } else {
            LoanSetting::where('id', $request->id)->update($data);
        }

        $response = [
            'message' => 'success',
        ];

        return response()->json($response, 200);
    }

    public function allloanCenterlists()
    {

        $rows = LoanSetting::orderBy('id', 'asc')->get();
        $arryData = [];
        foreach ($rows as $v) {

            // The real request history for the logged-in user decides whether this
            // loan plan is read-only. It does not depend on the request status,
            // and the latest request wins when the user re-applied after a
            // rejection (status 2).
            $chekrows = LoanRequest::where('user_id', $this->userid)
                ->where('loan_id', $v->id)
                ->orderByDesc('id')
                ->first();
            $arryData[] = [
                'id' => $v->id,
                'loan_id' => $chekrows->loan_id ?? '',
                'name' => $v->name,
                'thumnail_img' => ! empty($v->thumnail_img) ? url($v->thumnail_img) : '',
                'status' => $v->status,
                'loan_status' => $chekrows->status ?? '',
                'has_request' => ! empty($chekrows),
                'request_status' => ! empty($chekrows) ? $chekrows->status : null,
            ];
        }

        return response()->json(['data' => $arryData], 200);
    }

    public function loanSettingList(Request $request)
    {

        $page = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);

        // Get search query from the request
        $searchQuery = $request->searchQuery;
        $selectedFilter = $request->selectedFilter;
        // dd($selectedFilter);
        $query = LoanSetting::orderBy('id', 'desc');

        if ($searchQuery !== null) {
            $query->where('name', 'like', '%'.$searchQuery.'%');
        }

        if (! empty($selectedFilter)) {
            $query->whereIn('status', [0, 1]);
        } else {
            $query->where('status', $selectedFilter);
        }

        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);
        $modifiedCollection = $paginator->getCollection()->map(function ($item) {
            $row = [
                'id' => $item->id,
                'name' => $item->name,
                'value' => $item->value,
                'thumnail_img' => ! empty($item->thumnail_img) ? url($item->thumnail_img) : '',
                'status' => $item->status,
                'deposit_amount' => $item->deposit_amount,
                'trade_amount' => $item->trade_amount,
                'minimum_number_of_mining' => $item->minimum_number_of_mining,
            ];
            for ($level = 1; $level <= 10; $level++) {
                $row['minimum_referral_level_'.$level] = $item->{'minimum_referral_level_'.$level};
            }

            return $row;
        });

        // Return the modified collection along with pagination metadata
        return response()->json([
            'data' => $modifiedCollection,
            'current_page' => $paginator->currentPage(),
            'total_pages' => $paginator->lastPage(),
            'total_records' => $paginator->total(),
        ], 200);
    }

    public function getLoan()
    {
        $rows = LoanPayHistory::where('user_id', $this->userid)->orderBy('id', 'asc')->get();
        //   dd($rows);

        $arryData = [];
        foreach ($rows as $v) {
            $arryData[] = [
                'id' => $v->id,
                'user_id' => $v->user_id,
                'loan_id' => $v->loanID,
                'amount' => $v->receivable_amount,
                'status' => $v->status,
                'created_at' => $v->created_at,

            ];
        }

        $response = [
            'data' => $arryData,
            'message' => 'success'];

        return response()->json($response, 200);
    }

    public function getAdminSendingLoan()
    {
        $rows = LoanReturn::where('user_id', $this->userid)->orderBy('id', 'asc')->get();
        //  dd($rows);

        $arryData = [];
        foreach ($rows as $v) {
            $arryData[] = [
                'id' => $v->id,
                'user_id' => $v->user_id,
                'loan_id' => $v->loanID,
                'amount' => $v->receivable_amount,
                'status' => $v->status,
                'created_at' => $v->created_at,

            ];
        }

        $response = [
            'data' => $arryData,
            'message' => 'success'];

        return response()->json($response, 200);
    }

    public function loanSendRequest(Request $request)
    {
        // dd($request->all());

        try {
            $validator = Validator::make($request->all(), [
                'crypto_wallet_address' => 'required',
                'network' => 'required',
                'trxId' => 'required',
                'deposit_amount' => 'required',
                'frm_wallet_address' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $setting = Setting::find(1);
            $checkSetting = $setting->minimum_deposit_amount;
            // dd($checkSetting);

            if ($request->deposit_amount <= $checkSetting) {
                return response()->json(['errors' => ['deposit_amount' => ['Your deposit amount is low']]], 422);
            }

            // $chkloanAmt  = LoanPayHistory::where('type', 1)->where('status', 0)->sum('amount');
            // $loanAmount = abs($chkloanAmt);

            // $chkPayloanAmt  = LoanPayHistory::where('type', 2)->where('status', 1)->sum('amount');
            // $loanPayAmount = abs($chkPayloanAmt);

            // $payResult = $loanAmount - $loanPayAmount;

            // if ($request->deposit_amount > $payResult) {
            //     return response()->json(['errors' => ['deposit_amount' => ["Your pay amount must not be greater than the loan amount. Loan Amount is $payResult USDT"]]], 422);
            // }

            $uniqueID = 'LOAN.'.$this->generateUnique4DigitNumber();
            $data = [
                'loanID' => $uniqueID,
                'depscription' => $uniqueID,
                'deposit_amount' => $request->deposit_amount,
                'payment_method' => $request->network,
                'trxId' => $request->trxId,
                'to_crypto_wallet_address' => $request->crypto_wallet_address,
                'frm_wallet_address' => $request->frm_wallet_address,
                'status' => 0,
                'user_id' => $this->userid,
            ];

            $last_Id = LoanReturn::insertGetId($data);

            //TransactionHistory::insert($tran);

            return response()->json($last_Id);
        } catch (QueryException $e) {
            // Log the error or handle it as needed
            return response()->json(['error' => 'Database error occurred.'], 500);
        } catch (\Exception $e) {
            // Handle other exceptions
            return response()->json(['error' => 'An unexpected error occurred.'], 500);
        }
    }

    public function generateUnique4DigitNumber($existingNumbers = [])
    {
        do {
            $uniqueNumber = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (in_array($uniqueNumber, $existingNumbers));

        return md5($uniqueNumber);
    }

    public function getPayLoanReturnList(Request $request)
    {

        $page = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);
        // Get search query from the request
        $searchQuery = $request->searchQuery;
        $selectedFilter = (int) $request->selectedFilter;
        $searchEmail = $request->searchEmail;
        $filterFrmDate = $request->filterFrmDate;
        $filterToDate = $request->filterToDate;
        $searchOrderId = $request->searchOrderId;

        // dd($selectedFilter);
        $query = LoanReturn::orderBy('loan_return_request.id', 'desc')
            ->join('users', 'loan_return_request.user_id', '=', 'users.id') // Join condition
            ->select('loan_return_request.*', 'users.email', 'users.name', 'users.phone_number')
            ->orderBy('loan_return_request.id', 'desc'); // Sorting by 'id' in descending order

        // Check if filter dates are provided
        if (! empty($filterFrmDate) && ! empty($filterToDate)) {
            // Filter by range (inclusive)
            $query->whereBetween(DB::raw('DATE(loan_return_request.created_at)'), [$filterFrmDate, $filterToDate]);
        } elseif (! empty($filterFrmDate)) {
            // If only from date is provided, filter by that specific date
            $query->where(DB::raw('DATE(loan_return_request.created_at)'), $filterFrmDate);
        } elseif (! empty($filterToDate)) {
            // If only to date is provided, filter by that specific date
            $query->where(DB::raw('DATE(loan_return_request.created_at)'), $filterToDate);
        }

        if (! empty($searchEmail)) {
            $query->where('users.email', $searchEmail);
        }

        if (! empty($searchOrderId)) {
            // $query->where('depositID', 'like', '%' . $searchQuery . '%');
            $query->where('loan_return_request.loanID', $searchOrderId);
        }

        // $cleanedSelectedFilter = isset($selectedFilter) ? (int) trim($selectedFilter) : null;

        if ($selectedFilter == 5) {
            $query->whereIn('loan_return_request.status', [0, 1, 2]);
        } else {
            $query->where('loan_return_request.status', $selectedFilter);
        }

        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        $modifiedCollection = $paginator->getCollection()->map(function ($item) {

            $status = '';
            if ($item->status == 0) {
                $status = 'Review';
            } elseif ($item->status == 1) {
                $status = 'Approved';
            } elseif ($item->status == 2) {
                $status = 'Rejected';
            }
            //Payment not received
            $userrow = User::find($item->user_id);

            return [
                'id' => $item->id,
                'loanID' => $item->loanID,
                'user_info_name' => ! empty($userrow->name) ? $userrow->name : 'N/A',
                'user_info_email' => ! empty($userrow->email) ? $userrow->email : 'N/A',
                'user_info_phone' => ! empty($userrow->phone_number) ? $userrow->phone_number : 'N/A',
                'deposit_amount' => $item->deposit_amount,
                'receivable_amount' => ! empty($item->receivable_amount) ? $item->receivable_amount : 'Payment not received',
                'payment_method' => $item->payment_method,
                'created_at' => date('Y-m-d H:i:s', strtotime($item->created_at)),
                'status' => $status,
                'sts' => $item->status,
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

    public function payLoanrow($id)
    {

        try {
            $user = LoanReturn::where('loan_return_request.id', $id)
                ->select('users.name', 'loan_return_request.*')
                ->leftJoin('users', 'loan_return_request.user_id', '=', 'users.id')
                ->first();

            return response()->json($user);
        } catch (\Exception $e) {
            echo 'Error: '.$e->getMessage();
            $error = $e->getMessage();

            return response()->json($error);
        }
    }

    public function updatePayLoanReturnRequest(Request $request)
    {

        try {
            $validator = Validator::make($request->all(), [
                'receivable_amount' => 'required|numeric',
                'status' => 'required|numeric',
                'id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            if ($request->status == 1) {

                // Check if there is an existing entry with the given last_id
                $existingEntry = LoanPayHistory::where('last_id', $request->id)->where('referrance_name', 'loan_return_request')->first();

                // If an entry exists, delete it
                if (empty($existingEntry)) {
                    //  $existingEntry->delete();
                    $tran['user_id'] = $request->user_id;
                    $tran['referrance_name'] = 'loan_return_request';
                    $tran['last_Id'] = $request->id;
                    $tran['type'] = 2; //Pay
                    $tran['amount'] = $request->receivable_amount;
                    $tran['status'] = $request->status;
                    LoanPayHistory::insert($tran);
                }
                //TransactionHistory::insert($tran);
            }

            $deposit = LoanReturn::find($request->id);
            $deposit->update([
                'receivable_amount' => $request->receivable_amount,
                'status' => $request->status,
                'approved_by' => $this->userid,
            ]);

            return response()->json(['message' => 'Loan updated successfully'], 200);
        } catch (QueryException $e) {
            // Log the error or handle it as needed
            return response()->json(['error' => 'Database error occurred.'], 500);
        } catch (\Exception $e) {
            // Handle other exceptions
            return response()->json(['error' => 'An unexpected error occurred.'], 500);
        }
    }
}
