<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mining_rental_packages')) {
            return;
        }

        Schema::create('mining_rental_packages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('mining_machine_id');
            $table->unsignedInteger('legacy_duration_id')->nullable()->index();
            $table->string('package_name')->nullable();
            $table->unsignedInteger('duration_days');
            $table->decimal('price', 30, 8)->default(0);
            $table->tinyInteger('status')->default(1)->index();
            $table->timestamps();

            $table->foreign('mining_machine_id')
                ->references('id')->on('mining_machines')
                ->onDelete('cascade');
            $table->unique(['mining_machine_id', 'duration_days'], 'mrp_machine_days_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mining_rental_packages');
    }
};
