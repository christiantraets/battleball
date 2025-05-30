<?php

use App\Jobs\FetchAllPlayersMatchDataJob;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

//Artisan::command('fetch:all-players-match-data', function () {
//    FetchAllPlayersMatchDataJob::dispatch();
//})->purpose('Fetch match data for all players')->everyThirtyMinutes();

Schedule::command('app:fetch-data')->everyFifteenMinutes()->withoutOverlapping();

Schedule::command('players:check-inactive')->everyFifteenMinutes();

//Schedule::command('pulse:check')->everyMinute();
