<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Level configuration for the affiliate dashboard.
     *
     * Every row is one level card on /dashboard/affiliate: `name` is the label
     * on the card, `trade_profit_comission` the value shown in the badge and
     * `status` decides whether the level is rendered at all. Add or remove a
     * row and the page follows — nothing is hard coded on the frontend any
     * more.
     */
    public function up(): void
    {
        Schema::create('affiliate_setup', function (Blueprint $table) {
            $table->id();
            // Depth inside the referral tree (1 = direct referrals). Unique, so
            // deactivating a level never shifts the levels below it.
            $table->unsignedTinyInteger('level')->unique();
            $table->string('name');
            $table->decimal('trade_profit_comission', 8, 2)->default(0);
            // 1 = active (shown on the dashboard), 0 = inactive (hidden).
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        // Seed the default 10 levels so the page works straight after migrate.
        $now = now();

        foreach (range(1, 10) as $level) {
            DB::table('affiliate_setup')->insert([
                'level'                 => $level,
                'name'                  => 'Level ' . $level,
                // Trade profit commission shrinks as the tree gets deeper.
                'trade_profit_comission' => number_format(5.50 - (0.50 * $level), 2, '.', ''),
                'status'                => 1,
                'created_at'            => $now,
                'updated_at'            => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_setup');
    }
};
