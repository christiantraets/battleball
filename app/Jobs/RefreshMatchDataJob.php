<?php

namespace App\Jobs;

use App\Models\Game;
use App\Models\Player;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RefreshMatchDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, \Illuminate\Bus\Queueable, SerializesModels;

    protected Player $player;

    /**
     * Create a new job instance.
     */
    public function __construct($player)
    {
        $this->player = $player;
    }

    /**
     * Execute the job.
     */
    public function handle()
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

        while ($hasMoreData && $attemptCount < $maxAttempts) {
            $url = config('app.hotel_url')."/api/public/matches/v1/{$this->player->bouncerPlayerId}/ids?limit={$limit}&offset={$offset}";

            try {
                $response = Http::get($url);
            } catch (\Exception $e) {
                if ($e->response->status() === 429) {
                    Log::error("Rate limit reached. Stopping command.");
                    return false; // Stop de chunk loop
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
                    $this->delete();
                }
            } else {
                Log::warning("Fetch: Failed to fetch match IDs for player {$this->player->bouncerPlayerId}: {$response->body()}");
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
