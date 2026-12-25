<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mining_transactions')) {
            return;
        }

        Schema::create('mining_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('user_mining_rental_id')->nullable();
            $table->enum('type', ['rental_purchase', 'duration_upgrade', 'power_upgrade', 'mining_reward']);
            $table->decimal('amount', 30, 8)->default(0);
            $table->decimal('balance_before', 30, 8)->nullable();
            $table->decimal('balance_after', 30, 8)->nullable();
            $table->string('description')->nullable();
            $table->string('reference', 100)->nullable()->unique();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('user_mining_rental_id', 'mt_rental_fk')
                ->references('id')->on('user_mining_rentals')
                ->nullOnDelete();
            $table->index(['user_id', 'type'], 'mt_user_type_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mining_transactions');
    }
};
