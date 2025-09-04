<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('genres', \App\Http\Controllers\Web\GenreController::class)->except(['show']);
Route::resource('movies', \App\Http\Controllers\Web\MovieController::class)->except(['show']);

Route::post('movies/{movie}/publish', [\App\Http\Controllers\Web\MovieController::class, 'publish'])
    ->name('movies.publish');
Route::post('movies/{movie}/on-publish', [\App\Http\Controllers\Web\MovieController::class, 'onPublish'])
    ->name('movies.onPublish');
