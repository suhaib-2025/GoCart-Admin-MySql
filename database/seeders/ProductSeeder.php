<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $electronicsId = \App\Models\Category::where('slug', 'electronics')->first()->id;

        $products = [
            [
                'name' => 'Gaming Joy Stick',
                'sku' => 'PRD001',
                'category_id' => $electronicsId,
                'brand' => 'Brand Name',
                'price' => 99.99,
                'unit' => 'pcs',
                'quantity' => 150,
                'is_active' => true,
                'image_path' => 'assets/images/product-1.png',
                'description' => 'High precision analog gaming controller with dual vibration feedback.'
            ],
            [
                'name' => 'Wireless Earphones',
                'sku' => 'PRD002',
                'category_id' => $electronicsId,
                'brand' => 'Tech Pro',
                'price' => 89.99,
                'unit' => 'pcs',
                'quantity' => 320,
                'is_active' => true,
                'image_path' => 'assets/images/product-2.png',
                'description' => 'Noise-cancelling wireless Bluetooth earbuds with extended battery life.'
            ],
            [
                'name' => 'Smart Watch Pro',
                'sku' => 'PRD003',
                'category_id' => $electronicsId,
                'brand' => 'Tech Pro',
                'price' => 98.00,
                'unit' => 'pcs',
                'quantity' => 200,
                'is_active' => true,
                'image_path' => 'assets/images/product-3.png',
                'description' => 'Waterproof fitness smart watch with heart rate and sleep tracking.'
            ],
            [
                'name' => 'USB-C Fast Charger',
                'sku' => 'PRD004',
                'category_id' => $electronicsId,
                'brand' => 'Tech Pro',
                'price' => 86.00,
                'unit' => 'pcs',
                'quantity' => 80,
                'is_active' => false,
                'image_path' => 'assets/images/product-4.png',
                'description' => '65W dual-port power delivery adapter for phone, tablet and laptop.'
            ],
            [
                'name' => 'Portable Bluetooth Speaker',
                'sku' => 'PRD005',
                'category_id' => $electronicsId,
                'brand' => 'Tech Pro',
                'price' => 32.00,
                'unit' => 'pcs',
                'quantity' => 110,
                'is_active' => true,
                'image_path' => 'assets/images/product-5.png',
                'description' => 'Outdoor waterproof speaker with deep bass and 360 degree sound.'
            ],
            [
                'name' => 'Magic Keyboard',
                'sku' => 'PRD006',
                'category_id' => $electronicsId,
                'brand' => 'Tech Pro',
                'price' => 49.00,
                'unit' => 'pcs',
                'quantity' => 10,
                'is_active' => false,
                'image_path' => 'assets/images/product-6.png',
                'description' => 'Ultra-thin wireless rechargeable keyboard with responsive keys.'
            ],
            [
                'name' => 'MacBook Pro 16"',
                'sku' => 'PRD007',
                'category_id' => $electronicsId,
                'brand' => 'Tech Pro',
                'price' => 99.00,
                'unit' => 'pcs',
                'quantity' => 10,
                'is_active' => true,
                'image_path' => 'assets/images/product-7.png',
                'description' => 'Supercharged laptop featuring professional performance and screen.'
            ],
            [
                'name' => 'Wireless Earphones Premium',
                'sku' => 'PRD008',
                'category_id' => $electronicsId,
                'brand' => 'Tech Pro',
                'price' => 109.00,
                'unit' => 'pcs',
                'quantity' => 200,
                'is_active' => true,
                'image_path' => 'assets/images/product-8.png',
                'description' => 'Premium wireless over-ear headphones with immersive acoustic design.'
            ],
        ];

        foreach ($products as $product) {
            $quantity = $product['quantity'];
            unset($product['quantity']);

            $p = Product::create($product);
            
            $lowStockThreshold = 15;
            $stockStatus = 'in_stock';
            if ($quantity == 0) {
                $stockStatus = 'out_of_stock';
            } elseif ($quantity <= $lowStockThreshold) {
                $stockStatus = 'low_stock';
            }

            \App\Models\Inventory::create([
                'product_id' => $p->id,
                'quantity' => $quantity,
                'low_stock_threshold' => $lowStockThreshold,
                'reserved_quantity' => 0,
                'stock_status' => $stockStatus,
                'last_stock_update_at' => now(),
            ]);

            // Seed multiple gallery images for this product
            \App\Models\ProductImage::create([
                'product_id' => $p->id,
                'image_path' => $p->image_path,
            ]);
            \App\Models\ProductImage::create([
                'product_id' => $p->id,
                'image_path' => 'assets/images/product-9.png', // Secondary placeholder
            ]);
        }
    }
}
