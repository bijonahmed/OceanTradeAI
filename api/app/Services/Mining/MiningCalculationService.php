<?php

namespace App\Services\Mining;

use App\Models\MiningBoostConfiguration;
use App\Models\MiningMachine;

class MiningCalculationService
{
    public const DEFAULT_MAX_LEVEL = 10;

    /**
     * Round every token / reward amount to 8 decimal places.
     */
    public static function formatAmount($value): float
    {
        return round((float) $value, 8);
    }

    /**
     * Formula: Base Value x (1 + ((Level - 1) x Percentage / 100))
     */
    public static function boostedValue(float $baseValue, float $percentage, int $level): float
    {
        $level = max(1, $level);
        $multiplier = 1 + (($level - 1) * ($percentage / 100));

        return self::formatAmount($baseValue * $multiplier);
    }

    /**
     * Percentage configured for a single boost level. Falls back to the
     * configuration percentage when the level row has no value.
     */
    public static function levelPercentage(MiningBoostConfiguration $config, int $level): float
    {
        $row = $config->relationLoaded('levels')
            ? $config->levels->firstWhere('level', $level)
            : $config->levels()->where('level', $level)->first();

        if ($row && $row->percentage !== null) {
            return (float) $row->percentage;
        }

        return (float) $config->base_percentage;
    }

    /**
     * Boosted duration (seconds) or boosted power (per second) for a level.
     */
    public static function valueForLevel(MiningBoostConfiguration $config, int $level): float
    {
        return self::boostedValue(
            (float) $config->base_value,
            self::levelPercentage($config, $level),
            $level
        );
    }

    /**
     * Formula: Mining Power x Mining Duration in Seconds
     */
    public static function miningReward(float $powerPerSecond, float $durationSeconds): float
    {
        return self::formatAmount($powerPerSecond * $durationSeconds);
    }

    /**
     * Base duration (seconds) used for one mining cycle of a machine.
     */
    public static function machineBaseDurationSeconds(MiningMachine $machine): int
    {
        if ((int) $machine->second > 0) {
            return (int) $machine->second;
        }

        if ((int) $machine->duration_in_hour > 0) {
            return (int) $machine->duration_in_hour * 3600;
        }

        return 3600;
    }
}
