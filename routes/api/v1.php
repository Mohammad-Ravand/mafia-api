<?php

use App\Http\Controllers\V1\GameController;
use App\Http\Controllers\V1\PlayerController;
use App\Http\Controllers\V1\ScenarioController;
use App\Http\Controllers\V1\UsersController;
use App\Http\Controllers\V1\VoteController;
use Illuminate\Support\Facades\Route;

// Protected routes - require authentication
Route::middleware('auth:sanctum')->group(function () {

    // Game routes
    Route::prefix('games')->group(function () {
        Route::get('/', [GameController::class, 'index']);
        Route::post('/', [GameController::class, 'store']);
        Route::get('/{id}', [GameController::class, 'show']);
        Route::put('/{id}', [GameController::class, 'update']);
        Route::delete('/{id}', [GameController::class, 'destroy']);
        Route::post('/{game}/auto-role-assign', [PlayerController::class, 'autoRoleAssigning']);

        Route::post('/start',[GameController::class, 'start']);
        Route::post('/{game}/change-voting-open', [GameController::class, 'changeVotingOpen']);
        Route::post('/{game}/add-game-turn', [GameController::class, 'addGameTurn']);
        Route::post('/{game}/night-action', [GameController::class, 'storeAction']);
        Route::get('/{game}/actions-report', [GameController::class, 'getActionReport']);
        Route::prefix('{game}/players')->group(function () {
            Route::get('/', [PlayerController::class, 'index']);
            Route::get('{player}', [PlayerController::class, 'show']);
            Route::put('{player}', [PlayerController::class, 'update']);
        });

        Route::prefix('/{game}/voutes')->group(function(){
            Route::post('/',[VoteController::class,'store']);
            Route::get('/report',[VoteController::class,'report']);
        });

        // Player routes
        Route::prefix('players')->group(function () {
            Route::post('/', [PlayerController::class, 'store']);
            Route::delete('/{id}', [PlayerController::class, 'destroy']);
        });
    });





    // Scenario routes
    Route::prefix('scenarios')->group(function () {
        Route::get('/', [ScenarioController::class, 'index']);
        Route::get('/{id}', [ScenarioController::class, 'show']);
    });

    Route::prefix('users')->group(function(){
        Route::get('/',[UsersController::class,'index']);
        Route::get('/active-games',[UsersController::class,'activeGames']);
        Route::post('/request-to-join',[UsersController::class,'requestToJoin']);
        Route::post('/accept-join-to-game',[UsersController::class,'acceptJoinToGame']);
    });

});

