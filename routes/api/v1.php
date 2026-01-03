<?php

use App\Http\Controllers\V1\AuthController;
use App\Http\Controllers\V1\GameController;
use App\Http\Controllers\V1\ScenarioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Protected routes - require authentication
Route::middleware('auth:sanctum')->group(function () {

    // Game routes
    Route::prefix('games')->group(function () {
        Route::get('/', [GameController::class, 'index']);
        Route::get('/{id}', [GameController::class, 'show']);
    });

    // Scenario routes
    Route::prefix('scenarios')->group(function () {
        Route::get('/', [ScenarioController::class, 'index']);
        Route::get('/{id}', [ScenarioController::class, 'show']);
    });

});

