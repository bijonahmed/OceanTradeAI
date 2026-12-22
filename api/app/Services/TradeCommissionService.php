<?php

namespace App\Services;

use App\Models\AffiliateSetup;
use App\Models\Trade;
use App\Models\TradeCommission;
use App\Models\TransactionHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Automatic 10-Level Inviter ID mapping + Profit Commission calculation.
 *
 * - Called automatically when a trade is created  -> captureForTrade()
 * - Called automatically when a trade is settled  -> distributePendingForCompletedTrades()
 *
 * Rules:
 *  - The referral chain is always recalculated on the backend from users.ref_id
 *    (never trusted from the frontend).
 *  - Commission percentages are snapshotted from affiliate_setup at trade creation,
 *    so later affiliate changes never rewrite historical trades.
 *  - Commission is only credited to inviter wallets after the trade completes (status = 1).
 *  - Distribution is idempotent: a ledger row can only be claimed once.
 */
class TradeCommissionService
{
    public const MAX_LEVELS            = 10;
    public const STATUS_PENDING        = 'pending';
    public const STATUS_CALCULATED     = 'calculated';
    public const STATUS_FAILED         = 'failed';
    public const STATUS_DISTRIBUTED    = 'distributed';
    public const STATUS_PARTIAL        = 'partial';

    public const LEDGER_PENDING        = 0;
    public const LEDGER_DISTRIBUTED    = 1;

    /* ------------------------------------------------------------------ *
     * Step 1-3: trace the inviter hierarchy Level 1 -> Level 10
     * ------------------------------------------------------------------ */

    /**
     * Walk users.ref_id up to 10 levels starting from the trader.
     * Stops on missing inviter, deleted user, self-reference or circular data.
     *
     * @return array<int, int|null> [1 => inviterId|null, ..., 10 => inviterId|null]
     */
    public function buildInviterChain(int $traderId): array
    {
        $chain     = array_fill(1, self::MAX_LEVELS, null);
        $visited   = [$traderId];   // prevents circular referral loops
        $currentId = $traderId;

        for ($level = 1; $level <= self::MAX_LEVELS; $level++) {
            $user = User::query()->select('id', 'ref_id')->find($currentId);

            // Missing relationship or broken data -> stop traversal from here on.
            if (!$user || !$user->ref_id) {
                break;
            }

            $inviterId = (int) $user->ref_id;

            // Self reference or circular chain -> stop (never assign the same user twice).
            if ($inviterId === (int) $currentId || in_array($inviterId, $visited, true)) {
                break;
            }

            // Inviter must still exist as a real user.
            if (!User::query()->where('id', $inviterId)->exists()) {
                break;
            }

            $chain[$level] = $inviterId;
            $visited[]     = $inviterId;
            $currentId     = $inviterId;
        }

        return $chain;
    }

    /* ------------------------------------------------------------------ *
     * Step 4: commission percentages from the existing affiliate table
     * ------------------------------------------------------------------ */

    /**
     * Global level-based rates from affiliate_setup (level 1..10).
     * Missing level -> 0. Never hardcoded.
     *
     * @return array<int, float>
     */
    public function loadCommissionRates(): array
    {
        $rates = array_fill(1, self::MAX_LEVELS, 0.0);

        $rows = AffiliateSetup::query()
            ->whereIn('level', range(1, self::MAX_LEVELS))
            ->get(['level', 'trade_profit_comission']);

        foreach ($rows as $row) {
            $rates[(int) $row->level] = (float) $row->trade_profit_comission;
        }

        return $rates;
    }

    /* ------------------------------------------------------------------ *
     * Step 4-6: calculate + persist everything on trade creation
     * ------------------------------------------------------------------ */

