<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Indexes on the level inviter columns so the associate-page profit lookups
 * (SUM(lvX_profit_commission) WHERE lvX_inviter_id IN (...)) stay fast.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trade', function (Blueprint $table) {
            for ($level = 1; $level <= 10; $level++) {
                $column = "lv{$level}_inviter_id";
                if (Schema::hasColumn('trade', $column)) {
                    $table->index($column, "trade_{$column}_index");
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('trade', function (Blueprint $table) {
            for ($level = 1; $level <= 10; $level++) {
                $column = "lv{$level}_inviter_id";
                if (Schema::hasColumn('trade', $column)) {
                    $table->dropIndex("trade_{$column}_index");
                }
            }
        });
    }
};
