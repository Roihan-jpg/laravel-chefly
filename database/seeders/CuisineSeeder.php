<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CuisineSeeder extends Seeder
{
    public function run(): void
    {
        $cuisines = [
            ['name' => 'Indonesian', 'flag_emoji' => '🇮🇩'],
            ['name' => 'Italian', 'flag_emoji' => '🇮🇹'],
            ['name' => 'Japanese', 'flag_emoji' => '🇯🇵'],
            ['name' => 'Chinese', 'flag_emoji' => '🇨🇳'],
            ['name' => 'American', 'flag_emoji' => '🇺🇸'],
            ['name' => 'Mexican', 'flag_emoji' => '🇲🇽'],
            ['name' => 'Brazilian', 'flag_emoji' => '🇧🇷'],
            ['name' => 'Thai', 'flag_emoji' => '🇹🇭'],
            ['name' => 'Indian', 'flag_emoji' => '🇮🇳'],
            ['name' => 'Middle Eastern', 'flag_emoji' => '🌙'],
        ];

        DB::table('cuisines')->insert($cuisines);
    }
}