<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PlayerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ParticipantController::class, 'top5']);

Route::get('/leaderboard', [ParticipantController::class, 'top40']);

Route::resource('matches', GameController::class)->only(['index', 'show']);

Route::post('/player', [PlayerController::class, 'store'])->name('player.store');
Route::get('/player/{name}', [PlayerController::class, 'show'])->name('player.show');

Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');


Route::get('/{slug}', [PageController::class, 'show']);
