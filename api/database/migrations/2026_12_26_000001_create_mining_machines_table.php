<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mining_machines')) {
            return;
        }

        Schema::create('mining_machines', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('legacy_category_id')->nullable()->index();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->string('image')->nullable();
            $table->json('specifications')->nullable();
            $table->decimal('daily_mining_amount', 30, 8)->default(0);
            $table->unsignedInteger('duration_in_hour')->default(0);
            $table->unsignedInteger('minute')->default(0);
            $table->unsignedInteger('second')->default(0);
            $table->decimal('minining_amount_per_secnd', 30, 8)->default(0);
            $table->decimal('mining_value_mention_at_hour', 30, 8)->default(0);
            $table->text('offer_description')->nullable();
            $table->tinyInteger('status')->default(1)->index();
            $table->unsignedBigInteger('entry_by')->nullable();
            $table->timestamps();

            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mining_machines');
    }
};
