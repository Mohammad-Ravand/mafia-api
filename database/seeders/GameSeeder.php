<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create some waiting games
        Game::factory()->count(5)->waiting()->create();

        // Create some processing games
        Game::factory()->count(5)->processing()->create();

        // Create some ended games
        Game::factory()->count(7)->ended()->create();
    }
}
