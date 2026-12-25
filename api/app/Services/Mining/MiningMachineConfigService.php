<?php

namespace App\Services\Mining;

use App\Models\MiningAuditLog;
use App\Models\MiningBoostConfiguration;
use App\Models\MiningBoostLevel;
use App\Models\MiningCategory;
use App\Models\MiningCategoryDuration;
use App\Models\MiningMachine;
use App\Models\MiningRentalPackage;
use App\Models\MiningUpgradeCost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MiningMachineConfigService
{
    private const BOOST_TYPES = ['duration', 'power'];

    /* ---------------------------------------------------------------------
     |  Admin write
     | ------------------------------------------------------------------- */

    public function save(Request $request, ?int $machineId = null): MiningMachine
    {
        $machineId = $machineId ?: ($request->input('id') ? (int) $request->input('id') : null);
        $machine   = $machineId ? MiningMachine::with(['packages', 'boostConfigurations.levels', 'boostConfigurations.upgradeCosts'])->find($machineId) : null;

        $oldValues = $machine ? $this->snapshot($machine) : null;

        $machine = DB::transaction(function () use ($request, $machine) {
            $adminId = auth('api')->id();

            $daily     = (float) $request->input('daily_mining_amount');
            $hours     = (int) $request->input('duration_in_hour');
            $minute    = $hours * 60;
            $seconds   = $minute * 60;
            $perSecond = $seconds > 0 ? $daily / 86400 : 0;
            $cycleVal  = $perSecond * $seconds;

            $data = [
                'name'                         => trim((string) $request->input('name')),
                'slug'                         => Str::slug((string) $request->input('name')),
                'specifications'               => $this->normalizeSpecifications($request->input('specifications', [])),
                'daily_mining_amount'          => MiningCalculationService::formatAmount($daily),
                'duration_in_hour'             => $hours,
                'minute'                       => $minute,
                'second'                       => $seconds,
                'minining_amount_per_secnd'    => MiningCalculationService::formatAmount($perSecond),
                'mining_value_mention_at_hour' => MiningCalculationService::formatAmount($cycleVal),
                'offer_description'            => $request->input('offer_description'),
                'status'                       => (int) $request->input('status', 1),
                'entry_by'                     => $adminId,
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $this->storeImage($request->file('image'));
            }

            if ($machine) {
                $machine->update($data);
            } else {
                $machine = MiningMachine::create($data);
            }

            // Keep the legacy mining_categogy / mining_categogy_duration tables in
            // sync so the existing user-side mining pages keep working.
            $this->syncLegacyMachine($machine);

            $this->syncPackages($machine, $request->input('rental_packages', []), $daily);
            $this->syncBoost($machine, 'duration', $request->input('boost_configs.duration', []), $seconds);
            $this->syncBoost($machine, 'power', $request->input('boost_configs.power', []), MiningCalculationService::formatAmount($perSecond));

            return $machine;
        });

        $machine->load(['packages', 'boostConfigurations.levels', 'boostConfigurations.upgradeCosts']);

        $this->audit(
            $machineId ? 'update_mining_machine' : 'create_mining_machine',
            $machine,
            $oldValues,
            $this->snapshot($machine)
        );

        Cache::put('mining_machines_version', (int) Cache::get('mining_machines_version', 1) + 1);

        return $machine;
    }

    /* ---------------------------------------------------------------------
     |  Admin read
     | ------------------------------------------------------------------- */

    public function listMachines(Request $request): array
    {
        $page     = max(1, (int) $request->input('page', 1));
        $pageSize = max(1, min(100, (int) $request->input('pageSize', 10)));
        $search   = $request->input('searchQuery');
        $status   = $request->input('selectedFilter');

        $version = (int) Cache::get('mining_machines_version', 1);
        $key = 'mining_machines_list:v' . $version . ':p' . $page . ':s' . $pageSize . ':q' . md5((string) $search) . ':st' . (string) $status;

        return Cache::remember($key, 300, function () use ($page, $pageSize, $search, $status) {
            $query = MiningMachine::query()->withCount(['packages', 'rentals'])->orderBy('id');

            if ($search !== null && $search !== '') {
                $query->where('name', 'like', '%' . $search . '%');
            }
            if ($status !== null && $status !== '') {
                $query->where('status', (int) $status);
            }

            $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

            $rows = $paginator->getCollection()->map(function (MiningMachine $m) {
                return [
                    'id'                           => $m->id,
                    'name'                         => $m->name,
                    'image'                        => $m->image,
                    'duration_in_hour'             => $m->duration_in_hour,
                    'minute'                       => $m->minute,
                    'second'                       => $m->second,
                    'minining_amount_per_secnd'    => $m->minining_amount_per_secnd,
                    'daily_mining_amount'          => $m->daily_mining_amount,
                    'packages_count'               => $m->packages_count,
                    'rentals_count'                => $m->rentals_count,
                    'status'                       => $m->status,
                ];
            });

            return [
                'data'          => $rows,
                'current_page'  => $paginator->currentPage(),
                'total_pages'   => $paginator->lastPage(),
                'total_records' => $paginator->total(),
            ];
        });
    }

    public function loadMachine(int $id): ?array
    {
        $machine = MiningMachine::with(['packages', 'boostConfigurations.levels', 'boostConfigurations.upgradeCosts'])->find($id);

        if (!$machine) {
            return null;
        }

        $boost = [];
        foreach (self::BOOST_TYPES as $type) {
            $config = $machine->boostConfigurations->firstWhere('type', $type);
            $levels = $config ? $config->levels->keyBy('level') : collect();
            $costs  = $config ? $config->upgradeCosts->keyBy('level') : collect();
            $max    = $config ? (int) $config->max_level : MiningCalculationService::DEFAULT_MAX_LEVEL;

            $levelRows = [];
            for ($level = 1; $level <= $max; $level++) {
                $levelRow = $levels->get($level);
                $costRow  = $costs->get($level);
                $percentage = $levelRow ? (float) $levelRow->percentage : ($config ? (float) $config->base_percentage : 10);
                $levelRows[] = [
                    'level'        => $level,
                    'percentage'   => $percentage,
                    'token_cost'   => $costRow ? (float) $costRow->token_cost : 0,
                ];
            }

            $boost[$type] = [
                'base_percentage' => $config ? (float) $config->base_percentage : 10,
                'max_level'       => $max,
                'base_value'      => $config ? (float) $config->base_value : ($type === 'duration' ? (float) $machine->second : (float) $machine->minining_amount_per_secnd),
                'status'          => $config ? (int) $config->status : 1,
                'levels'          => $levelRows,
            ];
        }

        return [
            'id'                            => $machine->id,
            'name'                          => $machine->name,
            'slug'                          => $machine->slug,
            'image'                         => $machine->image,
            'specifications'                => $machine->specifications ?: [],
            'duration_in_hour'              => $machine->duration_in_hour,
            'minute'                        => $machine->minute,
            'second'                        => $machine->second,
            'daily_mining_amount'           => $machine->daily_mining_amount,
            'minining_amount_per_secnd'     => $machine->minining_amount_per_secnd,
            'mining_value_mention_at_hour'  => $machine->mining_value_mention_at_hour,
            'offer_description'             => $machine->offer_description,
            'status'                        => $machine->status,
            'rental_packages'               => $machine->packages->map(fn ($p) => [
                'id'            => $p->id,
                'package_name'  => $p->package_name,
                'duration_days' => $p->duration_days,
                'price'         => $p->price,
                'status'        => (int) $p->status,
            ])->values()->all(),
            'boost_configs'                 => $boost,
        ];
    }

    /* ---------------------------------------------------------------------
     |  Sync helpers
     | ------------------------------------------------------------------- */

    private function normalizeSpecifications($rows): array
    {
        if (!is_array($rows)) {
            return [];
        }

        $out = [];
        foreach ($rows as $row) {
            $label = trim((string) ($row['label'] ?? ''));
            $value = trim((string) ($row['value'] ?? ''));
            if ($label !== '' || $value !== '') {
                $out[] = ['label' => $label, 'value' => $value];
            }
        }

        return $out;
    }

    private function storeImage($file): string
    {
        $dir = public_path('backend/files');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $name = Str::random(20) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $name);

        return '/backend/files/' . $name;
    }

    private function syncLegacyMachine(MiningMachine $machine): void
    {
        $legacy = [
            'name'                         => $machine->name,
            'slug'                         => $machine->slug,
            'duration_in_hour'             => $machine->duration_in_hour,
            'minute'                       => $machine->minute,
            'second'                       => $machine->second,
            'minining_amount_per_secnd'    => number_format((float) $machine->minining_amount_per_secnd, 8, '.', ''),
            'daily_mining_amount'          => number_format((float) $machine->daily_mining_amount, 8, '.', ''),
            'mining_value_mention_at_hour' => number_format((float) $machine->mining_value_mention_at_hour, 8, '.', ''),
            'offer_description'            => $machine->offer_description,
            'status'                       => (int) $machine->status,
            'entry_by'                     => auth('api')->id(),
        ];

        $row = $machine->legacy_category_id ? MiningCategory::where('id', $machine->legacy_category_id)->first() : null;

        if ($row) {
            $row->update($legacy);
            return;
        }

        $newId = MiningCategory::insertGetId($legacy);
        $machine->updateQuietly(['legacy_category_id' => $newId]);
    }

    private function syncPackages(MiningMachine $machine, array $packages, float $daily): void
    {
        $existing = $machine->packages()->get()->keyBy('id');
        $incoming = [];

        foreach ($packages as $row) {
            $incoming[] = [
                'id'            => !empty($row['id']) ? (int) $row['id'] : null,
                'package_name'  => !empty($row['package_name']) ? (string) $row['package_name'] : null,
                'duration_days' => (int) $row['duration_days'],
                'price'         => MiningCalculationService::formatAmount($row['price'] ?? 0),
                'status'        => (int) ($row['status'] ?? 1),
            ];
        }

        // Assign incoming rows without an id to an existing package that has the
        // same duration in days, so its legacy mapping is preserved.
        $usedIds = collect($incoming)->pluck('id')->filter()->filter(fn ($id) => $existing->has($id))->all();
        foreach ($incoming as &$row) {
            if ($row['id'] && $existing->has($row['id'])) {
                continue;
            }
            $match = $existing->first(fn ($pkg) => $pkg->duration_days == $row['duration_days'] && !in_array($pkg->id, $usedIds, true));
            if ($match) {
                $row['id'] = $match->id;
                $usedIds[] = $match->id;
            }
        }
        unset($row);

        $keepIds = collect($incoming)->pluck('id')->filter()->all();

        // Remove packages the admin deleted.
        foreach ($existing as $id => $pkg) {
            if (!in_array($id, $keepIds, true)) {
                if ($pkg->legacy_duration_id) {
                    MiningCategoryDuration::where('id', $pkg->legacy_duration_id)->delete();
                }
                $pkg->delete();
            }
        }

        // Free the unique (machine, duration_days) slots before re-assigning them.
        foreach ($keepIds as $id) {
            MiningRentalPackage::where('id', $id)->update(['duration_days' => 100000 + $id]);
        }

        foreach ($incoming as $row) {
            if ($row['id'] && $existing->has($row['id'])) {
                // Query update keeps the temporary duration value from "sticking".
                MiningRentalPackage::where('id', $row['id'])->update([
                    'package_name'  => $row['package_name'],
                    'duration_days' => $row['duration_days'],
                    'price'         => $row['price'],
                    'status'        => $row['status'],
                    'updated_at'    => now(),
                ]);
                $pkg = MiningRentalPackage::find($row['id']);
            } else {
                $pkg = MiningRentalPackage::create([
                    'mining_machine_id' => $machine->id,
                    'package_name'      => $row['package_name'],
                    'duration_days'     => $row['duration_days'],
                    'price'             => $row['price'],
                    'status'            => $row['status'],
                ]);
            }

            if ($pkg) {
                $this->syncLegacyPackage($machine, $pkg);
            }
        }
    }

    private function syncLegacyPackage(MiningMachine $machine, MiningRentalPackage $pkg): void
    {
        $legacyId = $machine->legacy_category_id;
        if (!$legacyId) {
            return;
        }

        $data = [
            'mining_category_id' => $legacyId,
            'packages_name'      => $pkg->package_name ?: $machine->name . ' (' . $pkg->duration_days . ' Days)',
            'duration'           => (string) $pkg->duration_days,
            'prices'             => (int) round((float) $pkg->price),
            'status'             => (int) $pkg->status,
        ];

        $row = $pkg->legacy_duration_id ? MiningCategoryDuration::where('id', $pkg->legacy_duration_id)->first() : null;
        if ($row) {
            $row->update($data);
            return;
        }

        $newId = MiningCategoryDuration::insertGetId($data);
        $pkg->updateQuietly(['legacy_duration_id' => $newId]);
    }

    private function syncBoost(MiningMachine $machine, string $type, array $configInput, float $baseValue): void
    {
        $inputLevels = collect($configInput['levels'] ?? [])->keyBy(fn ($row) => (int) $row['level']);

        $config = MiningBoostConfiguration::firstOrNew([
            'mining_machine_id' => $machine->id,
            'type'              => $type,
        ]);
        $config->base_percentage = MiningCalculationService::formatAmount($configInput['base_percentage'] ?? 10);
        $config->max_level       = (int) ($configInput['max_level'] ?? MiningCalculationService::DEFAULT_MAX_LEVEL);
        $config->base_value      = $baseValue;
        $config->status          = (int) ($configInput['status'] ?? 1);
        $config->save();

        // Remove levels above the new max level.
        MiningBoostLevel::where('mining_boost_configuration_id', $config->id)
            ->where('level', '>', $config->max_level)->delete();
        MiningUpgradeCost::where('mining_boost_configuration_id', $config->id)
            ->where('level', '>', $config->max_level)->delete();

        foreach ($inputLevels as $level => $row) {
            $level = (int) $level;
            if ($level < 1 || $level > $config->max_level) {
                continue;
            }

            MiningBoostLevel::updateOrCreate(
                ['mining_boost_configuration_id' => $config->id, 'level' => $level],
                [
                    'percentage' => MiningCalculationService::formatAmount($row['percentage'] ?? $config->base_percentage),
                    'status'     => 1,
                ]
            );

            MiningUpgradeCost::updateOrCreate(
                ['mining_boost_configuration_id' => $config->id, 'level' => $level],
                ['token_cost' => $level === 1 ? 0 : MiningCalculationService::formatAmount($row['token_cost'] ?? 0)]
            );
        }
    }

    private function snapshot(MiningMachine $machine): array
    {
        return [
            'id'                           => $machine->id,
            'name'                         => $machine->name,
            'daily_mining_amount'          => $machine->daily_mining_amount,
            'duration_in_hour'             => $machine->duration_in_hour,
            'minining_amount_per_secnd'    => $machine->minining_amount_per_secnd,
            'mining_value_mention_at_hour' => $machine->mining_value_mention_at_hour,
            'offer_description'            => $machine->offer_description,
            'status'                       => $machine->status,
            'specifications'               => $machine->specifications,
            'image'                        => $machine->image,
            'rental_packages'              => $machine->packages->map(fn ($p) => [
                'id'            => $p->id,
                'package_name'  => $p->package_name,
                'duration_days' => $p->duration_days,
                'price'         => $p->price,
                'status'        => $p->status,
            ])->values()->all(),
            'boost_configs'                => $machine->boostConfigurations->mapWithKeys(fn ($c) => [
                $c->type => [
                    'base_percentage' => $c->base_percentage,
                    'max_level'       => $c->max_level,
                    'base_value'      => $c->base_value,
                    'levels'          => $c->levels->map(fn ($l) => [
                        'level'      => $l->level,
                        'percentage' => $l->percentage,
                    ])->values()->all(),
                    'token_costs'     => $c->upgradeCosts->map(fn ($c2) => [
                        'level'      => $c2->level,
                        'token_cost' => $c2->token_cost,
                    ])->values()->all(),
                ],
            ])->all(),
        ];
    }

    private function audit(string $action, MiningMachine $machine, ?array $old, array $new): void
    {
        MiningAuditLog::create([
            'admin_id'       => auth('api')->id(),
            'action'         => $action,
            'auditable_type' => MiningMachine::class,
            'auditable_id'   => $machine->id,
            'old_values'     => $old,
            'new_values'     => $new,
            'ip'             => request()->ip(),
        ]);
    }
}
