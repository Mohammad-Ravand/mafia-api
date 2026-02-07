<?php

namespace App\Http\Services;

use App\Enums\GameStatus;
use App\Enums\GameTurnType;
use App\Enums\RoleType;
use App\Models\Game;
use App\Models\GameTurn;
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
        return Game::with('players','scenario')->latest('id')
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

    /**
     * Start a game by creating the first game turn (night) and updating game status
     *
     * @param Game $game
     * @return GameTurn
     * @throws \Exception
     */
    public function startGame(Game $game): GameTurn
    {
        // Check if game is in waiting status
        if (!$game->status->isWaiting()) {
            throw new \Exception('Game cannot be started. It must be in waiting status.');
        }

        // Check if game has players
        $playersCount = $game->players()->count();
        if ($playersCount === 0) {
            throw new \Exception('Game cannot be started without players.');
        }

        // Check if game already has turns
        if ($game->gameTurns()->count() > 0) {
            throw new \Exception('Game has already been started.');
        }

        // Get player counts from game
        $playerCount = $game->player_count;
        $citizenCount = $game->citizen_count;
        $mafiaCount = $game->mafia_count;

        // Create the first game turn (night)
        $gameTurn = GameTurn::create([
            'game_id' => $game->id,
            'type' => GameTurnType::NIGHT,
            'player_count' => $playerCount,
            'total_time' => $game->turn_time,
            'voting_open' => false,
            'citizen_count' => $citizenCount,
            'mafia_count' => $mafiaCount,
        ]);

        // Update game status to processing
        $game->update([
            'status' => GameStatus::PROCESSING,
        ]);

        return $gameTurn;
    }

    /**
     * Change voting open status for the last game turn.
     *
     * @param Game $game
     * @param bool $votingOpen
     * @param int $userId
     * @return GameTurn
     * @throws \Exception
     */
    public function changeVotingOpen(Game $game, bool $votingOpen, int $userId): GameTurn
    {
        // Check if user is the game creator
        if ($game->creator_id !== $userId) {
            throw new \Exception('Only the game creator can change voting status.');
        }

        // Get the last game turn
        $gameTurn = $game->gameTurns()->latest('id')->first();

        if (!$gameTurn) {
            throw new \Exception('No game turn found for this game.');
        }

        // Update voting open status
        $gameTurn->update([
            'voting_open' => $votingOpen,
        ]);

        return $gameTurn->fresh();
    }

    /**
     * Change game turn by creating a new turn (day or night).
     *
     * @param Game $game
     * @param string $type
     * @param int $userId
     * @return GameTurn
     * @throws \Exception
     */
    public function changeGameTurn(Game $game, string $type, int $userId): GameTurn
    {
        // Check if user is the game creator
        if ($game->creator_id !== $userId) {
            throw new \Exception('Only the game creator can change the game turn.');
        }

        // Validate type
        if (!in_array($type, ['day', 'night'])) {
            throw new \Exception('Invalid turn type. Must be "day" or "night".');
        }

        // Get the last game turn
        $lastGameTurn = $game->gameTurns()->latest('id')->first();

        if (!$lastGameTurn) {
            throw new \Exception('No game turn found for this game.');
        }

        // Refresh to ensure we have the latest data
        $lastGameTurn->refresh();

        // Determine the new turn type
        $newTurnType = $type === 'day' ? GameTurnType::DAY : GameTurnType::NIGHT;

        // Get the current turn type - access the raw attribute and convert to enum
        $currentTurnTypeRaw = $lastGameTurn->getRawOriginal('type') ?? $lastGameTurn->type->value;
        $currentTurnType = GameTurnType::tryFrom($currentTurnTypeRaw);

        if (!$currentTurnType) {
            throw new \Exception('Invalid current turn type in database.');
        }

        $currentTurnTypeValue = $currentTurnType->value;
        $newTurnTypeValue = $newTurnType->value;

        // Check if trying to create the same type as the last turn
        if ($currentTurnTypeValue === $newTurnTypeValue) {
            $currentTypeLabel = $currentTurnType->englishLabel();
            throw new \Exception("Cannot create a {$type} turn. The current turn is already {$currentTypeLabel}.");
        }

        // Validate turn sequence: can only change from night to day, or day to night
        // Night = 2, Day = 1
        if ($type === 'day' && $currentTurnTypeValue !== GameTurnType::NIGHT->value) {
            $currentTypeLabel = $currentTurnType->englishLabel();
            throw new \Exception("Can only change turn from night to day. Current turn is {$currentTypeLabel}.");
        }

        if ($type === 'night' && $currentTurnTypeValue !== GameTurnType::DAY->value) {
            $currentTypeLabel = $currentTurnType->englishLabel();
            throw new \Exception("Can only change turn from day to night. Current turn is {$currentTypeLabel}.");
        }

        // Get current player counts (alive players)
        $alivePlayers = $game->players()->where('is_alive', true)->count();
        $aliveCitizens = $game->players()
            ->where('is_alive', true)
            ->whereHas('role', function ($query) {
                $query->where('type', RoleType::CITIZEN->value);
            })
            ->count();
        $aliveMafia = $game->players()
            ->where('is_alive', true)
            ->whereHas('role', function ($query) {
                $query->where('type', RoleType::MAFIA->value);
            })
            ->count();

        // Create a new turn
        $newGameTurn = GameTurn::create([
            'game_id' => $game->id,
            'type' => $newTurnType,
            'player_count' => $alivePlayers,
            'total_time' => $game->turn_time,
            'voting_open' => false, // Voting starts closed, creator can open it later
            'citizen_count' => $aliveCitizens,
            'mafia_count' => $aliveMafia,
        ]);

        return $newGameTurn;
    }
}
