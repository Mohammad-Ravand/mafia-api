<?php

namespace App\Http\Services;

use App\Enums\RoleType;
use App\Enums\VoteType;
use App\Models\Game;
use App\Models\GameTurn;
use App\Models\Player;
use App\Models\Vote;

class VoteService
{
    /**
     * Create a new vote.
     *
     * @param array $data
     * @param int $userId
     * @return Vote
     * @throws \Exception
     */
    public function createVote(array $data, int $userId,Game $game): Vote
    {
        // Get the game turn
        $gameTurn = $game->gameTurns->last();

        // Verify game turn belongs to the game
        if ($gameTurn->game_id !== $game->id) {
            throw new \Exception('Game turn does not belong to the specified game.');
        }

        // Check if voting is open
        if (!$gameTurn->voting_open) {
            throw new \Exception('Voting is not open for this game turn.');
        }

        // Check if it's a day turn (voting only allowed during day)
        if (!$gameTurn->type->isDay()) {
            throw new \Exception('Voting is only allowed during day turns.');
        }

        // Get the voter (player) for the authenticated user
        $voter = Player::where('game_id', $game->id)
            ->where('user_id', $userId)
            ->first();

        if (!$voter) {
            throw new \Exception('You are not a player in this game.');
        }

        // Check if voter is alive
        if (!$voter->is_alive) {
            throw new \Exception('You cannot vote because you are not alive.');
        }

        // Get the voted player
        $voted = Player::findOrFail($data['voted_id']);

        // Verify voted player belongs to the same game
        if ($voted->game_id !== $game->id) {
            throw new \Exception('Voted player does not belong to the specified game.');
        }

        // Check if voted player is alive
        if (!$voted->is_alive) {
            throw new \Exception('You cannot vote for a player who is not alive.');
        }

        // Check if voter is trying to vote for themselves
        if ($voter->id === $voted->id) {
            throw new \Exception('You cannot vote for yourself.');
        }

        // Check if voter has already voted in this game turn
        $existingVote = Vote::where('game_turn_id', $gameTurn->id)
            ->where('voter_id', $voter->id)
            ->first();

        // check the type of the vote
        if ($existingVote) {
            throw new \Exception('You have already voted in this game turn.');
        }

        // Create the vote
        return Vote::create([
            'game_id' => $game->id,
            'game_turn_id' => $gameTurn->id,
            'voter_id' => $voter->id,
            'voted_id' => $voted->id,
            'type' => $data['type'],
        ]);
    }

    /**
     * Get all votes for a game turn.
     *
     * @param int $gameTurnId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getVotesByGameTurn(int $gameTurnId)
    {
        return Vote::where('game_turn_id', $gameTurnId)
            ->with(['voter', 'voted', 'game', 'gameTurn'])
            ->get();
    }

    /**
     * Get all votes for a game.
     *
     * @param int $gameId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getVotesByGame(int $gameId)
    {
        return Vote::where('game_id', $gameId)
            ->with(['voter', 'voted', 'game', 'gameTurn'])
            ->get();
    }

    /**
     * Get voting report for current game turn.
     *
     * @param Game $game
     * @return array
     * @throws \Exception
     */
    public function getVotingReport(Game $game,array $data): array
    {
        $voteType = VoteType::from((int)$data['type']);

        // Get the current game turn
        $gameTurn = $game->gameTurns()->latest('id')->first();

        if (!$gameTurn) {
            throw new \Exception('No game turn found for this game.');
        }

        // Get all votes for this game turn
        // filter votes based on the type we get
        $votes = Vote::where('game_id', $game->id)
            ->where('type',$voteType)
            ->where('game_turn_id', $gameTurn->id)
            ->with(['voter', 'voted', 'voted.role'])
            ->get();

        if ($votes->isEmpty()) {
            return [
                'removed_player' => null,
            ];
        }

        // Count votes per player
        $voteCounts = [];
        foreach ($votes as $vote) {
            $votedId = $vote->voted_id;
            if (!isset($voteCounts[$votedId])) {
                $voteCounts[$votedId] = 0;
            }
            $voteCounts[$votedId]++;
        }

        // Find player with maximum votes
        $maxVotes = 0;
        $mostVotedPlayerId = null;
        foreach ($voteCounts as $playerId => $count) {
            if ($count > $maxVotes) {
                $maxVotes = $count;
                $mostVotedPlayerId = $playerId;
            }
        }

        $removedPlayer = null;

        // If there's a player with maximum votes, check if they are mafia
        if ($mostVotedPlayerId) {
            $mostVotedPlayer = Player::with(['role', 'user'])->find($mostVotedPlayerId);

            if ($mostVotedPlayer && $mostVotedPlayer->role && $mostVotedPlayer->role->type === RoleType::MAFIA) {
                // Remove the mafia player
                $mostVotedPlayer->update(['is_alive' => false]);
                $mostVotedPlayer->refresh()->load(['role', 'user']);
                $removedPlayer = $mostVotedPlayer;

                // Update game turn counts
                $this->updateGameTurnCounts($game, $gameTurn);
            }
        }

        // Return only removed player if any
        return [
            'removed_player' => $removedPlayer ? [
                'id' => $removedPlayer->id,
                'user' => $removedPlayer->user ? [
                    'id' => $removedPlayer->user->id,
                    'first_name' => $removedPlayer->user->first_name,
                    'last_name' => $removedPlayer->user->last_name,
                ] : null,
                'role' => $removedPlayer->role ? [
                    'id' => $removedPlayer->role->id,
                    'name' => $removedPlayer->role->name,
                    'type' => [
                        'value' => $removedPlayer->role->type->value,
                        'label' => $removedPlayer->role->type->label(),
                    ],
                ] : null,
                'is_alive' => $removedPlayer->is_alive,
            ] : null,
        ];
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
