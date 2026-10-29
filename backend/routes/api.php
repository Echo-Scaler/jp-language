<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public Health & System Check
    Route::get('/health', function () {
        return response()->json([
            'success' => true,
            'data' => [
                'app' => 'Japanese Learning App API',
                'version' => 'v1',
                'status' => 'healthy',
                'environment' => config('app.env'),
            ],
            'meta' => [
                'timestamp' => now()->toIso8601String(),
            ],
            'error' => null,
        ]);
    });

    // Public Authentication Endpoints
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
    });

    // Authenticated Endpoints (Bearer Token required)
    Route::middleware('auth:sanctum')->group(function () {
        // Auth management
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::delete('/auth/delete-account', [AuthController::class, 'deleteAccount']);

        // Profile & Learning preferences
        Route::get('/profile', [ProfileController::class, 'show']);
        Route::put('/profile', [ProfileController::class, 'update']);
        Route::delete('/profile', [AuthController::class, 'deleteAccount']);

        // User identity legacy check
        Route::get('/user', function (Request $request) {
            return response()->json([
                'success' => true,
                'data' => $request->user(),
                'meta' => null,
                'error' => null,
            ]);
        });
    });
});
