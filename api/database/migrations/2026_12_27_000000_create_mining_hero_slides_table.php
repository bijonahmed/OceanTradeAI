<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mining_hero_slides')) {
            return;
        }

        Schema::create('mining_hero_slides', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('badge')->nullable();
            $table->string('title');
            $table->text('text')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->tinyInteger('status')->default(1)->index();
            $table->timestamps();
        });

        // Demo sample data so the hero slider is populated right after migrate.
        $now = now();
        $demoSlides = [
            [
                'badge' => 'Bitcoin Network',
                'title' => 'Mine Bitcoin, Earn Every Day',
                'text'  => 'Power up your rig and start earning OCN rewards with the world’s most trusted cryptocurrency.',
                'image' => 'https://images.unsplash.com/photo-1621761191319-c6fb62004040?w=1600&q=80',
            ],
            [
                'badge' => 'Crypto Trading',
                'title' => 'Trade Smart With Live Markets',
                'text'  => 'Follow real-time crypto prices and grow your portfolio with OceanTradeAI.',
                'image' => 'https://images.unsplash.com/photo-1640340434855-6084b1f4901c?w=1600&q=80',
            ],
            [
                'badge' => 'Ethereum & Altcoins',
                'title' => 'Earn Rewards Across Chains',
                'text'  => 'Boost your mining power and unlock rewards across Ethereum and leading altcoins.',
                'image' => 'https://images.unsplash.com/photo-1605792657660-596af9009e82?w=1600&q=80',
            ],
            [
                'badge' => 'Blockchain Future',
                'title' => 'The Future Of Digital Assets',
                'text'  => 'Join thousands of miners building wealth on a secure, transparent blockchain.',
                'image' => 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?w=1600&q=80',
            ],
        ];

        foreach ($demoSlides as $index => $slide) {
            DB::table('mining_hero_slides')->insert(array_merge($slide, [
                'sort_order' => $index + 1,
                'status'     => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mining_hero_slides');
    }
};
