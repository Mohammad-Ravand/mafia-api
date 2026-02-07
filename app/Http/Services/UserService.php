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

        $player = $game->players()->firstOrCreate(
            ['user_id' => $userId], // lookup
            [
                'role_id'  => null,
                'is_alive' => true,
                'status'   => PlayerStatus::PENDING->value, // ✅ enum value
            ]
        );

        return $player;
    }

    public function acceptJoinToGame(int $gameId,int $userId){
        $game = Game::find($gameId);

        //create player for this game
        $player = $game->players()->where('user_id',$userId)->update([
            'status'=> PlayerStatus::CONFIRMED
        ]);

        return $player;
    }
}
