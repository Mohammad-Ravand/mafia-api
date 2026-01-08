<?php

use App\Http\Controllers\V1\GameController;
use App\Http\Controllers\V1\PlayerController;
use App\Http\Controllers\V1\ScenarioController;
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
    });

    // Player routes
    Route::prefix('players')->group(function () {
        Route::get('/', [PlayerController::class, 'index']);
        Route::post('/', [PlayerController::class, 'store']);
        Route::get('/{id}', [PlayerController::class, 'show']);
        Route::put('/{id}', [PlayerController::class, 'update']);
        Route::delete('/{id}', [PlayerController::class, 'destroy']);
    });

    // Scenario routes
    Route::prefix('scenarios')->group(function () {
        Route::get('/', [ScenarioController::class, 'index']);
        Route::get('/{id}', [ScenarioController::class, 'show']);
    });

});

