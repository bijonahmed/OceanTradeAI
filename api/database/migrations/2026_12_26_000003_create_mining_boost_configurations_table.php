<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mining_boost_configurations')) {
            return;
        }

        Schema::create('mining_boost_configurations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('mining_machine_id');
            $table->enum('type', ['duration', 'power']);
            $table->decimal('base_percentage', 10, 4)->default(10);
            $table->unsignedTinyInteger('max_level')->default(10);
            $table->decimal('base_value', 30, 8)->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('mining_machine_id')
                ->references('id')->on('mining_machines')
                ->onDelete('cascade');
            $table->unique(['mining_machine_id', 'type'], 'mbc_machine_type_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mining_boost_configurations');
    }
};
