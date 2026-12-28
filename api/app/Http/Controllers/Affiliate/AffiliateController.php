<?php

namespace App\Http\Controllers\Affiliate;

use Illuminate\Support\Facades\Schema;
use App\Services\DownlineService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Validator;
use Helper;
use App\Models\Holiday;
use App\Models\AffiliateSetup;
use App\Models\Trade;
use App\Models\User;
use App\Models\Manufactures;
use App\Models\Brands;
use App\Models\Community;
use Illuminate\Support\Str;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\Hash;
use Session;
use DB;
use Illuminate\Support\Facades\Log;

class AffiliateController extends Controller
{
    protected $userid;
    public function __construct()
    {
        $this->middleware('auth:api');
        $user = $this->apiUser();
        $this->userid = $user->id;
    }

    /**
     * Attach the real profit of every member listed on an associate page.
     *
     * The value answers "how much did I earn from THIS member's trades at
     * level X":
     *
     *   Level X page -> SUM(trade.lvX_profit_commission)
     *                   WHERE trade.lvX_inviter_id = me (logged-in viewer)
     *                     AND trade.user_id        = member.id
     *   "All" page   -> the same sum across all 10 level columns
     *
     * Only running (0) / completed (1) trades are counted – failed or cancelled
     * trades never contribute payable commission.
     */
    private function attachMemberProfits($members, int $level): void
    {
        if ($members->isEmpty()) {
            return;
        }

        $memberIds = $members->pluck('id')->all();
        $totals    = array_fill_keys($memberIds, 0.0);

        $levels = ($level === 0) ? range(1, 10) : [$level];

        foreach ($levels as $lv) {
            $rows = DB::table('trade')
                ->where("lv{$lv}_inviter_id", $this->userid)  // me = the inviter at this level
                ->whereIn('user_id', $memberIds)              // trades made by the listed member
                ->whereIn('status', [0, 1])
                ->groupBy('user_id')
                ->selectRaw("user_id, SUM(lv{$lv}_profit_commission) AS total")
                ->get();

            foreach ($rows as $row) {
                $totals[$row->user_id] = ($totals[$row->user_id] ?? 0) + (float) $row->total;
            }
        }

        // Approved deposit total (status = 1) per member.
        if ($members->isNotEmpty()) {
            $depositRows = DB::table('deposit')
                ->whereIn('user_id', $members->pluck('id')->all())
                ->where('status', 1)
                ->selectRaw('user_id, COALESCE(SUM(deposit_amount), 0) AS total_deposit')
                ->groupBy('user_id')
                ->get();

            $depositsByUser = [];
            foreach ($depositRows as $depositRow) {
                $depositsByUser[(int) $depositRow->user_id] = round((float) $depositRow->total_deposit, 2);
            }

            foreach ($members as $member) {
                $member->total_deposit = $depositsByUser[(int) $member->id] ?? 0;
            }
        }

        foreach ($members as $member) {
            $member->profit = round($totals[$member->id] ?? 0, 6);
        }
    }

    /**
     * Commission percentage configured for a level in the affiliate table.
     * Returns null for the "All" page (no single rate applies).
     */
    private function commissionPercentForLevel(int $level): ?float
    {
        if ($level < 1 || $level > 10) {
            return null;
        }

        $setup = AffiliateSetup::where('level', $level)->first();

        return $setup ? round((float) $setup->trade_profit_comission, 2) : 0.0;
    }

    /* =====================================================================
     * Level-wise affiliate trade history
     * =================================================================== */

