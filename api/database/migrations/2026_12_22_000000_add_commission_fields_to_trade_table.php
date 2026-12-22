<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 10-Level Inviter ID mapping + Profit Commission snapshot fields on the trade table,
 * plus the trade_commission ledger (audit trail / duplicate-payment protection).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trade', function (Blueprint $table) {
            // --- Level 1..10 inviter IDs (snapshot of the referral chain at trade creation) ---
            for ($level = 1; $level <= 10; $level++) {
                $inviterCol = "lv{$level}_inviter_id";
                if (!Schema::hasColumn('trade', $inviterCol)) {
                    $table->unsignedBigInteger($inviterCol)->nullable()->after($level === 1 ? 'unique_md5' : "lv" . ($level - 1) . "_inviter_id");
                }

                // --- Commission percentage snapshot for this level (from affiliate_setup) ---
                $percentCol = "lv{$level}_commission_percent";
                if (!Schema::hasColumn('trade', $percentCol)) {
                    $table->decimal($percentCol, 8, 2)->default(0)->after($inviterCol);
                }

                // --- Calculated profit commission amount for this level ---
                $amountCol = "lv{$level}_profit_commission";
                if (!Schema::hasColumn('trade', $amountCol)) {
                    $table->decimal($amountCol, 18, 6)->default(0)->after($percentCol);
                }
            }

            // --- Summary fields ---
            if (!Schema::hasColumn('trade', 'total_profit_commission')) {
                $table->decimal('total_profit_commission', 18, 6)->default(0)->after('lv10_profit_commission');
            }
            if (!Schema::hasColumn('trade', 'commission_calculation_status')) {
                $table->string('commission_calculation_status', 20)->default('pending')->after('total_profit_commission');
            }
            if (!Schema::hasColumn('trade', 'commission_distribution_status')) {
                $table->string('commission_distribution_status', 20)->default('pending')->after('commission_calculation_status');
            }
            if (!Schema::hasColumn('trade', 'commission_calculated_at')) {
                $table->timestamp('commission_calculated_at')->nullable()->after('commission_distribution_status');
            }
        });

        // Commission ledger: one row per trade per referral level.
        // Serves as the audit trail and makes distribution idempotent (no duplicate wallet credits).
        if (!Schema::hasTable('trade_commission')) {
            Schema::create('trade_commission', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('trade_id');
                $table->unsignedBigInteger('user_id')->comment('trader who created the trade');
                $table->unsignedBigInteger('inviter_id')->nullable()->comment('level inviter, null when chain ends');
                $table->unsignedTinyInteger('level')->comment('1..10');
                $table->decimal('commission_percent', 8, 2)->default(0)->comment('snapshot of affiliate_setup rate');
                $table->decimal('profit_amount', 18, 6)->default(0)->comment('trade profit amount used as base');
                $table->decimal('profit_commission', 18, 6)->default(0)->comment('calculated commission amount');
                $table->tinyInteger('status')->default(0)->comment('0 = pending, 1 = distributed');
                $table->timestamp('calculated_at')->nullable();
                $table->timestamp('distributed_at')->nullable();
                $table->timestamps();

                $table->unique(['trade_id', 'level'], 'trade_commission_trade_level_unique');
                $table->index('inviter_id', 'trade_commission_inviter_id_index');
                $table->index('status', 'trade_commission_status_index');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('trade_commission');

        Schema::table('trade', function (Blueprint $table) {
            for ($level = 1; $level <= 10; $level++) {
                foreach (["lv{$level}_inviter_id", "lv{$level}_commission_percent", "lv{$level}_profit_commission"] as $column) {
                    if (Schema::hasColumn('trade', $column)) {
                        $table->dropColumn($column);
                    }
                }
            }

            foreach (['total_profit_commission', 'commission_calculation_status', 'commission_distribution_status', 'commission_calculated_at'] as $column) {
                if (Schema::hasColumn('trade', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
