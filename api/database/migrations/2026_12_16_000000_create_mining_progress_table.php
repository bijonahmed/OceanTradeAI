<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mining_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('mining_history_id');
            $table->unsignedBigInteger('mining_category_id');
            $table->decimal('progress_percent', 5, 2)->default(0);
            $table->timestamps();

            // One record per user and per mining run: no duplicates.
            $table->unique(['user_id', 'mining_history_id'], 'mining_progress_user_run_unique');
            $table->index(['user_id', 'mining_category_id'], 'mining_progress_user_category_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mining_progress');
    }
};
