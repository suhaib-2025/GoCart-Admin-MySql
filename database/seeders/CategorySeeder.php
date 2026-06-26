<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'is_active' => true,
                'is_best_selling' => true,
                'is_men' => false,
                'is_women' => false,
            ],
            [
                'name' => 'Clothing',
                'slug' => 'clothing',
                'is_active' => true,
                'is_best_selling' => false,
                'is_men' => true,
                'is_women' => true,
            ],
            [
                'name' => 'Food',
                'slug' => 'food',
                'is_active' => true,
                'is_best_selling' => false,
                'is_men' => false,
                'is_women' => false,
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'is_active' => false,
                'is_best_selling' => false,
                'is_men' => false,
                'is_women' => false,
            ],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
