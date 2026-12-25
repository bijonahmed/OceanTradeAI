<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user_mining_boosts')) {
            return;
        }

        Schema::create('user_mining_boosts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_mining_rental_id');
            $table->enum('boost_type', ['duration', 'power']);
            $table->unsignedTinyInteger('level')->default(1);
            $table->decimal('total_spent_tokens', 30, 8)->default(0);
            $table->timestamps();

            $table->foreign('user_mining_rental_id', 'umb_rental_fk')
                ->references('id')->on('user_mining_rentals')
                ->onDelete('cascade');
            $table->unique(['user_mining_rental_id', 'boost_type'], 'umb_rental_type_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_mining_boosts');
    }
};
