<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Coupon::create([
            'code' => 'WELCOME10',
            'type' => 'percentage',
            'value' => 10.00,
            'min_order_amount' => 50.00,
            'max_discount' => 20.00,
            'usage_limit' => 100,
            'used_count' => 12,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'FLAT25',
            'type' => 'fixed',
            'value' => 25.00,
            'min_order_amount' => 100.00,
            'max_discount' => null,
            'usage_limit' => 50,
            'used_count' => 45,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'SUPERDEAL',
            'type' => 'percentage',
            'value' => 20.00,
            'min_order_amount' => 200.00,
            'max_discount' => 50.00,
            'usage_limit' => null,
            'used_count' => 3,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(15)->toDateString(),
            'is_active' => false,
        ]);
    }
}
