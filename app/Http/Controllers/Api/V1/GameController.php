<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreGameRequest;
use App\Http\Requests\Api\V1\UpdateGameRequest;
use App\Http\Resources\V1\GameResource;
use App\Http\Services\GameService;

class GameController extends Controller
{
    protected GameService $gameService;

    public function __construct(GameService $gameService)
    {
        $this->gameService = $gameService;
    }

    /**
     * Display a listing of the games.
     */
    public function index()
    {
        $games = $this->gameService->getAllGames(request('per_page', 15));

        return api_success([
            'games' => GameResource::collection($games->items()),
            'pagination' => [
                'current_page' => $games->currentPage(),
                'last_page' => $games->lastPage(),
                'per_page' => $games->perPage(),
                'total' => $games->total(),
            ],
        ]);
    }

    /**
     * Display the specified game.
     */
    public function show(int $id)
    {
        $game = $this->gameService->getGameById($id);

        if (! $game) {
            return api_error('Game not found', 'GAME_NOT_FOUND', 404);
        }

        return api_success([
            'game' => new GameResource($game),
        ]);
    }

    /**
     * Store a newly created game.
     */
    public function store(StoreGameRequest $request)
    {
        $data = $request->validated();
        $data['creator_id'] = auth()->user()->id;
        $data['status'] = 1; // STATUS_WAITING

        $game = $this->gameService->createGame($data);

        return api_success([
            'game' => new GameResource($game),
            'message' => 'Game created successfully',
        ], 201);
    }

    /**
     * Update the specified game.
     */
    public function update(UpdateGameRequest $request, int $id)
    {
        $game = $this->gameService->getGameById($id);

        if (! $game) {
            return api_error('Game not found', 'GAME_NOT_FOUND', 404);
        }

        $this->gameService->updateGame($game, $request->validated());

        return api_success([
            'game' => new GameResource($game->fresh()),
            'message' => 'Game updated successfully',
        ]);
    }

    /**
     * Remove the specified game.
     */
    public function destroy(int $id)
    {
        $game = $this->gameService->getGameById($id);

        if (! $game) {
            return api_error('Game not found', 'GAME_NOT_FOUND', 404);
        }

        $this->gameService->deleteGame($game);

        return api_success([
            'message' => 'Game deleted successfully',
        ]);
    }
}
