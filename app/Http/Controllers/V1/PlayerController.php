<?php

namespace App\Http\Controllers\V1;

use App\Enums\PlayerStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StorePlayerRequest;
use App\Http\Requests\V1\UpdatePlayerRequest;
use App\Http\Resources\V1\PlayerCollection;
use App\Http\Resources\V1\PlayerResource;
use App\Http\Services\PlayerService;
use App\Models\Game;
use App\Models\Player;

class PlayerController extends Controller
{
    protected PlayerService $playerService;

    public function __construct(PlayerService $playerService)
    {
        $this->playerService = $playerService;
    }

    /**
     * Display a listing of the players.
     */
    public function index(Game $game)
    {
        $players = $this->playerService->getAllPlayers($game,request('page', 15));

        return api_success(new PlayerCollection($players));
    }

    /**
     * Display the specified player.
     */
    public function show(Game $game,int $id)
    {
        $player = $this->playerService->getPlayerById($game,$id);

        if (! $player) {
            return api_error('Player not found', 'PLAYER_NOT_FOUND', 404);
        }

        return api_success([
            'player' => new PlayerResource($player),
        ]);
    }

    /**
     * Store a newly created player.
     */
    public function store(StorePlayerRequest $request)
    {
        $data = $request->validated();

        $players = $this->playerService->createMultiplePlayers(
            $data['game_id'],
            $data['user_ids'],
            $data['role_id'] ?? null
        );

        return api_success([], 'Players created successfully', 201);
    }

    /**
     * Update the specified player.
     */
    public function update(UpdatePlayerRequest $request, Game $game, Player $player)
    {
        $requestData = $request->validated();
        $status= $requestData['status'] ? (int)$requestData['status'] : null;
        $enumStatus = $status ? PlayerStatus::tryFrom($status) : null;
        //TODO doing something
        $this->playerService->updatePlayer($game, $player,$enumStatus);

        return api_success([
            'player' => new PlayerResource($player->fresh()),
        ], 'Player updated successfully');
    }

    /**
     * Remove the specified player.
     */
    public function destroy(int $id)
    {
        $player = $this->playerService->getPlayerById($id);

        if (! $player) {
            return api_error('Player not found', 'PLAYER_NOT_FOUND', 404);
        }

        $this->playerService->deletePlayer($player);

        return api_success([], 'Player deleted successfully');
    }

    /**
     * Auto assign roles to all players in a game
     */
    public function autoRoleAssigning(int $game)
    {
        try {
            $result = $this->playerService->autoAssignRoles($game);

            return api_success($result, 'Roles assigned successfully');
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 'AUTO_ASSIGN_FAILED', 400);
        }
    }
}
