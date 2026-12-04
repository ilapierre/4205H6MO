<?php

use App\Http\Controllers\Api\ClassementController;
use App\Http\Controllers\Api\LivreController;
use App\Http\Controllers\Api\SessionTokenController;
use Illuminate\Support\Facades\Route;

Route::post('login', [SessionTokenController::class, 'store'])
    ->middleware('throttle:6,1');

Route::post('logout', [SessionTokenController::class, 'destroy'])
    ->middleware('auth:sanctum');

Route::get('classement', [ClassementController::class, 'index'])
    ->middleware('throttle:60,1');

Route::apiResource('livres', LivreController::class)
    ->names('api.livres')
    ->only(['index', 'show'])
    ->middleware('throttle:60,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::apiResource('livres', LivreController::class)
        ->names('api.livres')
        ->only(['store', 'update', 'destroy']);
});
