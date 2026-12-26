<?php

namespace Tests\Feature;

use App\Models\Deposit;
use App\Models\MiningAuditLog;
use App\Models\MiningBoostConfiguration;
use App\Models\MiningCategory;
use App\Models\MiningCategoryDuration;
use App\Models\MiningCycleHistory;
use App\Models\MiningMachine;
use App\Models\MiningRentalPackage;
use App\Models\MiningTransaction;
use App\Models\User;
use App\Models\UserMiningBoost;
use App\Models\UserMiningRental;
use App\Services\Mining\MiningCalculationService;
use Carbon\Carbon;
use Tests\TestCase;

class MiningSystemVerificationTest extends TestCase
{
    private User $user;
    private User $admin;
    private array $createdMachineIds = [];
    private array $createdUserIds = [];
    private array $createdLegacyCategoryIds = [];
    private array $createdLegacyDurationIds = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::orderBy('id')->first();
        $this->user = User::create([
            'name' => 'Mining Test User',
            'email' => 'mining_test_' . uniqid() . '@example.com',
            'password' => bcrypt('secret'),
            'available_balance' => 100,
            'status' => 1,
            'role_id' => 2,
        ]);
        $this->createdUserIds[] = $this->user->id;

        Deposit::create([
            'user_id' => $this->user->id,
            'deposit_amount' => 100,
            'status' => 1,
        ]);
    }

    protected function tearDown(): void
    {
        foreach ($this->createdMachineIds as $id) {
            $machine = MiningMachine::find($id);
            if ($machine) {
                if ($machine->legacy_category_id) {
                    $this->createdLegacyCategoryIds[] = $machine->legacy_category_id;
                }
                foreach ($machine->packages as $pkg) {
                    if ($pkg->legacy_duration_id) {
                        $this->createdLegacyDurationIds[] = $pkg->legacy_duration_id;
                    }
                }
            }
        }

        MiningAuditLog::whereIn('auditable_id', $this->createdMachineIds)
            ->where('auditable_type', MiningMachine::class)->delete();
        MiningMachine::whereIn('id', $this->createdMachineIds)->delete();
        MiningCategory::whereIn('id', $this->createdLegacyCategoryIds)->delete();
        MiningCategoryDuration::whereIn('id', $this->createdLegacyDurationIds)->delete();
        User::whereIn('id', $this->createdUserIds)->delete();

        parent::tearDown();
    }

    private function payload(string $name, float $daily = 86400, int $hours = 4, float $price = 10): array
    {
        $levels = [];
        for ($i = 1; $i <= 10; $i++) {
            $levels[] = ['level' => $i, 'percentage' => 10, 'token_cost' => $i === 1 ? 0 : $i * 2];
        }

        return [
            'name' => $name,
            'offer_description' => 'Test machine',
            'daily_mining_amount' => $daily,
            'duration_in_hour' => $hours,
            'status' => 1,
            'specifications' => [
                ['label' => 'Hash Power', 'value' => '100 TH/s'],
            ],
            'rental_packages' => [
                ['package_name' => '30 Days', 'duration_days' => 30, 'price' => $price, 'status' => 1],
                ['package_name' => '60 Days', 'duration_days' => 60, 'price' => $price * 2, 'status' => 1],
                ['package_name' => '90 Days', 'duration_days' => 90, 'price' => $price * 3, 'status' => 1],
                ['package_name' => '120 Days', 'duration_days' => 120, 'price' => $price * 4, 'status' => 1],
            ],
            'boost_configs' => [
                'duration' => ['base_percentage' => 10, 'max_level' => 10, 'levels' => $levels],
                'power' => ['base_percentage' => 10, 'max_level' => 10, 'levels' => $levels],
            ],
        ];
    }

    /**
     * End-to-end contract of components/CountdownTimerCat.vue:
     * BUY -> rent -> Start Mining (bar length from DB) -> cycle end ->
     * auto-claim -> Start Mining again -> boost changes the next bar length ->
     * rental expiry brings BUY back.
     */
    public function test_countdown_timer_component_flow(): void
    {
        $name = 'Timer Miner ' . uniqid();
        $res = $this->actingAs($this->admin, 'api')->postJson('/api/category/inserMiningCategory', [
            'payload' => json_encode($this->payload($name)),
        ]);
        $res->assertStatus(200);
        $machineId = (int) $res->json('id');
        $this->createdMachineIds[] = $machineId;

        $machine = MiningMachine::findOrFail($machineId);
        $pkg = $machine->packages()->where('duration_days', 30)->first();

        $activeRentalFor = function () use ($machineId) {
            $res = $this->actingAs($this->user, 'api')->getJson('/api/mining/rentals');
            $res->assertStatus(200);

            return collect($res->json('data'))
                ->first(fn ($r) => (int) ($r['machine']['id'] ?? 0) === $machineId && ($r['status'] ?? '') === 'active');
        };

        /* 1. No rental for this machine -> the component renders BUY */
        $this->assertNull($activeRentalFor());

        /* 2. Purchase the package -> active rental -> Start Mining */
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/rent', [
            'mining_rental_package_id' => $pkg->id,
            'request_id' => 'timer_rent_' . uniqid(),
        ]);
        $res->assertStatus(200);
        $rentalId = (int) $res->json('rental_id');

        $rental = $activeRentalFor();
        $this->assertNotNull($rental, 'active rental must exist after purchase');
        $this->assertEquals($rentalId, (int) $rental['id']);

        /* 3. Start Mining -> running cycle, bar length = DB duration at level 1 */
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/cycle/start', ['rental_id' => $rentalId]);
        $res->assertStatus(200);
        $this->assertEquals('running', $res->json('status'));
        $this->assertEquals(14400, (int) $res->json('planned_duration_seconds'));
        $cycleId = (int) $res->json('id');

        /* 4. Cycle reaches its end -> server finalizes it -> component auto-claims */
        MiningCycleHistory::where('id', $cycleId)->update([
            'started_at' => Carbon::now()->subSeconds(15000),
            'ends_at' => Carbon::now()->subSeconds(100),
        ]);

        $res = $this->actingAs($this->user, 'api')->getJson('/api/mining/cycles?rental_id=' . $rentalId);
        $res->assertStatus(200);
        $this->assertEquals('completed', MiningCycleHistory::find($cycleId)->status);

        $before = (float) $this->user->fresh()->available_balance;
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/cycle/complete', ['cycle_id' => $cycleId]);
        $res->assertStatus(200);
        $this->assertGreaterThan($before, (float) $this->user->fresh()->available_balance);

        /* 5. Reward collected, rental still active -> back to Start Mining */
        $this->assertTrue((bool) MiningCycleHistory::find($cycleId)->reward_claimed_at);
        $this->assertNotNull($activeRentalFor());

        /* 6. Boost raises the duration level for 1000 tokens */
        $this->user->available_balance = 5000;
        $this->user->save();
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/upgrade', [
            'rental_id' => $rentalId,
            'boost_type' => 'duration',
            'request_id' => 'timer_upg_' . uniqid(),
        ]);
        $res->assertStatus(200);
        $res->assertJsonPath('previous_level', 1);
        $res->assertJsonPath('level', 2);
        $this->assertEqualsWithDelta(1000.0, (float) $res->json('token_cost'), 0.0001);

        /* 7. The next cycle's bar is longer because of the boost (14400 * 1.1) */
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/cycle/start', ['rental_id' => $rentalId]);
        $res->assertStatus(200);
        $this->assertEquals(15840, (int) $res->json('planned_duration_seconds'));
        $this->actingAs($this->user, 'api')->postJson('/api/mining/cycle/stop', [
            'cycle_id' => (int) $res->json('id'),
        ])->assertStatus(200);

        /* 8. Package expires -> no active rental -> BUY comes back */
        UserMiningRental::where('id', $rentalId)->update(['expires_at' => Carbon::now()->subMinute()]);
        $this->assertNull($activeRentalFor());
    }

    public function test_full_mining_flow(): void
    {
        $name = 'Test Miner ' . uniqid();

        /* ---------- 1. Validation: missing levels must fail ---------- */
        $bad = $this->payload($name);
        $bad['boost_configs']['power']['levels'] = array_slice($bad['boost_configs']['power']['levels'], 0, 3);
        $res = $this->actingAs($this->admin, 'api')->postJson('/api/category/inserMiningCategory', ['payload' => json_encode($bad)]);
        $res->assertStatus(422);

        /* ---------- 2. Create machine with all configs ---------- */
        $res = $this->actingAs($this->admin, 'api')->postJson('/api/category/inserMiningCategory', ['payload' => json_encode($this->payload($name))]);
        $res->assertStatus(200);
        $machineId = $res->json('id');
        $this->createdMachineIds[] = $machineId;

        $machine = MiningMachine::findOrFail($machineId);
        $this->assertEquals(86400, (int) $machine->daily_mining_amount);
        $this->assertEquals(240, $machine->minute);
        $this->assertEquals(14400, $machine->second);
        $this->assertEqualsWithDelta(1.0, $machine->minining_amount_per_secnd, 0.000001);
        $this->assertEqualsWithDelta(14400.0, $machine->mining_value_mention_at_hour, 0.000001);
        $this->assertNotNull($machine->legacy_category_id, 'legacy mining_categogy row must exist');
        $this->assertCount(4, $machine->packages);
        $this->assertCount(2, $machine->boostConfigurations);
        $this->assertEquals(10, $machine->durationBoost->levels()->count());
        $this->assertEquals(10, $machine->powerBoost->upgradeCosts()->count());
        $this->assertGreaterThan(0, MiningAuditLog::where('auditable_id', $machineId)->count());

        // The My Mining page reads boost levels/max from this endpoint (route casing is case-sensitive)
        $res = $this->getJson('/api/category/minningCategoryrow/' . $machineId);
        $res->assertStatus(200);
        $this->assertEquals(10, (int) $res->json('data.boost_configs.duration.max_level'));
        $this->assertCount(10, $res->json('data.boost_configs.duration.levels'));
        $this->assertGreaterThan(0, (float) $res->json('data.boost_configs.duration.base_value'));
        $this->assertEquals(10, (int) $res->json('data.boost_configs.power.max_level'));

        /* ---------- 3. Edit machine: values preserved + update ---------- */
        $edit = $this->payload($name, 172800, 4, 12);
        $edit['id'] = $machineId;
        $edit['rental_packages'][0]['id'] = $machine->packages()->where('duration_days', 30)->value('id');
        $edit['offer_description'] = 'Updated description';
        $res = $this->actingAs($this->admin, 'api')->postJson('/api/category/editMiningCategory', ['payload' => json_encode($edit)]);
        $res->assertStatus(200);

        $machine = MiningMachine::with(['packages', 'boostConfigurations.levels', 'boostConfigurations.upgradeCosts'])->findOrFail($machineId);
        $this->assertEquals('Updated description', $machine->offer_description);
        $this->assertEqualsWithDelta(2.0, $machine->minining_amount_per_secnd, 0.000001); // 172800 / 86400
        $this->assertCount(4, $machine->packages);
        $this->assertEquals(12, (float) $machine->packages()->where('duration_days', 30)->value('price'));
        $this->assertEquals(10, $machine->powerBoost->levels()->count());

        /* ---------- 4. Calculation formulas ---------- */
        $config = MiningBoostConfiguration::with('levels')->where('mining_machine_id', $machineId)->where('type', 'duration')->first();
        // base duration 14400 sec, 10% per level -> level 2 = 15840, level 10 = 14400*(1+9*0.1)=27360
        $this->assertEqualsWithDelta(15840.0, MiningCalculationService::valueForLevel($config, 2), 0.001);
        $this->assertEqualsWithDelta(27360.0, MiningCalculationService::valueForLevel($config, 10), 0.001);
        $this->assertEqualsWithDelta(14400.0, MiningCalculationService::valueForLevel($config, 1), 0.001);
        // reward = power * seconds
        $this->assertEqualsWithDelta(31680.0, MiningCalculationService::miningReward(2.0, 15840), 0.001);

        /* ---------- 5. Rent package ---------- */
        $pkg = $machine->packages()->where('duration_days', 30)->first();
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/rent', [
            'mining_rental_package_id' => $pkg->id,
            'request_id' => 'rent_' . uniqid(),
        ]);
        $res->assertStatus(200);
        $rentalId = $res->json('rental_id');
        $this->assertEqualsWithDelta(100.0, (float) $this->user->fresh()->available_balance, 0.0001); // token balance unchanged

        $rental = UserMiningRental::findOrFail($rentalId);
        $this->assertEquals('active', $rental->status);
        $this->assertEquals(1, (int) $rental->duration_boost_level);
        $this->assertEquals(1, (int) $rental->power_boost_level);
        $this->assertEquals(2, $rental->boosts()->count());
        $this->assertEquals(1, MiningTransaction::where('user_mining_rental_id', $rentalId)->where('type', 'rental_purchase')->count());

        // Duplicate rental for same machine blocked
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/rent', [
            'mining_rental_package_id' => $pkg->id,
        ]);
        $res->assertStatus(422);

        // Rentals payload exposes the wallet upgrades debit + the flat level-up cost
        $res = $this->actingAs($this->user, 'api')->getJson('/api/mining/rentals');
        $res->assertStatus(200);
        $this->assertEqualsWithDelta(100.0, (float) $res->json('available_balance'), 0.0001);
        $this->assertEqualsWithDelta(1000.0, (float) $res->json('boost_upgrade_cost'), 0.0001);
        $this->assertNotNull($res->json('balance')); // USDT balance still returned

        /* ---------- 6. Upgrade boosts + flat 1000 token level-up cost ---------- */
        $this->user->available_balance = 5000;
        $this->user->save();

        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/upgrade', [
            'rental_id' => $rentalId,
            'boost_type' => 'duration',
            'request_id' => 'upg_' . uniqid(),
        ]);
        $res->assertStatus(200);
        $res->assertJsonPath('level', 2);
        $this->assertEqualsWithDelta(1000.0, (float) $res->json('token_cost'), 0.0001); // flat level-up charge
        $this->assertEqualsWithDelta(4000.0, (float) $this->user->fresh()->available_balance, 0.0001);

        // Each click moves exactly one level (1 -> 2 -> 3) for the same flat 1000 tokens
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/upgrade', [
            'rental_id' => $rentalId,
            'boost_type' => 'duration',
            'request_id' => 'upg_' . uniqid(),
        ]);
        $res->assertStatus(200);
        $res->assertJsonPath('previous_level', 2);
        $res->assertJsonPath('level', 3);
        $this->assertEqualsWithDelta(1000.0, (float) $res->json('token_cost'), 0.0001);
        $this->assertEqualsWithDelta(3000.0, (float) $this->user->fresh()->available_balance, 0.0001);

        // Same request_id duplicate must be rejected
        $dupRef = 'dup_' . uniqid();
        $this->actingAs($this->user, 'api')->postJson('/api/mining/upgrade', [
            'rental_id' => $rentalId, 'boost_type' => 'power', 'request_id' => $dupRef,
        ])->assertStatus(200);
        $this->actingAs($this->user, 'api')->postJson('/api/mining/upgrade', [
            'rental_id' => $rentalId, 'boost_type' => 'power', 'request_id' => $dupRef,
        ])->assertStatus(409);

        $powerBoost = UserMiningBoost::where('user_mining_rental_id', $rentalId)->where('boost_type', 'power')->first();
        $this->assertEquals(2, (int) $powerBoost->level);

        // Insufficient balance
        $this->user->available_balance = 0;
        $this->user->save();
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/upgrade', [
            'rental_id' => $rentalId, 'boost_type' => 'duration',
        ]);
        $res->assertStatus(422);
        $this->assertEquals(3, (int) UserMiningBoost::where('user_mining_rental_id', $rentalId)->where('boost_type', 'duration')->value('level'));

        // Max level limit
        $this->user->available_balance = 1000;
        $this->user->save();
        UserMiningBoost::where('user_mining_rental_id', $rentalId)->where('boost_type', 'duration')->update(['level' => 10]);
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/upgrade', [
            'rental_id' => $rentalId, 'boost_type' => 'duration',
        ]);
        $res->assertStatus(422);
        // back to level 2 for cycle tests
        UserMiningBoost::where('user_mining_rental_id', $rentalId)->where('boost_type', 'duration')->update(['level' => 2]);
        $this->user->available_balance = 1000;
        $this->user->save();

        /* ---------- 7. Mining cycle: start / stop / restart / complete ---------- */
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/cycle/start', ['rental_id' => $rentalId]);
        $res->assertStatus(200);
        $cycleId = $res->json('id');
        // base duration 14400, duration boost lv2 (10%) => 15840 sec; power base 2, power boost lv2 => 2.2
        $this->assertEquals(15840, $res->json('planned_duration_seconds'));
        $this->assertEqualsWithDelta(2.2, (float) $res->json('power_per_second'), 0.0001);

        // Stop early
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/cycle/stop', ['cycle_id' => $cycleId]);
        $res->assertStatus(200);
        $res->assertJsonPath('status', 'stopped');
        $stoppedReward = (float) $res->json('reward_amount');
        $this->assertGreaterThanOrEqual(0, $stoppedReward);

        // Restart (manual)
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/cycle/restart', ['rental_id' => $rentalId]);
        $res->assertStatus(200);
        $cycle2 = $res->json('id');
        $this->assertNotEquals($cycleId, $cycle2);

        // Simulate finished cycle (auto-stop on read)
        $cycle2Model = MiningCycleHistory::findOrFail($cycle2);
        $cycle2Model->started_at = Carbon::now()->subSeconds(20000);
        $cycle2Model->ends_at = Carbon::now()->subSeconds(100);
        $cycle2Model->save();

        $res = $this->actingAs($this->user, 'api')->getJson('/api/mining/cycles?rental_id=' . $rentalId);
        $res->assertStatus(200);
        $cycle2Model->refresh();
        $this->assertEquals('completed', $cycle2Model->status);
        $this->assertEquals(15840, (int) $cycle2Model->mined_seconds);
        $expectedReward = MiningCalculationService::miningReward(2.2, 15840);
        $this->assertEqualsWithDelta($expectedReward, (float) $cycle2Model->reward_amount, 0.0001);

        // Complete (claim reward) once
        $before = (float) $this->user->fresh()->available_balance;
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/cycle/complete', ['cycle_id' => $cycle2]);
        $res->assertStatus(200);
        $this->assertEqualsWithDelta($before + $expectedReward, (float) $this->user->fresh()->available_balance, 0.0001);

        // Duplicate claim rejected
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/cycle/complete', ['cycle_id' => $cycle2]);
        $res->assertStatus(409);

        /* ---------- 8. Ownership + rental expiry resets boosts ---------- */
        $other = User::create([
            'name' => 'Other User',
            'email' => 'mining_other_' . uniqid() . '@example.com',
            'password' => bcrypt('secret'),
            'available_balance' => 50,
            'status' => 1,
            'role_id' => 2,
        ]);
        $this->createdUserIds[] = $other->id;
        $this->actingAs($other, 'api')->postJson('/api/mining/cycle/start', ['rental_id' => $rentalId])->assertStatus(404);
        $this->actingAs($other, 'api')->postJson('/api/mining/upgrade', ['rental_id' => $rentalId, 'boost_type' => 'power'])->assertStatus(404);
        $this->actingAs($other, 'api')->postJson('/api/mining/cycle/complete', ['cycle_id' => $cycle2])->assertStatus(404);

        // Expire rental
        $rental->expires_at = Carbon::now()->subMinute();
        $rental->save();

        $res = $this->actingAs($this->user, 'api')->getJson('/api/mining/rentals');
        $res->assertStatus(200);
        $rental->refresh();
        $this->assertEquals('expired', $rental->status);
        $this->assertEquals(1, (int) $rental->duration_boost_level);
        $this->assertEquals(1, (int) $rental->power_boost_level);
        $this->assertEquals(1, (int) UserMiningBoost::where('user_mining_rental_id', $rentalId)->where('boost_type', 'duration')->value('level'));

        // New rental starts at level 1 even after previous rental was upgraded
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/rent', [
            'mining_rental_package_id' => $pkg->id,
            'request_id' => 'rent2_' . uniqid(),
        ]);
        $res->assertStatus(200);
        $newRentalId = $res->json('rental_id');
        $this->assertEquals(1, (int) UserMiningBoost::where('user_mining_rental_id', $newRentalId)->where('boost_type', 'power')->value('level'));

        /* ---------- 9. Admin list APIs ---------- */
        $this->actingAs($this->admin, 'api')->getJson('/api/category/allMiningCategoryes?page=1&pageSize=10')
            ->assertStatus(200)->assertJsonStructure(['data', 'current_page', 'total_pages', 'total_records']);
        $this->actingAs($this->admin, 'api')->getJson('/api/mining/admin/rentals?page=1&pageSize=10')
            ->assertStatus(200)->assertJsonStructure(['data', 'current_page', 'total_pages', 'total_records']);
        $this->actingAs($this->admin, 'api')->getJson('/api/mining/admin/cycles?page=1&pageSize=10')
            ->assertStatus(200)->assertJsonStructure(['data', 'current_page', 'total_pages', 'total_records']);

        // Insufficient balance blocks rental too
        $this->user->available_balance = 0;
        $this->user->save();
        $pkg60 = $machine->packages()->where('duration_days', 60)->first();
        $res = $this->actingAs($this->user, 'api')->postJson('/api/mining/rent', [
            'mining_rental_package_id' => $pkg60->id,
        ]);
        $res->assertStatus(422);
    }
}
