<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Pizza'],
            ['name' => 'Pasta'],
            ['name' => 'Burger'],
            ['name' => 'Steak'],
            ['name' => 'Sushi'],
            ['name' => 'Vegan'],
            ['name' => 'Noodle'],
            ['name' => 'Bread'],
            ['name' => 'Cheese'],
            ['name' => 'Rice'],
        ];

        DB::table('food_categories')->insert($categories);
    }
}