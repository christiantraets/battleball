<?php

use App\Jobs\FetchAllPlayersMatchDataJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('fetch:all-players-match-data', function () {
    FetchAllPlayersMatchDataJob::dispatch();
})->purpose('Fetch match data for all players')->everyFifteenMinutes();
