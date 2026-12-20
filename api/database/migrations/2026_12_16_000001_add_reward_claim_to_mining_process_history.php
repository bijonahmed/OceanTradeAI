<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mining_process_history', function (Blueprint $table) {
            // Set once, when the user collects the reward of this run.
            $table->timestamp('claimed_at')->nullable()->after('status');
            // Server-side reward for this run, so old runs can still be claimed.
            $table->decimal('reward_amount', 30, 8)->nullable()->after('claimed_at');
            $table->index(['user_id', 'mining_category_id', 'status'], 'mining_history_user_category_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('mining_process_history', function (Blueprint $table) {
            $table->dropIndex('mining_history_user_category_status_index');
            $table->dropColumn(['claimed_at', 'reward_amount']);
        });
    }
};
