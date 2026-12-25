<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mining_boost_levels')) {
            return;
        }

        Schema::create('mining_boost_levels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('mining_boost_configuration_id');
            $table->unsignedTinyInteger('level');
            $table->decimal('percentage', 10, 4)->default(10);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('mining_boost_configuration_id', 'mbl_config_fk')
                ->references('id')->on('mining_boost_configurations')
                ->onDelete('cascade');
            $table->unique(['mining_boost_configuration_id', 'level'], 'mbl_config_level_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mining_boost_levels');
    }
};
