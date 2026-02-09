<?php

namespace App\Http\Services;

use App\Enums\PlayerStatus;
use App\Models\Game;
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
    public function getAllPlayers(Game $game,int $page = 1): LengthAwarePaginator
    {
        return $game->players()->with(['game', 'user', 'role'])
            ->latest('id')
            ->paginate(null, ['*'], $page);
    }

    /**
     * Get a single player by ID
     *
     * @param int $id
     * @return Player|null
     */
    public function getPlayerById(Game $game,$id): ?Player
    {
        return $game->players()->with(['game', 'user', 'role'])->find($id);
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
    public function updatePlayer(Game $game, Player $player, PlayerStatus $status): bool
    {
        $result = $game->players()->update([
            'status'=>$status->value
        ]);

        return $result;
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

    /**
     * Auto assign roles to players in a game
     * Assigns roles with actions first (Mafia, Sniper, Doctor, etc.)
     * Then assigns Citizen role to remaining players
     *
     * @param int $gameId
     * @return array
     */
    public function autoAssignRoles(int $gameId): array
    {
        $game = \App\Models\Game::with('scenario.roles')->find($gameId);

        if (! $game) {
            throw new \Exception('Game not found');
        }

        if (! $game->scenario_id) {
            throw new \Exception('Game does not have a scenario assigned');
        }

        // Get all players without roles in this game
        $players = Player::where('game_id', $gameId)->with('role')
            ->whereNull('role_id')
            ->get();

        if ($players->isEmpty()) {
            throw new \Exception('No players without roles found in this game');
        }

        // Get available roles from the scenario, ordered by has_action (action roles first)
        $availableRoles = $game->scenario->roles()
            ->where('active', true)
            ->orderByDesc('has_action')
            ->orderBy('name')
            ->get();

        if ($availableRoles->isEmpty()) {
            throw new \Exception('No active roles found in the scenario');
        }

        // Separate roles by type
        $rolesByType = $availableRoles->groupBy('type');

        // Count required roles
        $mafiaCount = $game->mafia_count ?? 0;
        $citizenCount = $game->citizen_count ?? 0;
        $totalPlayers = $players->count();

        if ($totalPlayers !== ($mafiaCount + $citizenCount)) {
            throw new \Exception("Player count mismatch. Expected " . ($mafiaCount + $citizenCount) . " players, found {$totalPlayers}");
        }

        // Shuffle players for random assignment
        $shuffledPlayers = $players->shuffle();
        $assignedPlayers = [];
        $playerIndex = 0;

        // Step 1: Assign Mafia roles (roles with has_action = true and type = MAFIA)
        $mafiaRoles = $availableRoles->where('type', \App\Enums\RoleType::MAFIA)
            ->where('has_action', true)
            ->values();

        for ($i = 0; $i < $mafiaCount && $playerIndex < $totalPlayers; $i++) {
            $role = $mafiaRoles[$i % $mafiaRoles->count()] ?? $mafiaRoles->first();

            $player = $shuffledPlayers[$playerIndex];
            $player->update(['role_id' => $role->id]);

            $assignedPlayers[] = [
                'player_id' => $player->id,
                'user_id' => $player->user_id,
                'role_id' => $role->id,
                'role_name' => $role->name,
                'has_action' => $role->has_action,
            ];

            $playerIndex++;
        }

        // Step 2: Assign Citizen roles (roles with type = CITIZEN)
        $citizenRole = $availableRoles->where('type', \App\Enums\RoleType::CITIZEN)->first();

        if (! $citizenRole) {
            throw new \Exception('Citizen role not found in scenario');
        }

        for ($i = 0; $i < $citizenCount && $playerIndex < $totalPlayers; $i++) {
            $player = $shuffledPlayers[$playerIndex];
            $player->update(['role_id' => $citizenRole->id]);

            $assignedPlayers[] = [
                'player_id' => $player->id,
                'user_id' => $player->user_id,
                'role_id' => $citizenRole->id,
                'role_name' => $citizenRole->name,
                'has_action' => $citizenRole->has_action ?? false,
            ];

            $playerIndex++;
        }

        return [
            'players'=>$players->refresh(),
            'total_assigned' => count($assignedPlayers),
            'mafia_assigned' => $mafiaCount,
            'citizen_assigned' => $citizenCount,
            'assignments' => $assignedPlayers,
        ];
    }
}
