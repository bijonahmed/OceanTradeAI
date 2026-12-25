<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Update loan_settings eligibility fields:
 *
 * - Rename `number_of_trades` to `trade_amount` (displayed as "Trades Amount").
 * - Replace the single `minimum_referral_level` with per-level columns
 *   `minimum_referral_level_1` .. `minimum_referral_level_10`.
 *
 * The rename uses ALTER TABLE ... CHANGE because older MariaDB versions
 * (< 10.5.2) do not support the RENAME COLUMN syntax.
 *
 * The legacy `minimum_referral_level` column is left untouched so no existing
 * data or schema is lost; new level columns default to 0 (no requirement).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Rename number_of_trades -> trade_amount (only if not already renamed)
        if (Schema::hasColumn('loan_settings', 'number_of_trades') && !Schema::hasColumn('loan_settings', 'trade_amount')) {
            DB::statement('ALTER TABLE `loan_settings` CHANGE `number_of_trades` `trade_amount` INT UNSIGNED NOT NULL DEFAULT 0');
        }

        Schema::table('loan_settings', function (Blueprint $table) {
            // Per-level minimum referral requirement columns (1..10)
            for ($level = 1; $level <= 10; $level++) {
                $column = 'minimum_referral_level_' . $level;
                if (!Schema::hasColumn('loan_settings', $column)) {
                    $table->unsignedInteger($column)->default(0);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('loan_settings', function (Blueprint $table) {
            // Drop the per-level columns
            for ($level = 1; $level <= 10; $level++) {
                $column = 'minimum_referral_level_' . $level;
                if (Schema::hasColumn('loan_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        // Rename trade_amount back to number_of_trades
        if (Schema::hasColumn('loan_settings', 'trade_amount') && !Schema::hasColumn('loan_settings', 'number_of_trades')) {
            DB::statement('ALTER TABLE `loan_settings` CHANGE `trade_amount` `number_of_trades` INT UNSIGNED NOT NULL DEFAULT 0');
        }
    }
};
