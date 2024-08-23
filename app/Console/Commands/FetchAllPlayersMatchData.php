<?php

namespace App\Console\Commands;

use App\Models\Player;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;

class FetchAllPlayersMatchData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-all-players-match-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch match data for all players';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $players = Player::all();
            $players->chunk(10)->each(function ($chunk) {
                $batch = Bus::batch([])->dispatch();

                foreach ($chunk as $player) {
                    $batch->add(new FetchPlayerMatchDataJob($player));
                }
            });
        } catch (\Exception $e) {
            Log::error("Failed to fetch match data for players: {$e->getMessage()}");
        }

        return 0;
    }
}
