<?php

namespace App\Http\Controllers\Mining;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mining\MiningCycleActionRequest;
use App\Http\Requests\Mining\RentMiningPackageRequest;
use App\Http\Requests\Mining\StartMiningCycleRequest;
use App\Http\Requests\Mining\UpgradeMiningBoostRequest;
use App\Models\MiningBoostConfiguration;
use App\Models\MiningCategoryDuration;
use App\Models\MiningCycleHistory;
use App\Models\MiningMachine;
use App\Models\MiningRentalPackage;
use App\Models\MiningServicesBuyHistory;
use App\Models\MiningTransaction;
use App\Models\User;
use App\Models\UserMiningBoost;
use App\Models\UserMiningRental;
use App\Services\Mining\MiningCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MiningRentalController extends Controller
{
    /**
     * Flat token charge applied to every boost level-up (duration and power),
     * for every mining machine.
     */
    public const BOOST_LEVEL_UP_COST = 1000;

    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Read the authenticated user id per request (not cached in the
     * constructor) so long-running worker processes stay correct.
     */
    private function authUser(): int
    {
        return (int) auth('api')->id();
    }

    /* =====================================================================
     |  User: rentals
     | =================================================================== */

    public function myRentals(Request $request)
    {
        $this->expireStaleRentals($this->authUser());
        $this->finalizeDueCycles($this->authUser());

        $rentals = UserMiningRental::with(['machine', 'package', 'boosts'])
            ->where('user_id', $this->authUser())
            ->orderByDesc('id')
            ->get()
            ->map(function (UserMiningRental $rental) {
                $durationLevel = $this->boostLevel($rental, 'duration');
                $powerLevel    = $this->boostLevel($rental, 'power');
                $state         = $this->rentalEffectiveState($rental);

                return [
                    'id'                  => $rental->id,
                    'status'              => $state['status'],
                    'machine'             => [
                        'id'    => $rental->machine?->id,
                        'name'  => $rental->machine?->name,
                        'image' => $rental->machine?->image,
                    ],
                    'package'             => $rental->package ? [
                        'id'            => $rental->package->id,
                        'package_name'  => $rental->package->package_name,
                        'duration_days' => $rental->package->duration_days,
                        'price'         => $rental->package->price,
                    ] : null,
                    'rental_price'        => $rental->rental_price,
                    'duration_days'       => $rental->duration_days,
                    'started_at'          => $rental->started_at,
                    'expires_at'          => $rental->expires_at,
                    'duration_boost_level' => $durationLevel,
                    'power_boost_level'   => $powerLevel,
                    'effective_duration_seconds' => $state['duration_seconds'],
                    'effective_power_per_second' => $state['power_per_second'],
                    'cycle_reward'        => $state['cycle_reward'],
                ];
            });

        $usdtBalance = $this->usdtBalance();
        $availableBalance = (float) User::where('id', $this->authUser())->value('available_balance');

        return response()->json([
            'data'               => $rentals,
            'balance'            => (float) $usdtBalance,
            // Wallet that boost upgrades actually debit (users.available_balance)
            'available_balance'  => $availableBalance,
            'boost_upgrade_cost' => (float) self::BOOST_LEVEL_UP_COST,
        ]);
    }

    public function rent(RentMiningPackageRequest $request)
    {
        $now = Carbon::now();

        $result = DB::transaction(function () use ($request, $now) {
            $userId = $this->authUser();

            $this->expireStaleRentals($userId);

            $package = MiningRentalPackage::with('machine')
                ->where('id', (int) $request->mining_rental_package_id)
                ->lockForUpdate()
                ->first();

            if (!$package || (int) $package->status !== 1 || !$package->machine || (int) $package->machine->status !== 1) {
                return $this->fail(422, 'This rental package is not available.');
            }

            $user = User::where('id', $userId)->lockForUpdate()->first();
            if (!$user) {
                return $this->fail(404, 'User not found.');
            }

            $reference = $request->filled('request_id') ? (string) $request->input('request_id') : null;
            if ($reference && MiningTransaction::where('reference', $reference)->exists()) {
                return $this->fail(409, 'This rental request was already processed.');
            }

            $active = UserMiningRental::where('user_id', $userId)
                ->where('mining_machine_id', $package->mining_machine_id)
                ->where('status', 'active')
                ->where('expires_at', '>', $now)
                ->lockForUpdate()
                ->first();

            if ($active) {
                return $this->fail(422, 'You already have an active rental for this machine.');
            }

            $price   = MiningCalculationService::formatAmount($package->price);
            $balance = $this->usdtBalance();

            if ($balance + 0.00000001 < $price) {
                return $this->fail(422, 'Insufficient USDT balance.');
            }

            $newBalance = MiningCalculationService::formatAmount($balance - $price);

            $expiresAt = $now->copy()->addDays((int) $package->duration_days);

            $rental = UserMiningRental::create([
                'user_id'                  => $userId,
                'mining_machine_id'        => $package->mining_machine_id,
                'mining_rental_package_id' => $package->id,
                'rental_price'             => $price,
                'duration_days'            => (int) $package->duration_days,
                'started_at'               => $now,
                'expires_at'               => $expiresAt,
                'duration_boost_level'     => 1,
                'power_boost_level'        => 1,
                'status'                   => 'active',
            ]);

            foreach (['duration', 'power'] as $type) {
                UserMiningBoost::create([
                    'user_mining_rental_id' => $rental->id,
                    'boost_type'            => $type,
                    'level'                 => 1,
                    'total_spent_tokens'    => 0,
                ]);
            }

            MiningTransaction::create([
                'user_id'               => $userId,
                'user_mining_rental_id' => $rental->id,
                'type'                  => 'rental_purchase',
                'amount'                => $price,
                'balance_before'        => $balance,
                'balance_after'         => $newBalance,
                'description'           => 'Rental purchase: ' . $package->machine->name . ' (' . $package->duration_days . ' days)',
                'reference'             => $reference,
                'metadata'              => [
                    'package_id'    => $package->id,
                    'duration_days' => (int) $package->duration_days,
                    'expires_at'    => $expiresAt->toDateTimeString(),
                ],
            ]);

            $this->mirrorLegacyPurchase($rental, $package, $now, $expiresAt);

            return [
                'ok'      => true,
                'status'  => 200,
                'data'    => [
                    'rental_id' => $rental->id,
                    'balance'   => $newBalance,
                    'rental'    => $rental->fresh(['machine', 'package', 'boosts']),
                ],
            ];
        });

        return $this->respond($result);
    }

    /* =====================================================================
     |  User: welcome bonus — free 10 USDT machine for 30 days
     | =================================================================== */

    /**
     * Status of the registration welcome bonus for the current user.
     */
    public function welcomeBonusStatus()
    {
        $userId      = $this->authUser();
        $package     = $this->welcomeBonusPackage();
        $transaction = MiningTransaction::where('user_id', $userId)
            ->where('reference', $this->welcomeBonusReference($userId))
            ->latest('id')
            ->first();

        $claimed = $transaction !== null;
        // Only the dedicated column decides whether the sign-in popup has
        // been seen. Claiming the bonus must NOT hide it: the popup still
        // has to appear on the first visit to the mining page.
        $popupShown = (bool) User::where('id', $userId)->value('mining_signin_popup_shown');

        $rental = null;
        if ($transaction && $transaction->user_mining_rental_id) {
            $found = UserMiningRental::with(['machine', 'package'])
                ->find($transaction->user_mining_rental_id);

            if ($found) {
                $state  = $this->rentalEffectiveState($found);
                $rental = [
                    'id'                       => $found->id,
                    'status'                   => $state['status'],
                    'machine'                  => [
                        'id'    => $found->machine?->id,
                        'name'  => $found->machine?->name,
                        'image' => $found->machine?->image,
                    ],
                    'duration_days'            => (int) $found->duration_days,
                    'started_at'               => $found->started_at,
                    'expires_at'               => $found->expires_at,
                    'is_active'                => $found->status === 'active'
                        && $found->expires_at !== null
                        && $found->expires_at->isFuture(),
                    'effective_power_per_second' => $state['power_per_second'],
                ];
            }
        }

        return response()->json([
            'claimed' => $claimed,
            'shown'   => $popupShown,
            'package' => $package ? [
                'id'            => $package->id,
                'package_name'  => $package->package_name,
                'duration_days' => (int) $package->duration_days,
                'price'         => (float) $package->price,
                'machine'       => [
                    'id'    => $package->machine?->id,
                    'name'  => $package->machine?->name,
                    'image' => $package->machine?->image,
                ],
            ] : null,
            'rental'  => $rental,
        ]);
    }

    /**
     * Mark the one-time welcome bonus / sign-in popup as shown for the
     * authenticated user. The status is stored per user in the database,
     * so it persists across devices and browsers.
     */
    public function markWelcomeBonusShown()
    {
        $userId = $this->authUser();

        $updated = User::where('id', $userId)->update([
            'mining_signin_popup_shown' => true,
            'updated_at' => now(),
        ]);

        if (!$updated) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        return response()->json(['shown' => true]);
    }

    /**
     * Activate the welcome bonus (free 10 USDT machine for 30 days).
     *
     * Claimable at most once per user: `mining_transactions.reference` holds
     * the unique value "welcome_bonus_{userId}", so a duplicate insert is
     * rejected by the database itself. The user row is locked first, which
     * serialises concurrent clicks from the same account.
     */
    public function claimWelcomeBonus()
    {
        $now = Carbon::now();

        $result = DB::transaction(function () use ($now) {
            $userId = $this->authUser();

            $user = User::where('id', $userId)->lockForUpdate()->first();
            if (!$user) {
                return $this->fail(404, 'User not found.');
            }

            $claimed = MiningTransaction::where('reference', $this->welcomeBonusReference($userId))->first();
            if ($claimed) {
                return $this->fail(409, 'The welcome bonus has already been claimed.');
            }

            $package = $this->welcomeBonusPackage();
            if (!$package) {
                return $this->fail(422, 'The welcome bonus is not available right now.');
            }

            $active = UserMiningRental::where('user_id', $userId)
                ->where('mining_machine_id', $package->mining_machine_id)
                ->where('status', 'active')
                ->where('expires_at', '>', $now)
                ->lockForUpdate()
                ->first();

            if ($active) {
                return $this->fail(422, 'You already have an active rental for this machine.');
            }

            $expiresAt = $now->copy()->addDays((int) $package->duration_days);

            $rental = UserMiningRental::create([
                'user_id'                  => $userId,
                'mining_machine_id'        => $package->mining_machine_id,
                'mining_rental_package_id' => $package->id,
                // Welcome bonus is free: nothing is debited from the balance.
                'rental_price'             => 0,
                'duration_days'            => (int) $package->duration_days,
                'started_at'               => $now,
                'expires_at'               => $expiresAt,
                'duration_boost_level'     => 1,
                'power_boost_level'        => 1,
                'status'                   => 'active',
            ]);

            foreach (['duration', 'power'] as $type) {
                UserMiningBoost::create([
                    'user_mining_rental_id' => $rental->id,
                    'boost_type'            => $type,
                    'level'                 => 1,
                    'total_spent_tokens'    => 0,
                ]);
            }

            // The `type` enum has no welcome_bonus value, so the row keeps
            // type=rental_purchase with amount 0; the bonus is identified by
            // its unique reference and the metadata flag.
            MiningTransaction::create([
                'user_id'               => $userId,
                'user_mining_rental_id' => $rental->id,
                'type'                  => 'rental_purchase',
                'amount'                => 0,
                'balance_before'        => null,
                'balance_after'         => null,
                'description'           => 'Welcome bonus: free ' . $package->machine->name . ' (' . (int) $package->duration_days . ' days)',
                'reference'             => $this->welcomeBonusReference($userId),
                'metadata'              => [
                    'welcome_bonus' => true,
                    'package_id'    => $package->id,
                    'package_price' => (float) $package->price,
                    'expires_at'    => $expiresAt->toDateTimeString(),
                ],
            ]);

            // Claiming the bonus does NOT mark the mining sign-in popup as
            // seen — that flag is only written when the popup itself is
            // dismissed (POST /mining/welcome-bonus/shown).

            return [
                'ok'     => true,
                'status' => 200,
                'data'   => [
                    'claimed'       => true,
                    'rental_id'     => $rental->id,
                    'machine'       => [
                        'id'   => $package->machine?->id,
                        'name' => $package->machine?->name,
                    ],
                    'duration_days' => (int) $package->duration_days,
                    'expires_at'    => $expiresAt->toDateTimeString(),
                ],
            ];
        });

        return $this->respond($result);
    }

    /**
     * The advertised bonus package: the active 30-day package worth 10 USDT
     * (Dolphin Digger) on an active machine.
     */
    private function welcomeBonusPackage(): ?MiningRentalPackage
    {
        return MiningRentalPackage::with('machine')
            ->where('duration_days', 30)
            ->where('price', 10)
            ->where('status', 1)
            ->whereHas('machine', fn ($query) => $query->where('status', 1))
            ->orderBy('id')
            ->first();
    }

    private function welcomeBonusReference(int $userId): string
    {
        return 'welcome_bonus_' . $userId;
    }

    /* =====================================================================
     |  User: boost upgrades
     | =================================================================== */

    public function upgrade(UpgradeMiningBoostRequest $request)
    {
        $type = (string) $request->input('boost_type');
        $now  = Carbon::now();

        $result = DB::transaction(function () use ($request, $type, $now) {
            $userId = $this->authUser();

            $rental = UserMiningRental::with('machine')
                ->where('id', (int) $request->input('rental_id'))
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            if (!$rental) {
                return $this->fail(404, 'Rental not found.');
            }

            if ($rental->status !== 'active' || !$rental->expires_at || $rental->expires_at->lte($now)) {
                $this->expireRental($rental, $now);

                return $this->fail(422, 'This rental is expired.');
            }

            if (!$rental->machine) {
                return $this->fail(422, 'Mining machine not found for this rental.');
            }

            $config = MiningBoostConfiguration::where('mining_machine_id', $rental->mining_machine_id)
                ->where('type', $type)
                ->where('status', 1)
                ->first();

            if (!$config) {
                return $this->fail(422, 'This boost is not configured for this machine.');
            }

            $boost = UserMiningBoost::firstOrCreate(
                ['user_mining_rental_id' => $rental->id, 'boost_type' => $type],
                ['level' => 1, 'total_spent_tokens' => 0]
            );
            $boost = UserMiningBoost::where('id', $boost->id)->lockForUpdate()->first();

            $reference = $request->filled('request_id') ? (string) $request->input('request_id') : null;
            if ($reference && MiningTransaction::where('reference', $reference)->exists()) {
                return $this->fail(409, 'This upgrade request was already processed.');
            }

            $currentLevel = (int) $boost->level;
            $maxLevel     = (int) $config->max_level;

            if ($currentLevel >= $maxLevel) {
                return $this->fail(422, 'Maximum boost level reached.');
            }

            $nextLevel = $currentLevel + 1;

            // Machine-specific token charge for one boost level-up. The amount is
            // derived from the machine, never from a client-supplied value.
            $cost = MiningCalculationService::formatAmount($this->boostLevelUpCost($rental->machine));

            $user = User::where('id', $userId)->lockForUpdate()->first();
            $balance = (float) $user->available_balance;

            if ($balance + 0.00000001 < $cost) {
                return $this->fail(422, 'Insufficient token balance.');
            }

            $newBalance = MiningCalculationService::formatAmount($balance - $cost);
            $user->available_balance = $newBalance;
            $user->save();

            $boost->level = $nextLevel;
            $boost->total_spent_tokens = MiningCalculationService::formatAmount((float) $boost->total_spent_tokens + $cost);
            $boost->save();

            if ($type === 'duration') {
                $rental->duration_boost_level = $nextLevel;
            } else {
                $rental->power_boost_level = $nextLevel;
            }
            $rental->save();

            MiningTransaction::create([
                'user_id'               => $userId,
                'user_mining_rental_id' => $rental->id,
                'type'                  => $type === 'duration' ? 'duration_upgrade' : 'power_upgrade',
                'amount'                => $cost,
                'balance_before'        => $balance,
                'balance_after'         => $newBalance,
                'description'           => ucfirst($type) . ' boost upgraded to level ' . $nextLevel,
                'reference'             => $reference,
                'metadata'              => [
                    'boost_type'      => $type,
                    'from_level'      => $currentLevel,
                    'to_level'        => $nextLevel,
                    'configuration_id' => $config->id,
                ],
            ]);

            return [
                'ok'     => true,
                'status' => 200,
                'data'   => [
                    'rental_id'         => $rental->id,
                    'boost_type'        => $type,
                    'previous_level'    => $currentLevel,
                    'level'             => $nextLevel,
                    'max_level'         => $maxLevel,
                    'token_cost'        => $cost,
                    'balance'           => $newBalance,
                    'total_spent_tokens' => $boost->total_spent_tokens,
                ],
            ];
        });

        return $this->respond($result);
    }

    /* =====================================================================
     |  User: mining cycles
     | =================================================================== */

    public function startCycle(StartMiningCycleRequest $request)
    {
        return $this->startOrRestart((int) $request->input('rental_id'), false);
    }

    public function restartCycle(StartMiningCycleRequest $request)
    {
        return $this->startOrRestart((int) $request->input('rental_id'), true);
    }

    private function startOrRestart(int $rentalId, bool $restart)
    {
        $now = Carbon::now();

        $result = DB::transaction(function () use ($rentalId, $restart, $now) {
            $userId = $this->authUser();

            $rental = UserMiningRental::with('machine')
                ->where('id', $rentalId)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            if (!$rental) {
                return $this->fail(404, 'Rental not found.');
            }

            if ($rental->status !== 'active' || !$rental->expires_at || $rental->expires_at->lte($now)) {
                $this->expireRental($rental, $now);

                return $this->fail(422, 'This rental is expired.');
            }

            $running = MiningCycleHistory::where('user_mining_rental_id', $rental->id)
                ->where('status', 'running')
                ->lockForUpdate()
                ->get();

            foreach ($running as $cycle) {
                $this->finalizeCycle($cycle, $now);
            }

            $stillRunning = MiningCycleHistory::where('user_mining_rental_id', $rental->id)
                ->where('status', 'running')
                ->exists();

            if ($stillRunning) {
                return $this->fail(409, 'A mining cycle is already running for this rental.');
            }

            $durationConfig = MiningBoostConfiguration::with('levels')
                ->where('mining_machine_id', $rental->mining_machine_id)
                ->where('type', 'duration')
                ->where('status', 1)
                ->first();
            $powerConfig = MiningBoostConfiguration::with('levels')
                ->where('mining_machine_id', $rental->mining_machine_id)
                ->where('type', 'power')
                ->where('status', 1)
                ->first();

            $durationLevel = $this->boostLevel($rental, 'duration');
            $powerLevel    = $this->boostLevel($rental, 'power');

            $durationSeconds = $durationConfig
                ? MiningCalculationService::valueForLevel($durationConfig, $durationLevel)
                : (float) MiningCalculationService::machineBaseDurationSeconds($rental->machine);

            $powerPerSecond = $powerConfig
                ? MiningCalculationService::valueForLevel($powerConfig, $powerLevel)
                : (float) $rental->machine->minining_amount_per_secnd;

            $plannedSeconds = max(1, (int) round($durationSeconds));
            $endsAt         = $now->copy()->addSeconds($plannedSeconds);

            $cycle = MiningCycleHistory::create([
                'user_mining_rental_id'      => $rental->id,
                'user_id'                    => $userId,
                'mining_machine_id'          => $rental->mining_machine_id,
                'started_at'                 => $now,
                'ends_at'                    => $endsAt,
                'planned_duration_seconds'   => $plannedSeconds,
                'power_per_second'           => $powerPerSecond,
                'duration_boost_level'       => $durationLevel,
                'power_boost_level'          => $powerLevel,
                'mined_seconds'              => 0,
                'reward_amount'              => 0,
                'status'                     => 'running',
            ]);

            return [
                'ok'     => true,
                'status' => 200,
                'data'   => $this->cyclePayload($cycle->fresh()),
            ];
        });

        return $this->respond($result);
    }

    public function stopCycle(MiningCycleActionRequest $request)
    {
        $now = Carbon::now();

        $result = DB::transaction(function () use ($request, $now) {
            $cycle = MiningCycleHistory::where('id', (int) $request->input('cycle_id'))
                ->where('user_id', $this->authUser())
                ->lockForUpdate()
                ->first();

            if (!$cycle) {
                return $this->fail(404, 'Mining cycle not found.');
            }

            if ($cycle->status !== 'running') {
                return $this->fail(409, 'This mining cycle is not running.');
            }

            $this->finalizeCycle($cycle, $now);

            return [
                'ok'     => true,
                'status' => 200,
                'data'   => $this->cyclePayload($cycle->fresh()),
            ];
        });

        return $this->respond($result);
    }

    public function completeCycle(MiningCycleActionRequest $request)
    {
        $now = Carbon::now();

        $result = DB::transaction(function () use ($request, $now) {
            $cycle = MiningCycleHistory::where('id', (int) $request->input('cycle_id'))
                ->where('user_id', $this->authUser())
                ->lockForUpdate()
                ->first();

            if (!$cycle) {
                return $this->fail(404, 'Mining cycle not found.');
            }

            if ($cycle->reward_claimed_at !== null) {
                return $this->fail(409, 'This mining reward was already claimed.');
            }

            if ($cycle->status === 'running') {
                if ($now->lt($cycle->ends_at)) {
                    return $this->fail(422, 'This mining cycle is still running.');
                }
                $this->finalizeCycle($cycle, $now);
                $cycle->refresh();
            }

            $reward = MiningCalculationService::formatAmount($cycle->reward_amount);

            $user    = User::where('id', $this->authUser())->lockForUpdate()->first();
            $balance = (float) $user->available_balance;
            $newBalance = MiningCalculationService::formatAmount($balance + $reward);

            if ($reward > 0) {
                $user->available_balance = $newBalance;
                $user->save();

                MiningTransaction::create([
                    'user_id'               => $this->authUser(),
                    'user_mining_rental_id' => $cycle->user_mining_rental_id,
                    'type'                  => 'mining_reward',
                    'amount'                => $reward,
                    'balance_before'        => $balance,
                    'balance_after'         => $newBalance,
                    'description'           => 'Mining reward for cycle #' . $cycle->id,
                    'reference'             => 'cycle_reward_' . $cycle->id,
                    'metadata'              => [
                        'cycle_id'    => $cycle->id,
                        'mined_seconds' => $cycle->mined_seconds,
                        'power_per_second' => $cycle->power_per_second,
                    ],
                ]);
            }

            $cycle->reward_claimed_at = $now;
            if ($cycle->status === 'stopped') {
                $cycle->completed_at = $cycle->completed_at ?: $now;
            }
            $cycle->save();

            return [
                'ok'     => true,
                'status' => 200,
                'data'   => array_merge($this->cyclePayload($cycle->fresh()), [
                    'reward_credited' => $reward,
                    'balance'         => $newBalance,
                ]),
            ];
        });

        return $this->respond($result);
    }

    public function cycleHistory(Request $request)
    {
        $this->expireStaleRentals($this->authUser());
        $this->finalizeDueCycles($this->authUser());

        $query = MiningCycleHistory::with('machine')
            ->where('user_id', $this->authUser())
            ->orderByDesc('id');

        if ($request->filled('rental_id')) {
            $query->where('user_mining_rental_id', (int) $request->input('rental_id'));
        }

        $page     = max(1, (int) $request->input('page', 1));
        $pageSize = max(1, min(100, (int) $request->input('pageSize', 10)));
        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        return response()->json([
            'data'          => $paginator->getCollection()->map(fn ($c) => $this->cyclePayload($c))->values(),
            'current_page'  => $paginator->currentPage(),
            'total_pages'   => $paginator->lastPage(),
            'total_records' => $paginator->total(),
        ]);
    }

    /* =====================================================================
     |  Admin list endpoints
     | =================================================================== */

    public function adminRentals(Request $request)
    {
        $this->expireStaleRentals(null);
        $this->finalizeDueCycles(null);

        $page     = max(1, (int) $request->input('page', 1));
        $pageSize = max(1, min(100, (int) $request->input('pageSize', 10)));

        $query = UserMiningRental::with(['user:id,name,email', 'machine:id,name,image', 'package:id,package_name', 'boosts'])
            ->orderByDesc('id');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('searchQuery')) {
            $search = $request->input('searchQuery');
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%"));
        }

        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        $rows = $paginator->getCollection()->map(function (UserMiningRental $r) {
            return [
                'id'                   => $r->id,
                'user'                 => $r->user ? ['id' => $r->user->id, 'name' => $r->user->name, 'email' => $r->user->email] : null,
                'machine'              => $r->machine ? ['id' => $r->machine->id, 'name' => $r->machine->name, 'image' => $r->machine->image] : null,
                'package'              => $r->package ? ['id' => $r->package->id, 'package_name' => $r->package->package_name] : null,
                'rental_price'         => $r->rental_price,
                'duration_days'        => $r->duration_days,
                'started_at'           => $r->started_at,
                'expires_at'           => $r->expires_at,
                'duration_boost_level' => $this->boostLevel($r, 'duration'),
                'power_boost_level'    => $this->boostLevel($r, 'power'),
                'status'               => $r->status,
            ];
        });

        return response()->json([
            'data'          => $rows,
            'current_page'  => $paginator->currentPage(),
            'total_pages'   => $paginator->lastPage(),
            'total_records' => $paginator->total(),
        ]);
    }

    public function adminCycles(Request $request)
    {
        $this->finalizeDueCycles(null);

        $page     = max(1, (int) $request->input('page', 1));
        $pageSize = max(1, min(100, (int) $request->input('pageSize', 10)));

        $query = MiningCycleHistory::with(['machine:id,name', 'rental.user:id,name,email'])
            ->orderByDesc('id');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        $rows = $paginator->getCollection()->map(function (MiningCycleHistory $c) {
            return array_merge($this->cyclePayload($c), [
                'user'    => $c->rental && $c->rental->user ? ['id' => $c->rental->user->id, 'name' => $c->rental->user->name, 'email' => $c->rental->user->email] : null,
                'machine' => $c->machine ? ['id' => $c->machine->id, 'name' => $c->machine->name] : null,
            ]);
        });

        return response()->json([
            'data'          => $rows,
            'current_page'  => $paginator->currentPage(),
            'total_pages'   => $paginator->lastPage(),
            'total_records' => $paginator->total(),
        ]);
    }

    /* =====================================================================
     |  State maintenance
     | =================================================================== */

    /**
     * Expire active rentals that passed expires_at and reset their boosts.
     * Pass null to process every user (admin / scheduled job).
     */
    public function expireStaleRentals(?int $userId = null): int
    {
        $now   = Carbon::now();
        $query = UserMiningRental::where('status', 'active')->where('expires_at', '<=', $now);
        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        $count = 0;
        foreach ($query->get() as $rental) {
            DB::transaction(function () use ($rental, $now, &$count) {
                $fresh = UserMiningRental::where('id', $rental->id)->lockForUpdate()->first();
                if ($fresh && $fresh->status === 'active' && $fresh->expires_at && $fresh->expires_at->lte($now)) {
                    $this->expireRental($fresh, $now);
                    $count++;
                }
            });
        }

        return $count;
    }

    /**
     * Auto-stop running cycles whose configured duration has finished.
     */
    public function finalizeDueCycles(?int $userId = null): int
    {
        $now   = Carbon::now();
        $query = MiningCycleHistory::where('status', 'running')->where('ends_at', '<=', $now);
        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        $count = 0;
        foreach ($query->get() as $cycle) {
            DB::transaction(function () use ($cycle, $now, &$count) {
                $fresh = MiningCycleHistory::where('id', $cycle->id)->lockForUpdate()->first();
                if ($fresh && $fresh->status === 'running' && $fresh->ends_at->lte($now)) {
                    $this->finalizeCycle($fresh, $now);
                    $count++;
                }
            });
        }

        return $count;
    }

    /* =====================================================================
     |  Internal helpers
     | =================================================================== */

    private function expireRental(UserMiningRental $rental, Carbon $now): void
    {
        // Finalize any running cycle at the expiry time boundary.
        $running = MiningCycleHistory::where('user_mining_rental_id', $rental->id)
            ->where('status', 'running')
            ->lockForUpdate()
            ->get();

        foreach ($running as $cycle) {
            $this->finalizeCycle($cycle, $now);
        }

        // Reset boost levels. The next rental always starts at level 1.
        UserMiningBoost::where('user_mining_rental_id', $rental->id)->update([
            'level'              => 1,
            'total_spent_tokens' => 0,
            'updated_at'         => $now,
        ]);

        $rental->status               = 'expired';
        $rental->duration_boost_level = 1;
        $rental->power_boost_level    = 1;
        $rental->save();
    }

    private function finalizeCycle(MiningCycleHistory $cycle, Carbon $now): void
    {
        if ($cycle->status !== 'running') {
            return;
        }

        $planned = (int) $cycle->planned_duration_seconds;
        $endsAt  = $cycle->ends_at;

        if ($now->gte($endsAt)) {
            $mined = $planned;
            $cycle->status       = 'completed';
            $cycle->completed_at = $cycle->completed_at ?: $endsAt;
            $cycle->stopped_at   = $cycle->stopped_at ?: $endsAt;
        } else {
            $elapsed = max(0, $now->timestamp - $cycle->started_at->timestamp);
            $mined   = min($elapsed, $planned);
            $cycle->status     = 'stopped';
            $cycle->stopped_at = $now;
        }

        $cycle->mined_seconds = $mined;
        $cycle->reward_amount = MiningCalculationService::miningReward((float) $cycle->power_per_second, (float) $mined);
        $cycle->save();
    }

    private function boostLevel(UserMiningRental $rental, string $type): int
    {
        $boost = $rental->relationLoaded('boosts')
            ? $rental->boosts->firstWhere('boost_type', $type)
            : $rental->boosts()->where('boost_type', $type)->first();

        return $boost ? max(1, (int) $boost->level) : 1;
    }

    /**
     * Machine-specific token charge for a single boost level-up.
     * Defaults to BOOST_LEVEL_UP_COST for any machine not in the map.
     */
    private function boostLevelUpCost(?MiningMachine $machine): float
    {
        $prices = [
            'dolphin digger'   => 1000,
            'shark driller'    => 1500,
            'orca drillmaster' => 2500,
            'whale excavator'  => 4000,
        ];

        $name = strtolower(trim((string) ($machine?->name ?? '')));

        return (float) ($prices[$name] ?? self::BOOST_LEVEL_UP_COST);
    }

    private function rentalEffectiveState(UserMiningRental $rental): array
    {
        $durationLevel = $this->boostLevel($rental, 'duration');
        $powerLevel    = $this->boostLevel($rental, 'power');

        $durationConfig = MiningBoostConfiguration::with('levels')
            ->where('mining_machine_id', $rental->mining_machine_id)
            ->where('type', 'duration')->first();
        $powerConfig = MiningBoostConfiguration::with('levels')
            ->where('mining_machine_id', $rental->mining_machine_id)
            ->where('type', 'power')->first();

        $durationSeconds = $durationConfig
            ? MiningCalculationService::valueForLevel($durationConfig, $durationLevel)
            : (float) MiningCalculationService::machineBaseDurationSeconds($rental->machine);

        $powerPerSecond = $powerConfig
            ? MiningCalculationService::valueForLevel($powerConfig, $powerLevel)
            : (float) $rental->machine->minining_amount_per_secnd;

        return [
            'status'            => $rental->status,
            'duration_seconds'  => MiningCalculationService::formatAmount($durationSeconds),
            'power_per_second'  => MiningCalculationService::formatAmount($powerPerSecond),
            'cycle_reward'      => MiningCalculationService::miningReward($powerPerSecond, round($durationSeconds)),
        ];
    }

    private function cyclePayload(MiningCycleHistory $cycle): array
    {
        return [
            'id'                       => $cycle->id,
            'rental_id'                => $cycle->user_mining_rental_id,
            'machine_id'               => $cycle->mining_machine_id,
            'machine_name'             => $cycle->relationLoaded('machine') ? $cycle->machine?->name : null,
            'started_at'               => $cycle->started_at,
            'ends_at'                  => $cycle->ends_at,
            'stopped_at'               => $cycle->stopped_at,
            'completed_at'             => $cycle->completed_at,
            'planned_duration_seconds' => $cycle->planned_duration_seconds,
            'power_per_second'         => $cycle->power_per_second,
            'duration_boost_level'     => $cycle->duration_boost_level,
            'power_boost_level'        => $cycle->power_boost_level,
            'mined_seconds'            => $cycle->mined_seconds,
            'reward_amount'            => $cycle->reward_amount,
            'reward_claimed_at'        => $cycle->reward_claimed_at,
            'claimed'                  => $cycle->reward_claimed_at !== null,
            'status'                   => $cycle->status,
        ];
    }

    /**
     * Legacy mirror so old purchase history screens keep their data.
     */
    private function mirrorLegacyPurchase(UserMiningRental $rental, MiningRentalPackage $package, Carbon $start, Carbon $expiresAt): void
    {
        if (!$package->machine || !$package->machine->legacy_category_id) {
            return;
        }

        $lastId = MiningServicesBuyHistory::insertGetId([
            'user_id'                       => $rental->user_id,
            'purchase_by'                   => $this->authUser(),
            'mining_category_id'            => $package->machine->legacy_category_id,
            'mining_category_duration_id'   => $package->legacy_duration_id,
            'duration'                      => (string) $package->duration_days,
            'service_price'                 => (int) round((float) $package->price),
            'start_date'                    => $start->format('Y-m-d'),
            'end_date'                      => $expiresAt->format('Y-m-d'),
        ]);

        $rental->updateQuietly(['legacy_purchase_id' => $lastId]);
    }

    private function usdtBalance(): float
    {
        $response = app('App\\Http\\Controllers\\Balance\\BalanceController')->getBalance();
        return (float) ($response instanceof \Illuminate\Http\JsonResponse ? ($response->getData(true)['usdtamount'] ?? 0) : 0);
    }

    private function fail(int $status, string $message): array
    {
        return ['ok' => false, 'status' => $status, 'message' => $message];
    }

    private function respond(array $result)
    {
        if (empty($result['ok'])) {
            return response()->json(['message' => $result['message'] ?? 'Request failed.'], $result['status'] ?? 422);
        }

        return response()->json($result['data'], $result['status'] ?? 200);
    }
}
