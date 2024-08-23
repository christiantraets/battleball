<?php

namespace App\Jobs;

use App\Models\Player;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class FetchAllPlayersMatchDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        //
    }

    public function handle()
    {

        Player::whereNotNull('bouncerPlayerId')->chunk(100, function ($players) {
            foreach ($players as $player) {
                try {
                    FetchMatchDataJob::dispatch($player);
                } catch (\Exception $e) {
                    Log::error("Failed to dispatch FetchMatchDataJob for player {$player->id}: {$e->getMessage()}");
                }
            }
        });

    }
}