    /**
     * Level-wise trade history for the logged-in user.
     *
     * Walks the referral tree (users.ref_id) down 10 levels and returns every
     * trade made by a downline user. Each trade is labelled with the trader's
     * affiliate level relative to the logged-in user and carries the commission
     * snapshot of that level (lvN_commission_percent / lvN_profit_commission).
     *
     * GET /api/affiliate/levelTradeHistory
     *   ?level=1..10   (optional) restrict to one affiliate level
     *   &frmDate=YYYY-MM-DD &toDate=YYYY-MM-DD  (optional) date range
     *   &page=1 &perPage=10                      (pagination)
     */
    public function levelTradeHistory(Request $request)
    {
        try {
            $userId = (int) $this->userid;

            $level = $request->input('level');
            $level = ($level === null || $level === '') ? null : (int) $level;
            if ($level !== null && ($level < 1 || $level > 10)) {
                $level = null; // out of range -> fall back to "all levels"
            }

            $perPage = (int) $request->input('perPage', 10);
            $perPage = max(1, min(100, $perPage));

            $frmDate = $request->input('frmDate');
            $toDate  = $request->input('toDate');

            $emptyResponse = function () use ($level) {
                return response()->json([
                    'data'    => [],
                    'meta'    => ['current_page' => 1, 'last_page' => 1, 'per_page' => 10, 'total' => 0],
                    'summary' => ['total_profit_commission' => 0, 'total_trades' => 0],
                    'levels'  => [],
                    'level'   => $level,
                    'message' => 'success',
                ], 200);
            };

            // The 10-level snapshot only exists after the commission migration ran.
            if (!Schema::hasColumn('trade', 'lv1_inviter_id')) {
                return $emptyResponse();
            }

            // Downline users keyed by id -> level/identity (max 10 levels).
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

            $applyDateFilters = function ($query) use ($frmDate, $toDate) {
                if ($frmDate) {
                    $query->whereDate('trade.created_at', '>=', $frmDate);
                }
                if ($toDate) {
                    $query->whereDate('trade.created_at', '<=', $toDate);
                }
            };

            // ---- rows (paginated) -------------------------------------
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
            $applyDateFilters($query);

            $page = $query->paginate($perPage);

            $statusLabels = [0 => 'Running', 1 => 'Completed', 2 => 'Failed', 3 => 'Cancelled'];

            $rows = collect($page->items())->map(function ($trade) use ($downline, $statusLabels) {
                $traderId    = (int) $trade->user_id;
                $info        = $downline[$traderId] ?? null;
                $traderLevel = $info ? (int) $info['level'] : null;

                $commissionPercent = null;
                $profitCommission  = 0.0;
                if ($traderLevel !== null) {
                    $percent = $trade->{"lv{$traderLevel}_commission_percent"} ?? null;
                    $amount  = $trade->{"lv{$traderLevel}_profit_commission"} ?? null;
                    $commissionPercent = ($percent === null) ? null : round((float) $percent, 2);
                    $profitCommission  = ($amount === null) ? 0.0 : round((float) $amount, 6);
                }

                $duration = $trade->durationDay
                    ?? (($trade->durationHours ?? null) !== null ? $trade->durationHours . ' sec' : null);
                $status = (int) $trade->status;

                return [
                    'id'                 => (int) $trade->id,
                    'tradeID'            => $trade->tradeID ?: null,
                    'trade_id'           => $trade->tradeID ?: ('#' . $trade->id),
                    'trader_id'          => $traderId,
                    'trader_ocn_id'      => $info['ocn_id'] ?? null,
                    'trader_name'        => $info['name'] ?? null,
                    'trader_email'       => $info['email'] ?? null,
                    'username'           => ($info['name'] ?? null) ?: ($info['email'] ?? null),
                    'category_name'      => $trade->category_name ?: null,
                    'subcategory_name'   => $trade->subcategory_name ?: null,
                    'trade_pair'         => $trade->subcategory_name
                        ? $trade->subcategory_name . '/USDT'
                        : ($trade->category_name ?: '—'),
                    'tradeAmount'        => round((float) ($trade->tradeAmount ?? 0), 2),
                    'trade_amount'       => round((float) ($trade->tradeAmount ?? 0), 2),
                    'duration'           => $duration,
                    'trade_duration'     => $duration,
                    'durationPercentage' => (int) ($trade->durationPercentage ?? 0),
                    'profit_percent'     => (int) ($trade->durationPercentage ?? 0),
                    'estProfit'          => round((float) ($trade->estProfit ?? 0), 2),
                    'profit_amount'      => round((float) ($trade->net_profit ?? 0), 6),
                    'net_profit'         => round((float) ($trade->net_profit ?? 0), 6),
                    'status'             => $status,
                    'status_label'       => $statusLabels[$status] ?? 'Unknown',
                    'created_at'         => (string) $trade->created_at,
                    'trade_date'         => !empty($trade->created_at)
                        ? date('Y-m-d H:i:s', strtotime($trade->created_at))
                        : '—',
                    'affiliate_level'    => $traderLevel,
                    'level'              => $traderLevel,
                    'commission_percent' => $commissionPercent,
                    'profit_commission'  => $profitCommission,
                    'commission_percent_column' => $traderLevel !== null ? "lv{$traderLevel}_commission_percent" : null,
                    'profit_commission_column'  => $traderLevel !== null ? "lv{$traderLevel}_profit_commission" : null,
                ];
            })->values();

            // ---- per level summary + grand total over all filtered rows ----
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
                        ->whereIn('trade.user_id', $levelIds)
                        ->whereIn('trade.status', [0, 1]);
                    $applyDateFilters($summaryQuery);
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
                'data'    => $rows,
                'meta'    => [
                    'current_page' => $page->currentPage(),
                    'last_page'    => $page->lastPage(),
                    'per_page'     => $page->perPage(),
                    'total'        => $page->total(),
                ],
                'summary' => [
                    'total_profit_commission' => round($totalCommission, 6),
                    'total_trades'            => $page->total(),
                ],
                'levels'  => $levels,
                'level'   => $level,
                'message' => 'success',
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error retrieving level trade history: ' . $e->getMessage());

            return response()->json([
                'data'    => [],
                'meta'    => ['current_page' => 1, 'last_page' => 1, 'per_page' => 10, 'total' => 0],
                'summary' => ['total_profit_commission' => 0, 'total_trades' => 0],
                'levels'  => [],
                'message' => 'Failed to retrieve trade history. Please try again later.',
            ], 500);
        }
    }

