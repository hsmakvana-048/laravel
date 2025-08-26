<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

Route::get('/', function () {
    return view('Home');
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/bird', function () {
    return view('bird');   // game page
});

Route::post('/save-score', [GameController::class, 'saveScore']);
Route::get('/leaderboard', [GameController::class, 'leaderboard']);
