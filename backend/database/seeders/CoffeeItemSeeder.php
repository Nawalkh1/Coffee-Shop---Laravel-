<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoffeeItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('coffee_items')->insert([
            // Coffee
            [
                'name' => 'Espresso',
                'category' => 'Coffee',
                'price' => 250,
                'description' => 'Strong and bold single shot of espresso.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cappuccino',
                'category' => 'Coffee',
                'price' => 350,
                'description' => 'Espresso with steamed milk and foam.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Latte',
                'category' => 'Coffee',
                'price' => 400,
                'description' => 'Smooth blend of espresso and steamed milk.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Tea
            [
                'name' => 'Green Tea',
                'category' => 'Tea',
                'price' => 200,
                'description' => 'Refreshing and healthy green tea.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Chai Latte',
                'category' => 'Tea',
                'price' => 300,
                'description' => 'Spiced chai tea with steamed milk.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Snacks
            [
                'name' => 'Croissant',
                'category' => 'Snacks',
                'price' => 180,
                'description' => 'Buttery and flaky French croissant.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Garlic Bread',
                'category' => 'Snacks',
                'price' => 220,
                'description' => 'Crispy bread topped with garlic and herbs.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Desserts
            [
                'name' => 'Chocolate Cake',
                'category' => 'Desserts',
                'price' => 500,
                'description' => 'Rich and moist chocolate cake.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cheesecake',
                'category' => 'Desserts',
                'price' => 550,
                'description' => 'Classic creamy New York cheesecake.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
