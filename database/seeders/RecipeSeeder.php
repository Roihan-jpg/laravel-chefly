<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        // Recipe 1
        $r1 = DB::table('recipes')->insertGetId([
            'title' => 'Java Corn with Peanut Sauce',
            'description' => 'A classic Indonesian street food with grilled corn and rich peanut sauce.',
            'thumbnail' => 'recipes/java-corn.jpg',
            'video_url' => null,
            'prep_time' => 10,
            'cook_time' => 60,
            'level' => 'Easy',
            'cuisine_id' => 1,
            'food_category_id' => 10,
            'cooked_count' => 9500,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('recipe_ingredients')->insert([
            ['recipe_id' => $r1, 'name' => 'Red peppers', 'quantity' => '3 pieces', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r1, 'name' => 'Clear honey', 'quantity' => '1 tbsp', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r1, 'name' => 'Sliced tomatoes', 'quantity' => '5 tsp', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r1, 'name' => 'Small cheese, finely diced', 'quantity' => '2 pieces', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('recipe_directions')->insert([
            ['recipe_id' => $r1, 'step_number' => 1, 'instruction' => 'Blister the peppers under the grill or over a flame until blackened, then put in a bowl, cover with cling film and leave to cool.', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r1, 'step_number' => 2, 'instruction' => 'Peel and deseed the peppers, catching any juices by straining them into a small bowl and setting aside.', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r1, 'step_number' => 3, 'instruction' => 'Put 3 tbsp of the olive oil in a shallow pan with the onion, garlic and thyme stems, and sweat over a low heat for 15-20 mins until softened.', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Recipe 2
        $r2 = DB::table('recipes')->insertGetId([
            'title' => 'Hawaiian Meat Pizza',
            'description' => 'Juicy Hawaiian pizza with ham, pineapple, and melted mozzarella.',
            'thumbnail' => 'recipes/hawaiian-pizza.jpg',
            'video_url' => null,
            'prep_time' => 15,
            'cook_time' => 30,
            'level' => 'Easy',
            'cuisine_id' => 5,
            'food_category_id' => 1,
            'cooked_count' => 7500,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('recipe_ingredients')->insert([
            ['recipe_id' => $r2, 'name' => 'Pizza dough', 'quantity' => '1 ball', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r2, 'name' => 'Tomato sauce', 'quantity' => '3 tbsp', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r2, 'name' => 'Mozzarella cheese', 'quantity' => '200g', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r2, 'name' => 'Ham slices', 'quantity' => '100g', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r2, 'name' => 'Pineapple chunks', 'quantity' => '80g', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('recipe_directions')->insert([
            ['recipe_id' => $r2, 'step_number' => 1, 'instruction' => 'Preheat oven to 220°C. Roll out pizza dough on a floured surface.', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r2, 'step_number' => 2, 'instruction' => 'Spread tomato sauce evenly over the dough, then add mozzarella, ham, and pineapple.', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r2, 'step_number' => 3, 'instruction' => 'Bake for 15-20 minutes until crust is golden and cheese is bubbly.', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Recipe 3
        $r3 = DB::table('recipes')->insertGetId([
            'title' => 'Mucho Burrito Fresh',
            'description' => 'A fresh and filling Mexican burrito loaded with seasoned beef and vegetables.',
            'thumbnail' => 'recipes/burrito.jpg',
            'video_url' => null,
            'prep_time' => 20,
            'cook_time' => 25,
            'level' => 'Medium',
            'cuisine_id' => 6,
            'food_category_id' => 3,
            'cooked_count' => 6900,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('recipe_ingredients')->insert([
            ['recipe_id' => $r3, 'name' => 'Large flour tortilla', 'quantity' => '2 pieces', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r3, 'name' => 'Ground beef', 'quantity' => '300g', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r3, 'name' => 'Black beans', 'quantity' => '1 can', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r3, 'name' => 'Sour cream', 'quantity' => '3 tbsp', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('recipe_directions')->insert([
            ['recipe_id' => $r3, 'step_number' => 1, 'instruction' => 'Cook ground beef with taco seasoning until browned. Drain excess fat.', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r3, 'step_number' => 2, 'instruction' => 'Warm tortillas in a dry pan. Layer beef, beans, and toppings in center.', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r3, 'step_number' => 3, 'instruction' => 'Fold sides inward and roll tightly. Serve immediately.', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Recipe 4
        $r4 = DB::table('recipes')->insertGetId([
            'title' => 'Briani Rice Special',
            'description' => 'Fragrant and aromatic biryani rice with tender spiced chicken.',
            'thumbnail' => 'recipes/biryani.jpg',
            'video_url' => null,
            'prep_time' => 30,
            'cook_time' => 60,
            'level' => 'Expert',
            'cuisine_id' => 9,
            'food_category_id' => 10,
            'cooked_count' => 4900,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('recipe_ingredients')->insert([
            ['recipe_id' => $r4, 'name' => 'Basmati rice', 'quantity' => '2 cups', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r4, 'name' => 'Chicken pieces', 'quantity' => '500g', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r4, 'name' => 'Biryani spice mix', 'quantity' => '3 tbsp', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r4, 'name' => 'Yogurt', 'quantity' => '1 cup', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('recipe_directions')->insert([
            ['recipe_id' => $r4, 'step_number' => 1, 'instruction' => 'Marinate chicken with yogurt and spice mix for at least 2 hours.', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r4, 'step_number' => 2, 'instruction' => 'Cook rice until 70% done. Layer with marinated chicken in a heavy pot.', 'created_at' => now(), 'updated_at' => now()],
            ['recipe_id' => $r4, 'step_number' => 3, 'instruction' => 'Seal pot with foil and lid, cook on low heat (dum) for 45 minutes.', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}