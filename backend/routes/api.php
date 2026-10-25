<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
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

    Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user(),
            'meta' => null,
            'error' => null,
        ]);
    });
});