    /**
     * Capture the inviter chain, snapshot commission percentages and calculate
     * the (still pending / not payable) profit commission for a new trade.
     * Runs inside a database transaction together with the caller's trade insert.
     */
    public function captureForTrade(Trade $trade): void
    {
        try {
            DB::transaction(function () use ($trade) {
                $traderId = (int) $trade->user_id;
                $chain    = $this->buildInviterChain($traderId);
                $rates    = $this->loadCommissionRates();

                // Actual profit amount of this trade (estProfit - trading_fee).
                $profit = (float) $trade->net_profit;
                if ($profit < 0) {
                    $profit = 0;
                }

                $update   = [
                    'commission_calculation_status' => self::STATUS_CALCULATED,
                    'commission_calculated_at'      => Carbon::now()->format('Y-m-d H:i:s'),
                ];
                $ledger   = [];
                $total    = 0.0;
                $perLevel = [];

                for ($level = 1; $level <= self::MAX_LEVELS; $level++) {
                    $inviterId = $chain[$level];
                    // Inviter missing at this level -> NULL id + 0% (never reuse another level's rate).
                    $percent = $inviterId !== null ? round((float) ($rates[$level] ?? 0), 2) : 0.0;
                    $amount  = ($inviterId !== null && $profit > 0)
                        ? $this->computeCommission($profit, $percent)
                        : 0.0;

                    $update["lv{$level}_inviter_id"]          = $inviterId;
                    $update["lv{$level}_commission_percent"]  = $percent;
                    $update["lv{$level}_profit_commission"]   = $amount;

                    $perLevel[$level] = [
                        'inviter_id' => $inviterId,
                        'percent'    => $percent,
                        'amount'     => $amount,
                    ];
                    $total += $amount;
                }

                // Budget guard: total commission may never exceed the distributable profit.
                if ($profit > 0 && $total > $profit && $total > 0) {
                    $factor = $profit / $total;
                    $total  = 0.0;
                    foreach ($perLevel as $level => $row) {
                        $scaled = round($row['amount'] * $factor, 6);
                        $perLevel[$level]['amount'] = $scaled;
                        $update["lv{$level}_profit_commission"] = $scaled;
                        $total += $scaled;
                    }
                    // Rounding drift: make sure we never exceed the profit.
                    if ($total > $profit) {
                        $adjust = round($total - $profit, 6);
                        foreach (array_reverse(array_keys($perLevel)) as $level) {
                            if ($perLevel[$level]['amount'] > 0) {
                                $newAmount = max(0.0, round($perLevel[$level]['amount'] - $adjust, 6));
                                $update["lv{$level}_profit_commission"] = $newAmount;
                                $total = round($total - ($perLevel[$level]['amount'] - $newAmount), 6);
                                break;
                            }
                        }
                    }
                }

                $update['total_profit_commission'] = round($total, 6);

                Trade::where('id', $trade->id)->update($update);

                // Ledger rows (audit trail) for every level that has an inviter.
                $now = Carbon::now()->format('Y-m-d H:i:s');
                foreach ($perLevel as $level => $row) {
                    if ($row['inviter_id'] === null) {
                        continue;
                    }
                    $ledger[] = [
                        'trade_id'          => $trade->id,
                        'user_id'           => $traderId,
                        'inviter_id'        => $row['inviter_id'],
                        'level'             => $level,
                        'commission_percent'=> $row['percent'],
                        'profit_amount'     => $profit,
                        'profit_commission' => $row['amount'],
                        'status'            => self::LEDGER_PENDING,
                        'calculated_at'     => $now,
                        'created_at'        => $now,
                        'updated_at'        => $now,
                    ];
                }

                if ($ledger) {
                    // Unique(trade_id, level) + retry-safe: never double calculate.
                    TradeCommission::where('trade_id', $trade->id)->delete();
                    TradeCommission::insert($ledger);
                }
            });
        } catch (\Throwable $e) {
            // The trade itself must never fail because of commission bookkeeping.
            Log::error('Trade commission calculation failed for trade #' . $trade->id . ': ' . $e->getMessage());

            try {
                Trade::where('id', $trade->id)
                    ->where('commission_calculation_status', '!=', self::STATUS_CALCULATED)
                    ->update(['commission_calculation_status' => self::STATUS_FAILED]);
            } catch (\Throwable $ignore) {
                // swallow – already logged above
            }
        }
    }

    /* ------------------------------------------------------------------ *
     * Step 6 (spec §6): distribution only after the trade is completed
     * ------------------------------------------------------------------ */

