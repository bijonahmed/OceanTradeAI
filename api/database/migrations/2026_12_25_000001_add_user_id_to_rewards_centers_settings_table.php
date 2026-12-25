<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('rewards_centers_settings')) {
            return;
        }

        if (!Schema::hasColumn('rewards_centers_settings', 'user_id')) {
            Schema::table('rewards_centers_settings', function (Blueprint $table) {
                $table->integer('user_id')->nullable()->after('id');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('rewards_centers_settings')) {
            return;
        }

        if (Schema::hasColumn('rewards_centers_settings', 'user_id')) {
            Schema::table('rewards_centers_settings', function (Blueprint $table) {
                $table->dropColumn('user_id');
            });
        }
    }
};
