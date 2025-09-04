<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('genres')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\GenreApiController::class, 'index']);
    Route::get('/{genre}', [\App\Http\Controllers\Api\GenreApiController::class, 'show']);
});

Route::prefix('movies')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\MovieApiController::class, 'index']);
    Route::get('/{movie}', [\App\Http\Controllers\Api\MovieApiController::class, 'show']);
    Route::post('/', [\App\Http\Controllers\Api\MovieApiController::class, 'store']);
    Route::put('/{movie}', [\App\Http\Controllers\Api\MovieApiController::class, 'update']);
    Route::patch('/{movie}', [\App\Http\Controllers\Api\MovieApiController::class, 'update']);
    Route::delete('/{movie}', [\App\Http\Controllers\Api\MovieApiController::class, 'destroy']);
    Route::post('/{movie}/publish', [\App\Http\Controllers\Api\MovieApiController::class, 'publish']);
});