    /**
     * Credit inviter wallets for every completed trade that still has
     * pending commission ledger rows. Safe to call as often as desired.
     */
    public function distributePendingForCompletedTrades(?int $userId = null): void
    {
        try {
            $tradeIds = TradeCommission::query()
                ->where('status', self::LEDGER_PENDING)
                ->distinct()
                ->pluck('trade_id')
                ->all();

            if (!$tradeIds) {
                return;
            }

            $query = Trade::query()
                ->whereIn('id', $tradeIds)
                ->where('status', 1)                       // only completed trades pay out
                ->where('commission_calculation_status', self::STATUS_CALCULATED);

            if ($userId !== null) {
                $query->where('user_id', $userId);
            }

            foreach ($query->get() as $trade) {
                $this->distributeForTrade($trade);
            }
        } catch (\Throwable $e) {
            Log::error('Trade commission distribution failed: ' . $e->getMessage());
        }
    }

    /**
     * Pay out all pending commission rows of one completed trade.
     * Each ledger row is atomically claimed (status 0 -> 1) before the wallet
     * is credited, so the same commission can never be paid twice.
     */
    public function distributeForTrade(Trade $trade): void
    {
        if ((int) $trade->status !== 1) {
            return; // running / failed / cancelled trades never pay commission
        }
        if ($trade->commission_distribution_status === self::STATUS_DISTRIBUTED) {
            return;
        }

        $rows = TradeCommission::query()
            ->where('trade_id', $trade->id)
            ->where('status', self::LEDGER_PENDING)
            ->whereNotNull('inviter_id')
            ->where('profit_commission', '>', 0)
            ->get();

        foreach ($rows as $row) {
            DB::transaction(function () use ($row) {
                // Atomic claim -> only one caller can ever move this row to "distributed".
                $claimed = TradeCommission::where('id', $row->id)
                    ->where('status', self::LEDGER_PENDING)
                    ->update([
                        'status'        => self::LEDGER_DISTRIBUTED,
                        'distributed_at'=> Carbon::now()->format('Y-m-d H:i:s'),
                        'updated_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                    ]);

                if (!$claimed) {
                    return; // someone else already paid this row
                }

                $amount = (float) $row->profit_commission;

                // Credit the inviter's balance (same destination as existing MLM bonuses).
                User::where('id', $row->inviter_id)->update([
                    'available_balance' => DB::raw('COALESCE(available_balance, 0) + ' . $amount),
                ]);

                // Audit trail in the existing ledger table (type 5 = commission).
                TransactionHistory::insert([
                    'user_id'      => $row->inviter_id,
                    'type'         => 5,
                    'last_Id'      => (int) $row->trade_id,
                    'description'  => 'Trade profit commission - Level ' . $row->level . ' (Trade #' . $row->trade_id . ')',
                    'amount'       => (string) $amount,
                    'created_at'   => Carbon::now()->format('Y-m-d H:i:s'),
                    'updated_at'   => Carbon::now()->format('Y-m-d H:i:s'),
                ]);
            });
        }

        $this->refreshDistributionStatus($trade);
    }

    /**
     * Flip the trade-level summary status once all ledger rows are handled.
     */
    public function refreshDistributionStatus(Trade $trade): void
    {
        $total = TradeCommission::where('trade_id', $trade->id)->count();
        if ($total === 0) {
            return; // legacy trade without commission ledger – leave as is
        }

        $pending = TradeCommission::where('trade_id', $trade->id)
            ->where('status', self::LEDGER_PENDING)
            ->count();

        $status = $pending === 0 ? self::STATUS_DISTRIBUTED
                : ($pending < $total ? self::STATUS_PARTIAL : self::STATUS_PENDING);

        Trade::where('id', $trade->id)->update([
            'commission_distribution_status' => $status,
            'updated_at'                     => Carbon::now()->format('Y-m-d H:i:s'),
        ]);
    }

    /* ------------------------------------------------------------------ *
     * Breakdown payload for the trade details / admin screens
     * ------------------------------------------------------------------ */

    /**
     * Full level-wise commission breakdown of one trade.
     *
     * @return array{trade: array, trader: array|null, levels: array<int, array>}
     */
    public function buildBreakdown(Trade $trade): array
    {
        $trader = User::query()->select('id', 'name', 'email', 'ocn_id')->find($trade->user_id);

        $inviterIds = [];
        for ($level = 1; $level <= self::MAX_LEVELS; $level++) {
            $id = $trade->{"lv{$level}_inviter_id"};
            if ($id) {
                $inviterIds[] = (int) $id;
            }
        }

        $inviters = $inviterIds
            ? User::query()->select('id', 'name', 'email', 'ocn_id')->whereIn('id', $inviterIds)->get()->keyBy('id')
            : collect();

        $ledger = TradeCommission::where('trade_id', $trade->id)->get()->keyBy('level');

        $levels = [];
        for ($level = 1; $level <= self::MAX_LEVELS; $level++) {
            $inviterId   = $trade->{"lv{$level}_inviter_id"};
            $inviter     = $inviterId ? $inviters->get((int) $inviterId) : null;
            $ledgerRow   = $ledger->get($level);

            $levels[] = [
                'level'               => $level,
                'inviter_id'          => $inviterId !== null ? (int) $inviterId : null,
                'inviter_name'        => $inviter ? $inviter->name : null,
                'inviter_email'       => $inviter ? $inviter->email : null,
                'inviter_ocn_id'      => $inviter ? $inviter->ocn_id : null,
                'commission_percent'  => (float) $trade->{"lv{$level}_commission_percent"},
                'profit_commission'   => (float) $trade->{"lv{$level}_profit_commission"},
                'distribution_status' => $ledgerRow
                    ? ($ledgerRow->status == self::LEDGER_DISTRIBUTED ? self::STATUS_DISTRIBUTED : self::STATUS_PENDING)
                    : self::STATUS_PENDING,
                'distributed_at'      => $ledgerRow && $ledgerRow->distributed_at ? $ledgerRow->distributed_at->format('Y-m-d H:i:s') : null,
            ];
        }

        return [
            'trade' => [
                'id'                            => (int) $trade->id,
                'tradeID'                       => $trade->tradeID,
                'user_id'                       => (int) $trade->user_id,
                'tradeAmount'                   => (float) $trade->tradeAmount,
                'durationPercentage'            => (float) $trade->durationPercentage,
                'estProfit'                     => (float) $trade->estProfit,
                'trading_fee'                   => (float) $trade->trading_fee,
                'net_profit'                    => (float) $trade->net_profit,
                'status'                        => (int) $trade->status,
                'total_profit_commission'       => (float) $trade->total_profit_commission,
                'commission_calculation_status' => $trade->commission_calculation_status ?? self::STATUS_PENDING,
                'commission_distribution_status'=> $trade->commission_distribution_status ?? self::STATUS_PENDING,
                'commission_calculated_at'      => $trade->commission_calculated_at
                    ? Carbon::parse($trade->commission_calculated_at)->format('Y-m-d H:i:s')
                    : null,
            ],
            'trader' => $trader ? [
                'id'     => (int) $trader->id,
                'name'   => $trader->name,
                'email'  => $trader->email,
                'ocn_id' => $trader->ocn_id,
            ] : null,
            'levels' => $levels,
        ];
    }

    /* ------------------------------------------------------------------ *
     * Decimal-safe calculation helpers
     * ------------------------------------------------------------------ */

    /**
     * Profit Commission = Trade Profit Amount × Commission Percentage / 100
     */
    public function computeCommission(float $profitAmount, float $percent): float
    {
        if ($profitAmount <= 0 || $percent <= 0) {
            return 0.0;
        }

        if (function_exists('bcmul')) {
            $result = bcmul(
                $this->bcscale($profitAmount),
                bcdiv($this->bcscale($percent), '100', 12),
                6
            );
            return round((float) $result, 6);
        }

        return round($profitAmount * $percent / 100, 6);
    }

    private function bcscale(float $value): string
    {
        // Normalise floats such as 4.999999999 into clean decimal strings for BCMath.
        $string = rtrim(rtrim(sprintf('%.8F', $value), '0'), '.');
        return $string === '' || $string === '-' ? '0' : $string;
    }
}
