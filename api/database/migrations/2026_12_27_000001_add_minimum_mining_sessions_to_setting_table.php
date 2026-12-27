<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add the "Minimum Number of Mining" withdrawal condition to the setting table.
 *
 * The other three withdrawal eligibility requirements already have trusted
 * configuration columns:
 *
 *   - Loan balance              -> must be 0 (business rule, no config needed)
 *   - Minimum trading amount    -> setting.minimum_trade_amount
 *   - Minimum deposit amount    -> setting.minimum_deposit_amount
 *
 * The minimum number of completed mining sessions did not exist anywhere, so
 * it is added here with a safe default of 0 (requirement disabled) so no
 * existing user is blocked until an administrator configures a value.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('setting', function (Blueprint $table) {
            if (!Schema::hasColumn('setting', 'minimum_mining_sessions')) {
                $table->unsignedInteger('minimum_mining_sessions')->default(0)->after('minimum_deposit_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('setting', function (Blueprint $table) {
            if (Schema::hasColumn('setting', 'minimum_mining_sessions')) {
                $table->dropColumn('minimum_mining_sessions');
            }
        });
    }
};
