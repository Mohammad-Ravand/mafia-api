<?php

namespace App\Http\Services;

use App\Models\Game;
use Illuminate\Database\Eloquent\Collection;

class GameService
{
    /**
     * Get all games with pagination
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAllGames(int $perPage = 15)
    {
        return Game::with('players')->latest('id')
            ->paginate($perPage);
    }

    /**
     * Get a single game by ID
     *
     * @param int $id
     * @return Game|null
     */
    public function getGameById(int $id): ?Game
    {
        return Game::find($id);
    }

    /**
     * Create a new game
     *
     * @param array $data
     * @return Game
     */
    public function createGame(array $data): Game
    {
        return Game::create($data);
    }

    /**
     * Update a game
     *
     * @param Game $game
     * @param array $data
     * @return bool
     */
    public function updateGame(Game $game, array $data): bool
    {
        return $game->update($data);
    }

    /**
     * Delete a game
     *
     * @param Game $game
     * @return bool|null
     */
    public function deleteGame(Game $game): ?bool
    {
        return $game->delete();
    }
}
