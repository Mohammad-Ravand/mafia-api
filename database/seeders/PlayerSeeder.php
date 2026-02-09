<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Player;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlayerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = Game::all();
        $roles = Role::all();
        $users = User::all();

        foreach ($games as $game) {
            // Get 5 unique users for this game
            $gameUsers = $users->shuffle()->take(5);

            foreach ($gameUsers as $user) {
                Player::factory()
                    ->withRole($roles->random()->id)
                    ->withUser($user->id)
                    ->active()
                    ->create([
                        'game_id' => $game->id,
                    ]);
            }
        }
    }
}
