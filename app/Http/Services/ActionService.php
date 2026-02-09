<?php

namespace App\Http\Services;

use App\Enums\NightActionType;
use App\Enums\RoleType;
use App\Models\NightAction;
use App\Models\Game;
use App\Models\GameTurn;
use App\Models\Player;

class ActionService
{
    /**
     * Create a game action (kill or save).
     *
     * @param Game $game
     * @param array $data
     * @param int $userId
     * @return NightAction
     * @throws \Exception
     */
    public function createGameAction(Game $game, array $data, int $userId): NightAction
    {
        // Get the player (actor) for the authenticated user
        $actor = Player::where('game_id', $game->id)
            ->where('user_id', $userId)
            ->with('role')
            ->first();

        if (!$actor) {
            throw new \Exception('You are not a player in this game.');
        }

        // Check if actor is alive
        if (!$actor->is_alive) {
            throw new \Exception('You cannot perform actions because you are not alive.');
        }

        // Check if actor's role has action capability
        if (!$actor->role || !$actor->role->has_action) {
            throw new \Exception('Your role does not have action capability.');
        }

        // Get the current game turn
        $gameTurn = $game->gameTurns()->latest('id')->first();

        if (!$gameTurn) {
            throw new \Exception('No game turn found for this game.');
        }

        // Check if it's a night turn (night action only allowed during night)
        if ($gameTurn->type->isDay()) {
            throw new \Exception('Night Action is only allowed during night turns.');
        }

        // Check if actor has already performed an action in this turn
        $existingAction = NightAction::where('game_id', $game->id)
            ->where('game_turn_id', $gameTurn->id)
            ->where('player_id', $actor->id)
            ->first();

        if ($existingAction) {
            throw new \Exception('You have already performed an action in this turn.');
        }

        // Convert int type to enum
        $actionType = NightActionType::from((int)$data['type']);

        // Get the target player
        $targetPlayer = Player::where('id', $data['target_id'])
            ->with('role')
            ->firstOrFail();

        // Verify target player belongs to the same game
        if ($targetPlayer->game_id !== $game->id) {
            throw new \Exception('Target player does not belong to this game.');
        }

        // Can only target citizens (not mafia)
        if (!$targetPlayer->role || $targetPlayer->role->type !== RoleType::CITIZEN) {
            throw new \Exception('You can only perform actions on citizens.');
        }

        // Validate target status based on action type
        if ($actionType->isKill()) {
            // For kill action: target must be alive
            if (!$targetPlayer->is_alive) {
                throw new \Exception('Cannot kill a player who is already dead.');
            }
        } else {
            // For save action: target must be dead (killed)
            if ($targetPlayer->is_alive) {
                throw new \Exception('Cannot save a player who is already alive.');
            }
        }

        // Create the action
        $action = NightAction::create([
            'game_id' => $game->id,
            'game_turn_id' => $gameTurn->id,
            'player_id' => $actor->id,
            'target_id' => $targetPlayer->id,
            'type' => $actionType,
        ]);

        // move to action report
        // // Update player status based on action type
        if ($actionType->isKill()) {
            // Kill action: set target to dead
            $targetPlayer->update(['is_alive' => false]);
        } else {
            // Save action: revive the target
            $targetPlayer->update(['is_alive' => true]);
        }

        // Refresh target player to get updated status
        $targetPlayer->refresh();

        // Update game turn counts based on current alive players
        $this->updateGameTurnCounts($game, $gameTurn);

        return $action;
    }

    /**
     * Update game turn counts based on current alive players.
     *
     * @param Game $game
     * @param GameTurn $gameTurn
     * @return void
     */
    private function updateGameTurnCounts(Game $game, GameTurn $gameTurn): void
    {
        // Get current alive players
        $alivePlayers = $game->players()->where('is_alive', true)->count();

        // Get alive citizens
        $aliveCitizens = $game->players()
            ->where('is_alive', true)
            ->whereHas('role', function ($query) {
                $query->where('type', RoleType::CITIZEN->value);
            })
            ->count();

        // Get alive mafia
        $aliveMafia = $game->players()
            ->where('is_alive', true)
            ->whereHas('role', function ($query) {
                $query->where('type', RoleType::MAFIA->value);
            })
            ->count();

        // Update game turn counts
        $gameTurn->update([
            'player_count' => $alivePlayers,
            'citizen_count' => $aliveCitizens,
            'mafia_count' => $aliveMafia,
        ]);
    }
}
