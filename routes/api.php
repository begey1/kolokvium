<?php

use App\Http\Controllers\Api\V1\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->name('api.v1.')
    ->group(function () {

        // Публічний перегляд дописів
        Route::apiResource('posts', PostController::class)
            ->only(['index', 'show']);

        // Захищені операції
        Route::middleware('auth:sanctum')->group(function () {
            Route::apiResource('posts', PostController::class)
                ->only(['store', 'update', 'destroy']);
        });

    });
