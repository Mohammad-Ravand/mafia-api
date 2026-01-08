<?php

namespace App\Http\Services;

use App\Models\Player;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PlayerService
{
    /**
     * Get all players with pagination
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllPlayers(int $page = 1): LengthAwarePaginator
    {
        return Player::with(['game', 'user', 'role'])
            ->latest('id')
            ->paginate(null, ['*'], $page);
    }

    /**
     * Get a single player by ID
     *
     * @param int $id
     * @return Player|null
     */
    public function getPlayerById(int $id): ?Player
    {
        return Player::with(['game', 'user', 'role'])->find($id);
    }

    /**
     * Get players by game ID
     *
     * @param int $gameId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getPlayersByGameId(int $gameId)
    {
        return Player::with(['user', 'role'])
            ->where('game_id', $gameId)
            ->orderBy('position')
            ->get();
    }

    /**
     * Create a new player
     *
     * @param array $data
     * @return Player
     */
    public function createPlayer(array $data): Player
    {
        return Player::create($data);
    }

    /**
     * Create multiple players for a game
     *
     * @param int $gameId
     * @param array $userIds
     * @param int|null $roleId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function createMultiplePlayers(int $gameId, array $userIds, ?int $roleId = null)
    {
        $players = [];
        $position = 1;

        foreach ($userIds as $userId) {
            $players[] = [
                'game_id' => $gameId,
                'user_id' => $userId,
                'role_id' => $roleId,
                'is_alive' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $position++;
        }

        Player::insert($players);

        return Player::with(['game', 'user', 'role'])
            ->where('game_id', $gameId)
            ->whereIn('user_id', $userIds)
            ->get();
    }

    /**
     * Update a player
     *
     * @param Player $player
     * @param array $data
     * @return bool
     */
    public function updatePlayer(Player $player, array $data): bool
    {
        return $player->update($data);
    }

    /**
     * Delete a player
     *
     * @param Player $player
     * @return bool|null
     */
    public function deletePlayer(Player $player): ?bool
    {
        return $player->delete();
    }
}
