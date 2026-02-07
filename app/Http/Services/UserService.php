<?php

namespace App\Http\Services;

use App\Enums\GameStatus;
use App\Enums\PlayerStatus;
use App\Models\Game;
use App\Models\User;

class UserService
{
    public function usersList(string $search){
        if (!$search) {
            return collect(); // empty array
        }

        return User::query()
            ->where('mobile', $search) // EXACT match
            ->paginate();
    }

    public function activeGames(){
        $games = Game::where('status',GameStatus::WAITING)->paginate();

        return $games;
    }

    public function requestToJoin(string $code,int $userId){
        $game = Game::where('code',$code)->first();

        //create player for this game
        $game->players()->findOrNew([
            'user_id'=> $userId,
            'role_id'=>null,
            'is_alive'=>true,
            'status'=> PlayerStatus::PENDING
        ]);

        return true;
    }
}