    public function getLevelOneDetails(Request $request)
    {

        $userId           = $this->userid;
        $email            = $request->email;
        $frmDate          = $request->frmDate;
        $toDate           = $request->toDate;

        $query = User::where('ref_id', $userId)->select('id', 'ocn_id', 'ocn_address', 'name', 'email', 'created_at', 'ref_id');

        if ($email) {
            $query->where('email', 'like', '%' . $email . '%');
        }

        if ($frmDate && $toDate) {
            $query->whereBetween('created_at', [$frmDate, $toDate]);
        } elseif ($frmDate) {
            $query->where('created_at', '>=', $frmDate);
        } elseif ($toDate) {
            $query->where('created_at', '<=', $toDate);
        }

        $checkL1 = $query->get();
        $this->attachMemberProfits($checkL1, 1);
        return response()->json([
            'level_data'        => $checkL1,
            'teamCount'         => count($checkL1),
            'usdt'              => round($checkL1->sum('profit'), 6),
            'commission_percent'=> $this->commissionPercentForLevel(1),
        ]);
    }

    public function getLevelTwoDetails(Request $request)
    {
        $userId           = $this->userid;
        $email            = $request->email;
        $frmDate          = $request->frmDate;
        $toDate           = $request->toDate;

        $checkL1          = User::where('ref_id', $userId)->select('id', 'ocn_id', 'ocn_address', 'name', 'email', 'created_at', 'ref_id')->get();
        $level1_ids       = $checkL1->pluck('id')->toArray();

        $query            = User::whereIn('ref_id', $level1_ids)->select('id', 'ocn_id', 'ocn_address', 'name', 'email', 'created_at', 'ref_id');

        if ($email) {
            $query->where('email', 'like', '%' . $email . '%');
        }

        if ($frmDate && $toDate) {
            $query->whereBetween('created_at', [$frmDate, $toDate]);
        } elseif ($frmDate) {
            $query->where('created_at', '>=', $frmDate);
        } elseif ($toDate) {
            $query->where('created_at', '<=', $toDate);
        }

        $checkL1 = $query->get();
        $this->attachMemberProfits($checkL1, 2);
        return response()->json([
            'level_data'        => $checkL1,
            'teamCount'         => count($checkL1),
            'usdt'              => round($checkL1->sum('profit'), 6),
            'commission_percent'=> $this->commissionPercentForLevel(2),
        ]);
    }

    public function getLevelThreeDetails(Request $request)
    {
        $userId           = $this->userid;
        $email            = $request->email;
        $frmDate          = $request->frmDate;
        $toDate           = $request->toDate;

        $checkL1          = User::where('ref_id', $userId)->select('id', 'ocn_id', 'ocn_address', 'name', 'email', 'created_at', 'ref_id')->get();
        $level1_ids       = $checkL1->pluck('id')->toArray();

        $checkL2          = User::whereIn('ref_id', $level1_ids)->select('id', 'name', 'email', 'created_at', 'ref_id')->get();
        $level2_ids       = $checkL2->pluck('id')->toArray();
        $query            = User::whereIn('ref_id', $level2_ids)->select('id', 'ocn_id', 'ocn_address', 'name', 'email', 'created_at', 'ref_id');

        if ($email) {
            $query->where('email', 'like', '%' . $email . '%');
        }

        if ($frmDate && $toDate) {
            $query->whereBetween('created_at', [$frmDate, $toDate]);
        } elseif ($frmDate) {
            $query->where('created_at', '>=', $frmDate);
        } elseif ($toDate) {
            $query->where('created_at', '<=', $toDate);
        }

        $checkL1 = $query->get();
        $this->attachMemberProfits($checkL1, 3);
        return response()->json([
            'level_data'        => $checkL1,
            'teamCount'         => count($checkL1),
            'usdt'              => round($checkL1->sum('profit'), 6),
            'commission_percent'=> $this->commissionPercentForLevel(3),
        ]);
    }

