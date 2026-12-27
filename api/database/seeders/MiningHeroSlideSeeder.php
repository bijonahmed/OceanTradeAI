<?php

namespace Database\Seeders;

use App\Models\MiningHeroSlide;
use Illuminate\Database\Seeder;

class MiningHeroSlideSeeder extends Seeder
{
    /**
     * Default hero slider slides for the mining dashboard page.
     */
    public function run(): void
    {
        if (MiningHeroSlide::query()->exists()) {
            return;
        }

        $slides = [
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

        foreach ($slides as $index => $slide) {
            MiningHeroSlide::create(array_merge($slide, [
                'sort_order' => $index + 1,
                'status'     => 1,
            ]));
        }
    }
}
