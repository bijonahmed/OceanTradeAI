<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mining_cycle_history')) {
            return;
        }

        Schema::create('mining_cycle_history', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_mining_rental_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('mining_machine_id');
            $table->timestamp('started_at');
            $table->timestamp('ends_at');
            $table->timestamp('stopped_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedInteger('planned_duration_seconds')->default(0);
            $table->decimal('power_per_second', 30, 8)->default(0);
            $table->unsignedTinyInteger('duration_boost_level')->default(1);
            $table->unsignedTinyInteger('power_boost_level')->default(1);
            $table->unsignedInteger('mined_seconds')->default(0);
            $table->decimal('reward_amount', 30, 8)->default(0);
            $table->timestamp('reward_claimed_at')->nullable();
            $table->enum('status', ['running', 'stopped', 'completed'])->default('running');
            $table->timestamps();

            $table->foreign('user_mining_rental_id', 'mch_rental_fk')
                ->references('id')->on('user_mining_rentals')
                ->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('mining_machine_id')->references('id')->on('mining_machines')->onDelete('cascade');
            $table->index(['user_id', 'status'], 'mch_user_status_index');
            $table->index(['user_mining_rental_id', 'status'], 'mch_rental_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mining_cycle_history');
    }
};
