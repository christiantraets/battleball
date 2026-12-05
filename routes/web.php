<?php

use App\Http\Controllers\BadgeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\Internal\BattleballPlayerController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\PlayerSearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ParticipantController::class, 'top5']);

Route::get('/api/internal/rewind/{year}/{hotel}/{uniqueId}', [BattleballPlayerController::class, 'rewind'])
    ->where('year', '[0-9]{4}')
    ->whereIn('hotel', ['com', 'br', 'es'])
    ->name('internal.rewind.battleball');

Route::get('/api/internal/player/{hotel}/{name}/{section}', [BattleballPlayerController::class, 'show'])
    ->whereIn('hotel', ['com', 'br', 'es'])
    ->where('name', '[^/]+')
    ->where('section', 'battleball')
    ->name('internal.player.battleball');

// Route voor specifieke toernooien
Route::get('/leaderboard/casual', [LeaderboardController::class, 'top40Casual'])->name('leaderboard.casual');
Route::get('/leaderboard/{tournamentId?}', [LeaderboardController::class, 'top40'])->name('leaderboard.top40');
Route::get('/leaderboard', [LeaderboardController::class, 'top40'])->name('leaderboard.latest');
Route::get('/leaderboards', [LeaderboardController::class, 'index'])->name('leaderboard.index');

//Route::resource('matches', GameController::class)->only(['index', 'show']);
Route::get('/matches', [GameController::class, 'index'])->name('matches.index');
Route::get('/match/{match}', [GameController::class, 'show'])->name('matches.show');

Route::post('/player', [PlayerController::class, 'store'])->name('player.store');
Route::post('/player/refresh', [PlayerController::class, 'refreshData'])->name('player.refresh');
Route::get('/player/{name}', [PlayerController::class, 'show'])->name('player.show');
Route::get('/player/{name}/stats', [PlayerController::class, 'statistics'])->name('player.stats');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/news/category/{category}', [NewsController::class, 'category'])->name('news.category');

Route::resource('events', EventController::class)->only(['index', 'show', 'create', 'store']);

Route::get('/arenas', [PageController::class, 'maps']);
Route::get('/arena/{map}', [GameController::class, 'show_by_map'])->name('matches.map');

Route::get('/how-to-play', [PageController::class, 'howToPlay']);
Route::get('/about', [PageController::class, 'about']);

Route::get('/badges', [BadgeController::class, 'index'])->name('badges.index');
Route::get('/badges/{code}', [BadgeController::class, 'show'])->name('badges.show');

Route::get('/habbo-info', [PlayerSearchController::class, 'form'])->name('player.search.form');
Route::post('/habbo-info', [PlayerSearchController::class, 'handle'])
    ->middleware('throttle:5,1') // max 5 per minuut per IP
    ->name('player.search.handle');

Route::get('/servertime', [PageController::class, 'serverTime'])->name('servertime');

Route::get('discord', function () {
    return redirect('https://discord.gg/ZV7Ebk9BqZ');
})->name('discord');

Route::get('/{slug}', [PageController::class, 'show']);
