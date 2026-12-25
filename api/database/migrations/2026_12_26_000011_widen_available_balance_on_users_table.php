<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * users.available_balance is double(10,8) which can only store values below
     * 100. Mining rewards and token flows need a larger range, so widen it to
     * decimal(30,8) (same scale, larger integer part).
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE `users` MODIFY `available_balance` DECIMAL(30,8) NULL DEFAULT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `users` MODIFY `available_balance` DOUBLE(10,8) NULL DEFAULT NULL');
    }
};
