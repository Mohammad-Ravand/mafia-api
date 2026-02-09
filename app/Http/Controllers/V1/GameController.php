<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\ChangeGameTurnRequest;
use App\Http\Requests\V1\ChangeVotingOpenRequest;
use App\Http\Requests\V1\GetActionReportRequest;
use App\Http\Requests\V1\StartGameRequest;
use App\Http\Requests\V1\StoreGameActionRequest;
use App\Http\Requests\V1\StoreGameRequest;
use App\Http\Requests\V1\UpdateGameRequest;
use App\Http\Resources\V1\ActionReportResource;
use App\Http\Resources\V1\ActionResource;
use App\Http\Resources\V1\GameCollection;
use App\Http\Resources\V1\GameResource;
use App\Http\Resources\V1\GameTurnResource;
use App\Http\Services\ActionReportService;
use App\Http\Services\ActionService;
use App\Http\Services\GameService;
use App\Models\Game;

class GameController extends Controller
{
    protected GameService $gameService;
    protected ActionService $actionService;
    protected ActionReportService $actionReportService;

    public function __construct(
        GameService $gameService,
        ActionService $actionService,
        ActionReportService $actionReportService
    ) {
        $this->gameService = $gameService;
        $this->actionService = $actionService;
        $this->actionReportService = $actionReportService;
    }

    /**
     * Display a listing of the games.
     */
    public function index()
    {
        $games = $this->gameService->getAllGames(request('per_page', 15));

        return api_success(new GameCollection($games));
    }

    /**
     * Display the specified game.
     */
    public function show(int $id)
    {
        $game = $this->gameService->getGameById($id);

        if (! $game) {
            return api_error('Game not found', 400, 404);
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
        $data['creator_id'] = $request->user()->id;
        $data['status'] = 1; // STATUS_WAITING

        $game = $this->gameService->createGame($data);

        return api_success([],'Game created successfully', 201);
    }

    /**
     * Update the specified game.
     */
    public function update(UpdateGameRequest $request, int $id)
    {
        $game = $this->gameService->getGameById($id);

        if (! $game) {
            return api_error('Game not found', 400, 404);
        }

        $this->gameService->updateGame($game, $request->validated());

        return api_success([
            'game' => new GameResource($game->fresh()),
        ],'Game updated successfully');
    }

    /**
     * Remove the specified game.
     */
    public function destroy(int $id)
    {
        $game = $this->gameService->getGameById($id);

        if (! $game) {
            return api_error('Game not found', 400, 404);
        }

        $this->gameService->deleteGame($game);

        return api_success([
        ],'Game deleted successfully');
    }

    /**
     * Start the specified game.
     */
    public function start(StartGameRequest $request)
    {
        try {
            $game = $request->user()->games->last();
            $gameTurn = $this->gameService->startGame($game);

            // Reload game with relationships
            $game->load('gameTurns');

            return api_success([
                'game' => new GameResource($game),
                'game_turn' => new GameTurnResource($gameTurn),
            ], 'Game started successfully');
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 'GAME_START_ERROR', 400);
        }
    }

    /**
     * Change voting open status for the last game turn.
     */
    public function changeVotingOpen(ChangeVotingOpenRequest $request, Game $game)
    {
        try {
            $votingOpen = $request->validated()['voting_open'];
            $userId = $request->user()->id;

            $gameTurn = $this->gameService->changeVotingOpen($game, $votingOpen, $userId);

            // Load relationships
            $gameTurn->load('game');

            return api_success([
                'game_turn' => new GameTurnResource($gameTurn),
            ], 'Voting status updated successfully');
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 'VOTING_STATUS_ERROR', 400);
        }
    }

    /**
     * Change game turn (day or night).
     */
    public function addGameTurn(ChangeGameTurnRequest $request, Game $game)
    {
        try {
            $data = $request->validated();
            $userId = $request->user()->id;

            $gameTurn = $this->gameService->addGameTurn($game, $userId);

            // Load relationships
            $gameTurn->load('game');

            // Reload game with relationships
            $game->load('gameTurns');

            $typeLabel = $gameTurn->type->label();

            return api_success([
                'game' => new GameResource($game),
                'game_turn' => new GameTurnResource($gameTurn),
            ], "Game turn changed to {$typeLabel} successfully");
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 'GAME_TURN_CHANGE_ERROR', 400);
        }
    }

    /**
     * Store a game action (will or save).
     */
    public function storeAction(StoreGameActionRequest $request, Game $game)
    {
        try {

            $data = $request->validated();
            $userId = $request->user()->id;

            $action = $this->actionService->createGameAction($game, $data, $userId);

            // Load relationships
            $action->load(['game', 'gameTurn', 'player', 'targetPlayer']);

            return api_success([
                'action' => new ActionResource($action),
            ], 'Night Action created successfully', 201);
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 'ACTION_ERROR', 400);
        }
    }

    /**
     * Get action report for a specific game.
     *
     * Supports filtering by:
     * - game_turn_id: Filter actions by specific game turn
     * - type: Filter actions by type (kill, save)
     * - include_statistics: Include action statistics in response
     */
    public function getActionReport(GetActionReportRequest $request, Game $game)
    {
        $data = $request->validated();

        $action = $this->actionReportService->getActionReport($game, $data);

        if(!$action){
            return api_error('Action report not found', 'ACTION_REPORT_NOT_FOUND', 404);
        }

        $response = [
            'action' => new ActionReportResource($action),
        ];

        return api_success($response, 'Actions report retrieved successfully');
    }
}
