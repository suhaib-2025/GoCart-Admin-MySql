<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Banner::create([
            'title' => 'Mega Summer Sale 2026',
            'subtitle' => 'Get up to 50% discount on all active electronics items!',
            'img_url' => 'assets/images/banners/default_summer_sale.jpg',
            'redirect_type' => 'category',
            'redirect_id' => 1, // Electronics category ID
            'position' => 'home_top',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'status' => 'active',
            'display_order' => 1,
        ]);

        Banner::create([
            'title' => 'Premium Audio Gear Launch',
            'subtitle' => 'Check out the new high fidelity Bluetooth earphones.',
            'img_url' => 'assets/images/banners/default_audio.jpg',
            'redirect_type' => 'product',
            'redirect_id' => 2, // Wireless Earphones product ID
            'position' => 'home_middle',
            'start_date' => now()->toDateString(),
            'status' => 'active',
            'display_order' => 2,
        ]);
    }
}
