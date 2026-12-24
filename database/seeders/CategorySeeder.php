<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Soft Drinks',
                'description' => 'Carbonated beverages such as Coca-Cola, Fanta, Sprite, and Sting.',
            ],
            [
                'name' => 'Coffee & Tea',
                'description' => 'Hot and iced coffee, espresso drinks, matcha, and brewed teas.',
            ],
            [
                'name' => 'Juices & Smoothies',
                'description' => 'Freshly pressed fruit juices, blended smoothies, and vitamin drinks.',
            ],
            [
                'name' => 'Snacks & Pastries',
                'description' => 'Baked goods, croissants, cookies, and quick grab-and-go snacks.',
            ],
            [
                'name' => 'Energy Drinks',
                'description' => 'Caffeinated energy beverages and sports hydration drinks.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']],
            );
        }
    }
}
