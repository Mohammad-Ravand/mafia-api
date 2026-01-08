<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StorePlayerRequest;
use App\Http\Requests\V1\UpdatePlayerRequest;
use App\Http\Resources\V1\PlayerCollection;
use App\Http\Resources\V1\PlayerResource;
use App\Http\Services\PlayerService;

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
    public function index()
    {
        $players = $this->playerService->getAllPlayers(request('page', 15));

        return api_success(new PlayerCollection($players));
    }

    /**
     * Display the specified player.
     */
    public function show(int $id)
    {
        $player = $this->playerService->getPlayerById($id);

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

        return api_success([
            'players' => PlayerResource::collection($players),
            'count' => $players->count(),
        ], 'Players created successfully', 201);
    }

    /**
     * Update the specified player.
     */
    public function update(UpdatePlayerRequest $request, int $id)
    {
        $player = $this->playerService->getPlayerById($id);

        if (! $player) {
            return api_error('Player not found', 'PLAYER_NOT_FOUND', 404);
        }

        $this->playerService->updatePlayer($player, $request->validated());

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
}
