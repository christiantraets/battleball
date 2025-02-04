<?php

namespace App\Console\Commands;

use App\Jobs\FetchMatchDataJob;
use App\Jobs\StoreMatchDataJob;
use App\Models\Game;
use App\Models\Player;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FetchData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        Player::whereNotNull('bouncerPlayerId')->where('lastAccessTime', '>=', Carbon::now()->subDays(30))->chunk(100, function ($players) {
            foreach ($players as $player) {
                try {
                    $this->fetchMatchData($player);
                } catch (\Exception $e) {
                    if ($e->response->status() === 429) {
                        Log::error("Rate limit reached. Stopping command.");
                        return false; // Stop de chunk loop
                    }
                    Log::error("Failed to dispatch FetchMatchDataJob for player {$player->id}: {$e->getMessage()}");
                }
            }
        });


//        Player::whereNotNull('bouncerPlayerId')->chunk(100, function ($players) {
//            foreach ($players as $player) {
//                try {
//                    $this->fetchMatchData($player);
//                } catch (\Exception $e) {
//                    if ($e->response->status() === 429) {
//                        Log::error("Rate limit reached. Stopping command.");
//                        return false; // Stop de chunk loop
//                    }
//                    Log::error("Failed to dispatch FetchMatchDataJob for player {$player->id}: {$e->getMessage()}");
//                }
//            }
//        });
    }

    private function fetchMatchData($player)
    {

        $offset = 0;
        $limit = 100;
        $hasMoreData = true;

        $maxAttempts = 3;
        $attemptCount = 0;

        $threehoursAgo = Carbon::now()->subHours(3)->toDateTimeString();
        $sixhoursAgo = Carbon::now()->subHours(6)->toDateTimeString();
        $eighthoursAgo = Carbon::now()->subHours(8)->toDateTimeString();
        $twelvehoursAgo = Carbon::now()->subHours(12)->toDateTimeString();
        $twetyfourhoursAgo = Carbon::now()->subHours(24)->toDateTimeString();
        $yesterday = Carbon::yesterday()->toDateTimeString();
        $twoDaysAgo = Carbon::now()->subDays(2)->toDateTimeString();
        $tenDaysAgo = Carbon::now()->subDays(10)->toDateTimeString();

        while ($hasMoreData && $attemptCount < $maxAttempts) {
            $url = config('app.hotel_url') . "/api/public/matches/v1/{$player->bouncerPlayerId}/ids?limit={$limit}&offset={$offset}&start_time={$twetyfourhoursAgo}";

            try {
                $response = Http::get($url);
            } catch (\Exception $e) {
                if ($e->response->status() === 429) {
                    Log::error("Rate limit reached for player {$player->bouncerPlayerId}. Stopping job.");
                    throw $e; // Gooit een uitzondering om het proces te stoppen
                }

                Log::error("Fetch: HTTP request failed for URL {$url}: {$e->getMessage()}");
                return;
            }

            if ($response->successful()) {
                $matchIds = $response->json();
                if (!empty($matchIds)) {
                    DB::transaction(function () use ($matchIds) {
                        foreach ($matchIds as $matchId) {
                            if (!Game::where('matchid', $matchId)->exists()) {
                                StoreMatchDataJob::dispatch($matchId);
                            } else {
                                Log::info("Fetch: Game with match ID {$matchId} already exists.");
                            }
                        }
                    });
                    $offset += $limit;
                    $hasMoreData = count($matchIds) === $limit;
                    $attemptCount = 0; // Reset pogingstellers wanneer er succesvolle resultaten zijn
                } else {
                    $hasMoreData = false;
                    Log::info("Fetch: No more match IDs found.");
                }
            } else {
                Log::warning("Fetch: Failed to fetch match IDs for player {$player->bouncerPlayerId}: {$response->body()}");
                $attemptCount++;
                if ($attemptCount >= $maxAttempts) {
                    Log::error("Fetch: Maximum attempts reached, stopping job.");
                    return;
                }
            }
            usleep(500000); // 0.5 second delay
        }

    }

}
