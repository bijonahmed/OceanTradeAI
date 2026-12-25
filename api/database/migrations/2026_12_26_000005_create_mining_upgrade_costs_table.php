<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mining_upgrade_costs')) {
            return;
        }

        Schema::create('mining_upgrade_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('mining_boost_configuration_id');
            $table->unsignedTinyInteger('level');
            $table->decimal('token_cost', 30, 8)->default(0);
            $table->timestamps();

            $table->foreign('mining_boost_configuration_id', 'muc_config_fk')
                ->references('id')->on('mining_boost_configurations')
                ->onDelete('cascade');
            $table->unique(['mining_boost_configuration_id', 'level'], 'muc_config_level_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mining_upgrade_costs');
    }
};
