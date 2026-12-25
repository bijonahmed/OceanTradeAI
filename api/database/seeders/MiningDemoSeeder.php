<?php

namespace Database\Seeders;

use App\Models\MiningAuditLog;
use App\Models\MiningBoostConfiguration;
use App\Models\MiningBoostLevel;
use App\Models\MiningCategory;
use App\Models\MiningCategoryDuration;
use App\Models\MiningCycleHistory;
use App\Models\MiningMachine;
use App\Models\MiningRentalPackage;
use App\Models\MiningTransaction;
use App\Models\MiningUpgradeCost;
use App\Models\User;
use App\Models\UserMiningBoost;
use App\Models\UserMiningRental;
use App\Services\Mining\MiningCalculationService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Demo data for every dynamic mining table.
 * Safe to run more than once: it skips records that already exist.
 */
class MiningDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::orderBy('id')->first();
        $demoUser = User::where('role_id', 2)->orderBy('id')->first() ?: User::orderBy('id')->skip(1)->first() ?: $admin;

        if (!$admin || !$demoUser) {
            $this->command?->warn('MiningDemoSeeder skipped: no users found.');
            return;
        }

        $now = Carbon::now();

        $definitions = [
            [
                'name' => 'Ocean Miner Pro (Demo)',
                'daily' => 86400,
                'hours' => 4,
                'description' => 'Demo mining machine with dynamic rental packages and boosts.',
                'specs' => [
                    ['label' => 'Hash Power', 'value' => '120 TH/s'],
                    ['label' => 'Power Usage', 'value' => '1800 W'],
                    ['label' => 'Warranty', 'value' => '12 months'],
                ],
                'packages' => [
                    ['package_name' => 'Starter 30 Days', 'days' => 30, 'price' => 10],
                    ['package_name' => 'Standard 60 Days', 'days' => 60, 'price' => 18],
                    ['package_name' => 'Advanced 90 Days', 'days' => 90, 'price' => 25],
                    ['package_name' => 'Pro 120 Days', 'days' => 120, 'price' => 30],
                ],
                'duration_cost' => fn (int $level) => ($level - 1) * 2,
                'power_cost' => fn (int $level) => ($level - 1) * 3,
            ],
            [
                'name' => 'Ocean Miner Elite (Demo)',
                'daily' => 259200,
                'hours' => 8,
                'description' => 'High power demo mining machine.',
                'specs' => [
                    ['label' => 'Hash Power', 'value' => '260 TH/s'],
                    ['label' => 'Power Usage', 'value' => '3200 W'],
                    ['label' => 'Warranty', 'value' => '24 months'],
                ],
                'packages' => [
                    ['package_name' => 'Starter 30 Days', 'days' => 30, 'price' => 20],
                    ['package_name' => 'Standard 60 Days', 'days' => 60, 'price' => 36],
                    ['package_name' => 'Advanced 90 Days', 'days' => 90, 'price' => 50],
                    ['package_name' => 'Pro 120 Days', 'days' => 120, 'price' => 60],
                ],
                'duration_cost' => fn (int $level) => ($level - 1) * 3,
                'power_cost' => fn (int $level) => ($level - 1) * 5,
            ],
        ];

        $machines = [];

        foreach ($definitions as $def) {
            DB::transaction(function () use ($def, $admin, &$machines) {
                $machine = MiningMachine::where('name', $def['name'])->first();
                $daily = (float) $def['daily'];
                $hours = (int) $def['hours'];
                $seconds = $hours * 3600;
                $perSecond = $seconds > 0 ? $daily / 86400 : 0;

                if (!$machine) {
                    $machine = MiningMachine::create([
                        'name' => $def['name'],
                        'slug' => Str::slug($def['name']),
                        'image' => null,
                        'specifications' => $def['specs'],
                        'daily_mining_amount' => $daily,
                        'duration_in_hour' => $hours,
                        'minute' => $hours * 60,
                        'second' => $seconds,
                        'minining_amount_per_secnd' => MiningCalculationService::formatAmount($perSecond),
                        'mining_value_mention_at_hour' => MiningCalculationService::formatAmount($perSecond * $seconds),
                        'offer_description' => $def['description'],
                        'status' => 1,
                        'entry_by' => $admin->id,
                    ]);

                    // Mirror in the legacy table so existing mining pages see it.
                    $legacy = MiningCategory::where('name', $machine->name)->first();
                    if (!$legacy) {
                        $legacyId = MiningCategory::insertGetId([
                            'name' => $machine->name,
                            'slug' => $machine->slug,
                            'duration_in_hour' => $hours,
                            'minute' => $hours * 60,
                            'second' => $seconds,
                            'minining_amount_per_secnd' => number_format($perSecond, 8, '.', ''),
                            'daily_mining_amount' => number_format($daily, 8, '.', ''),
                            'mining_value_mention_at_hour' => number_format($perSecond * $seconds, 8, '.', ''),
                            'offer_description' => $def['description'],
                            'status' => 1,
                            'entry_by' => $admin->id,
                        ]);
                    } else {
                        $legacyId = $legacy->id;
                    }
                    $machine->updateQuietly(['legacy_category_id' => $legacyId]);

                    MiningAuditLog::create([
                        'admin_id' => $admin->id,
                        'action' => 'create_mining_machine',
                        'auditable_type' => MiningMachine::class,
                        'auditable_id' => $machine->id,
                        'old_values' => null,
                        'new_values' => ['name' => $machine->name, 'seed' => true],
                        'ip' => '127.0.0.1',
                    ]);
                }

                // Rental packages + legacy durations
                foreach ($def['packages'] as $p) {
                    $pkg = MiningRentalPackage::where('mining_machine_id', $machine->id)
                        ->where('duration_days', $p['days'])->first();

                    if (!$pkg) {
                        $pkg = MiningRentalPackage::create([
                            'mining_machine_id' => $machine->id,
                            'package_name' => $p['package_name'],
                            'duration_days' => $p['days'],
                            'price' => $p['price'],
                            'status' => 1,
                        ]);
                    }

                    if (!$pkg->legacy_duration_id && $machine->legacy_category_id) {
                        $legacyDur = MiningCategoryDuration::where('mining_category_id', $machine->legacy_category_id)
                            ->where('duration', (string) $p['days'])->first();
                        if (!$legacyDur) {
                            $legacyDurId = MiningCategoryDuration::insertGetId([
                                'mining_category_id' => $machine->legacy_category_id,
                                'packages_name' => $machine->name . ' (' . $p['days'] . ' Days)',
                                'duration' => (string) $p['days'],
                                'prices' => (int) $p['price'],
                                'status' => 1,
                            ]);
                        } else {
                            $legacyDurId = $legacyDur->id;
                        }
                        $pkg->updateQuietly(['legacy_duration_id' => $legacyDurId]);
                    }
                }

                // Boost configurations, levels and upgrade costs
                $boostDefs = [
                    'duration' => ['base' => $seconds, 'cost' => $def['duration_cost']],
                    'power' => ['base' => $perSecond, 'cost' => $def['power_cost']],
                ];

                foreach ($boostDefs as $type => $b) {
                    $config = MiningBoostConfiguration::firstOrCreate(
                        ['mining_machine_id' => $machine->id, 'type' => $type],
                        [
                            'base_percentage' => 10,
                            'max_level' => 10,
                            'base_value' => $b['base'],
                            'status' => 1,
                        ]
                    );

                    for ($level = 1; $level <= 10; $level++) {
                        MiningBoostLevel::updateOrCreate(
                            ['mining_boost_configuration_id' => $config->id, 'level' => $level],
                            ['percentage' => 10, 'status' => 1]
                        );
                        MiningUpgradeCost::updateOrCreate(
                            ['mining_boost_configuration_id' => $config->id, 'level' => $level],
                            ['token_cost' => $level === 1 ? 0 : $b['cost']($level)]
                        );
                    }
                }

                $machine->load('boostConfigurations.levels');
                $machines[$machine->name] = $machine;
            });
        }

        $machinePro = MiningMachine::where('name', 'Ocean Miner Pro (Demo)')->first();
        $machineElite = MiningMachine::where('name', 'Ocean Miner Elite (Demo)')->first();

        if (!$machinePro || !$machineElite) {
            return;
        }

        $this->seedUserActivity($demoUser, $machinePro, $machineElite, $now, $admin);
    }

    private function seedUserActivity(User $user, MiningMachine $pro, MiningMachine $elite, Carbon $now, User $admin): void
    {
        $balance = (float) ($user->available_balance ?? 0);

        $proPackage = $pro->packages()->where('duration_days', 30)->first();
        $elitePackage = $elite->packages()->where('duration_days', 30)->first();

        /* ---------------- Active rental on Pro (boosted levels) ---------------- */
        $activeRental = UserMiningRental::where('user_id', $user->id)
            ->where('mining_machine_id', $pro->id)
            ->where('status', 'active')
            ->first();

        if (!$activeRental && $proPackage) {
            $activeRental = UserMiningRental::create([
                'user_id' => $user->id,
                'mining_machine_id' => $pro->id,
                'mining_rental_package_id' => $proPackage->id,
                'rental_price' => $proPackage->price,
                'duration_days' => 30,
                'started_at' => $now->copy()->subDays(2),
                'expires_at' => $now->copy()->addDays(28),
                'duration_boost_level' => 2,
                'power_boost_level' => 3,
                'status' => 'active',
            ]);

            UserMiningBoost::create([
                'user_mining_rental_id' => $activeRental->id,
                'boost_type' => 'duration',
                'level' => 2,
                'total_spent_tokens' => 2,
            ]);
            UserMiningBoost::create([
                'user_mining_rental_id' => $activeRental->id,
                'boost_type' => 'power',
                'level' => 3,
                'total_spent_tokens' => 9,
            ]);

            MiningTransaction::create([
                'user_id' => $user->id,
                'user_mining_rental_id' => $activeRental->id,
                'type' => 'rental_purchase',
                'amount' => $proPackage->price,
                'balance_before' => $balance,
                'balance_after' => $balance,
                'description' => 'Demo rental purchase: ' . $pro->name . ' (30 days)',
                'reference' => 'demo_rental_' . $activeRental->id,
                'metadata' => ['seed' => true, 'duration_days' => 30],
            ]);
            MiningTransaction::create([
                'user_id' => $user->id,
                'user_mining_rental_id' => $activeRental->id,
                'type' => 'duration_upgrade',
                'amount' => 2,
                'balance_before' => $balance,
                'balance_after' => $balance,
                'description' => 'Demo duration boost upgraded to level 2',
                'reference' => 'demo_duration_upgrade_' . $activeRental->id,
                'metadata' => ['seed' => true, 'to_level' => 2],
            ]);
            MiningTransaction::create([
                'user_id' => $user->id,
                'user_mining_rental_id' => $activeRental->id,
                'type' => 'power_upgrade',
                'amount' => 9,
                'balance_before' => $balance,
                'balance_after' => $balance,
                'description' => 'Demo power boost upgraded to level 3',
                'reference' => 'demo_power_upgrade_' . $activeRental->id,
                'metadata' => ['seed' => true, 'to_level' => 3],
            ]);
        }

        if ($activeRental) {
            $durationConfig = $pro->boostConfigurations()->with('levels')->where('type', 'duration')->first();
            $powerConfig = $pro->boostConfigurations()->with('levels')->where('type', 'power')->first();

            $durationSeconds = $durationConfig
                ? MiningCalculationService::valueForLevel($durationConfig, 2)
                : (float) $pro->second;
            $powerPerSecond = $powerConfig
                ? MiningCalculationService::valueForLevel($powerConfig, 3)
                : (float) $pro->minining_amount_per_secnd;

            // Completed and claimed cycle
            $completed = MiningCycleHistory::where('user_mining_rental_id', $activeRental->id)
                ->where('status', 'completed')->first();
            if (!$completed) {
                $startedAt = $now->copy()->subDay();
                $endsAt = $startedAt->copy()->addSeconds((int) round($durationSeconds));
                $reward = MiningCalculationService::miningReward($powerPerSecond, round($durationSeconds));

                $completed = MiningCycleHistory::create([
                    'user_mining_rental_id' => $activeRental->id,
                    'user_id' => $user->id,
                    'mining_machine_id' => $pro->id,
                    'started_at' => $startedAt,
                    'ends_at' => $endsAt,
                    'stopped_at' => $endsAt,
                    'completed_at' => $endsAt,
                    'planned_duration_seconds' => (int) round($durationSeconds),
                    'power_per_second' => $powerPerSecond,
                    'duration_boost_level' => 2,
                    'power_boost_level' => 3,
                    'mined_seconds' => (int) round($durationSeconds),
                    'reward_amount' => $reward,
                    'reward_claimed_at' => $endsAt,
                    'status' => 'completed',
                ]);

                MiningTransaction::create([
                    'user_id' => $user->id,
                    'user_mining_rental_id' => $activeRental->id,
                    'type' => 'mining_reward',
                    'amount' => $reward,
                    'balance_before' => $balance,
                    'balance_after' => $balance,
                    'description' => 'Demo mining reward for cycle #' . $completed->id,
                    'reference' => 'demo_cycle_reward_' . $completed->id,
                    'metadata' => ['seed' => true, 'cycle_id' => $completed->id],
                ]);
            }

            // Running cycle
            $running = MiningCycleHistory::where('user_mining_rental_id', $activeRental->id)
                ->where('status', 'running')->first();
            if (!$running) {
                $planned = (int) round($durationSeconds);
                MiningCycleHistory::create([
                    'user_mining_rental_id' => $activeRental->id,
                    'user_id' => $user->id,
                    'mining_machine_id' => $pro->id,
                    'started_at' => $now->copy()->subMinutes(10),
                    'ends_at' => $now->copy()->addSeconds($planned - 600),
                    'planned_duration_seconds' => $planned,
                    'power_per_second' => $powerPerSecond,
                    'duration_boost_level' => 2,
                    'power_boost_level' => 3,
                    'mined_seconds' => 0,
                    'reward_amount' => 0,
                    'status' => 'running',
                ]);
            }
        }

        /* ---------------- Expired rental on Elite (boosts reset) ---------------- */
        $expiredRental = UserMiningRental::where('user_id', $user->id)
            ->where('mining_machine_id', $elite->id)
            ->where('status', 'expired')
            ->first();

        if (!$expiredRental && $elitePackage) {
            $expiredRental = UserMiningRental::create([
                'user_id' => $user->id,
                'mining_machine_id' => $elite->id,
                'mining_rental_package_id' => $elitePackage->id,
                'rental_price' => $elitePackage->price,
                'duration_days' => 30,
                'started_at' => $now->copy()->subDays(40),
                'expires_at' => $now->copy()->subDays(10),
                'duration_boost_level' => 1,
                'power_boost_level' => 1,
                'status' => 'expired',
            ]);

            foreach (['duration', 'power'] as $type) {
                UserMiningBoost::create([
                    'user_mining_rental_id' => $expiredRental->id,
                    'boost_type' => $type,
                    'level' => 1,
                    'total_spent_tokens' => 0,
                ]);
            }

            MiningTransaction::create([
                'user_id' => $user->id,
                'user_mining_rental_id' => $expiredRental->id,
                'type' => 'rental_purchase',
                'amount' => $elitePackage->price,
                'balance_before' => $balance,
                'balance_after' => $balance,
                'description' => 'Demo rental purchase: ' . $elite->name . ' (30 days)',
                'reference' => 'demo_rental_' . $expiredRental->id,
                'metadata' => ['seed' => true, 'duration_days' => 30],
            ]);

            $startedAt = $now->copy()->subDays(40);
            $endsAt = $startedAt->copy()->addSeconds((int) $elite->second);
            $reward = MiningCalculationService::miningReward((float) $elite->minining_amount_per_secnd, (int) $elite->second);

            MiningCycleHistory::create([
                'user_mining_rental_id' => $expiredRental->id,
                'user_id' => $user->id,
                'mining_machine_id' => $elite->id,
                'started_at' => $startedAt,
                'ends_at' => $endsAt,
                'stopped_at' => $endsAt,
                'completed_at' => $endsAt,
                'planned_duration_seconds' => (int) $elite->second,
                'power_per_second' => (float) $elite->minining_amount_per_secnd,
                'duration_boost_level' => 1,
                'power_boost_level' => 1,
                'mined_seconds' => (int) $elite->second,
                'reward_amount' => $reward,
                'reward_claimed_at' => $endsAt,
                'status' => 'completed',
            ]);
        }

        // A second audit row so the demo machine history is easy to see.
        if (!MiningAuditLog::where('action', 'update_mining_machine')
            ->where('auditable_id', $pro->id)->exists()) {
            MiningAuditLog::create([
                'admin_id' => $admin->id,
                'action' => 'update_mining_machine',
                'auditable_type' => MiningMachine::class,
                'auditable_id' => $pro->id,
                'old_values' => ['daily_mining_amount' => $pro->daily_mining_amount],
                'new_values' => ['daily_mining_amount' => $pro->daily_mining_amount, 'seed' => true],
                'ip' => '127.0.0.1',
            ]);
        }
    }
}
