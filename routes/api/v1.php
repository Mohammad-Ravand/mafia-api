<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\GameController;
use App\Http\Controllers\Api\V1\ScenarioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Auth routes (public)
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes - require authentication
Route::middleware('auth:sanctum')->group(function () {

    // Auth routes (authenticated)
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', function (Request $request) {
            return api_success([
                'user' => [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                ],
            ]);
        });
    });

    // Game routes
    Route::prefix('games')->group(function () {
        Route::get('/', [GameController::class, 'index']);
        Route::post('/', [GameController::class, 'store']);
        Route::get('/{id}', [GameController::class, 'show']);
        Route::put('/{id}', [GameController::class, 'update']);
        Route::patch('/{id}', [GameController::class, 'update']);
        Route::delete('/{id}', [GameController::class, 'destroy']);
    });

    // Scenario routes
    Route::prefix('scenarios')->group(function () {
        Route::get('/', [ScenarioController::class, 'index']);
        Route::post('/', [ScenarioController::class, 'store']);
        Route::get('/{id}', [ScenarioController::class, 'show']);
        Route::put('/{id}', [ScenarioController::class, 'update']);
        Route::patch('/{id}', [ScenarioController::class, 'update']);
        Route::delete('/{id}', [ScenarioController::class, 'destroy']);
    });
});

