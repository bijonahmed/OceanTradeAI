<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add loan eligibility configuration fields to the loan_settings table.
 *
 * - deposit_amount:          minimum deposit amount required
 * - number_of_trades:        minimum number of trades required
 * - minimum_referral_level:  minimum referral level required (1-10)
 * - minimum_number_of_mining: minimum mining count required
 *
 * All columns are added with safe default values so existing records keep working.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loan_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('loan_settings', 'deposit_amount')) {
                $table->decimal('deposit_amount', 18, 2)->default(0)->after('value');
            }

            if (!Schema::hasColumn('loan_settings', 'number_of_trades')) {
                $table->unsignedInteger('number_of_trades')->default(0)->after('deposit_amount');
            }

            if (!Schema::hasColumn('loan_settings', 'minimum_referral_level')) {
                $table->unsignedTinyInteger('minimum_referral_level')->default(1)->after('number_of_trades');
            }

            if (!Schema::hasColumn('loan_settings', 'minimum_number_of_mining')) {
                $table->unsignedInteger('minimum_number_of_mining')->default(0)->after('minimum_referral_level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('loan_settings', function (Blueprint $table) {
            foreach (['deposit_amount', 'number_of_trades', 'minimum_referral_level', 'minimum_number_of_mining'] as $column) {
                if (Schema::hasColumn('loan_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