    /**
     * Generic level history for Level 1 ... Level N, where N is the deepest
     * active level configured in affiliate_setup.
     * Walks the referral tree down to the requested level and returns the
     * members found there, with the same shape as getLevelOne/Two/ThreeDetails.
     */
    public function getLevelDetailsByLevel(Request $request)
    {
        $level            = (int) $request->input('level', 1);
        // Never walk past level 10 (commission is configured for 10 levels only)
        // or the deepest level configured in affiliate_setup.
        $level            = max(1, min(10, AffiliateSetup::maxActiveLevel(), $level));

        $email            = $request->email;
        $frmDate          = $request->frmDate;
        $toDate           = $request->toDate;

        // Descend the tree level - 1 times to reach the parents of this level.
        $parentIds        = [$this->userid];
        for ($depth = 1; $depth < $level; $depth++) {
            $parentIds = User::whereIn('ref_id', $parentIds)->pluck('id')->toArray();
            if (empty($parentIds)) {
                break;
            }
        }

        $query = User::whereIn('ref_id', $parentIds)->select('id', 'ocn_id', 'ocn_address', 'name', 'email', 'created_at', 'ref_id');

        if ($email) {
            $query->where('email', 'like', '%' . $email . '%');
        }

        if ($frmDate && $toDate) {
            $query->whereBetween('created_at', [$frmDate, $toDate]);
        } elseif ($frmDate) {
            $query->where('created_at', '>=', $frmDate);
        } elseif ($toDate) {
            $query->where('created_at', '<=', $toDate);
        }

        $levelData = $query->get();
        $this->attachMemberProfits($levelData, $level);
        return response()->json([
            'level_data'        => $levelData,
            'teamCount'         => count($levelData),
            'usdt'              => round($levelData->sum('profit'), 6),
            'level'             => $level,
            'commission_percent'=> $this->commissionPercentForLevel($level),
        ]);
    }

    public function getLevelthree(Request $request)
    {
        $userId           = $this->userid;
        $email            = $request->email;
        $frmDate          = $request->frmDate;
        $toDate           = $request->toDate;

        $checkL1          = User::where('ref_id', $userId)->select('id', 'ocn_id', 'ocn_address', 'name', 'email', 'created_at', 'ref_id')->get();
        $level1_ids       = $checkL1->pluck('id')->toArray();

        $checkL2          = User::whereIn('ref_id', $level1_ids)->select('id', 'name', 'email', 'created_at', 'ref_id')->get();
        $level2_ids       = $checkL2->pluck('id')->toArray();

        $checkL3          = User::whereIn('ref_id', $level2_ids)->select('id', 'name', 'email', 'created_at', 'ref_id')->get();
        $level3_ids       = $checkL3->pluck('id')->toArray();

        $combinedUsers = User::select('id', 'ocn_id', 'ocn_address', 'name', 'email', 'created_at', 'ref_id')
            ->where('ref_id', $userId)
            ->orWhereIn('ref_id', $level1_ids)
            ->orWhereIn('ref_id', $level2_ids)
            ->get();

        $query            = User::select('id', 'ocn_id', 'ocn_address', 'name', 'email', 'created_at', 'ref_id')
            ->where('ref_id', $userId)
            ->orWhereIn('ref_id', $level1_ids)
            ->orWhereIn('ref_id', $level2_ids);

        if ($email) {
            $query->where('email', 'like', '%' . $email . '%');
        }

        if ($frmDate && $toDate) {
            $query->whereBetween('created_at', [$frmDate, $toDate]);
        } elseif ($frmDate) {
            $query->where('created_at', '>=', $frmDate);
        } elseif ($toDate) {
            $query->where('created_at', '<=', $toDate);
        }

        $checkL1 = $query->get();
        // "All" page: profit across every referral level (lv1 .. lv10 columns).
        $this->attachMemberProfits($checkL1, 0);
        return response()->json([
            'level_data'        => $checkL1,
            'teamCount'         => count($checkL1),
            'usdt'              => round($checkL1->sum('profit'), 6),
            'commission_percent'=> null, // All levels – no single rate applies
        ]);
    }
}
