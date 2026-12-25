<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user_mining_rentals')) {
            return;
        }

        Schema::create('user_mining_rentals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('mining_machine_id');
            $table->unsignedBigInteger('mining_rental_package_id')->nullable();
            $table->unsignedInteger('legacy_purchase_id')->nullable()->index();
            $table->decimal('rental_price', 30, 8)->default(0);
            $table->unsignedInteger('duration_days');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->unsignedTinyInteger('duration_boost_level')->default(1);
            $table->unsignedTinyInteger('power_boost_level')->default(1);
            $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('mining_machine_id')->references('id')->on('mining_machines')->onDelete('cascade');
            $table->foreign('mining_rental_package_id')->references('id')->on('mining_rental_packages')->nullOnDelete();
            $table->index(['user_id', 'status'], 'umr_user_status_index');
            $table->index(['user_id', 'mining_machine_id', 'status'], 'umr_user_machine_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_mining_rentals');
    }
};
