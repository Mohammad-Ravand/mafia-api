<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\GameTurn;
use Illuminate\Database\Seeder;

class GameTurnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all games
        $games = Game::all();

        foreach ($games as $game) {
            // Create some day turns
            GameTurn::factory()
                ->for($game)
                ->count(2)
                ->day()
                ->create();

            // Create some night turns
            GameTurn::factory()
                ->for($game)
                ->count(2)
                ->night()
                ->create();
        }
    }
}

