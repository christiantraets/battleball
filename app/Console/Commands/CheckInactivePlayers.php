<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Player;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CheckInactivePlayers extends Command
{
    protected $signature = 'players:check-inactive';
    protected $description = 'Check a sample of inactive players to see if they have become active again.';

    public function handle()
    {
        Player::where('lastAccessTime', '<', Carbon::now()->subDays(30))
            ->orWhereNull('lastAccessTime')
            ->inRandomOrder()
            ->take(10) // Check a limited number of players each run
            ->chunk(10, function ($players) {
                foreach ($players as $player) {
                    try {
                        $url = config('app.hotel_url')."/api/public/users?name={$player->name}";
                        $response = Http::get($url);

                        if ($response->successful()) {
                            $data = $response->json();
                            $player->update([
                                'lastAccessTime' => Carbon::parse($data['lastAccessTime'])->format('Y-m-d H:i:s') // Converteer naar MySQL formaat
                            ]);
                            Log::info("Player {$player->id} lastAccessTime updated.");
                        }
                    } catch (\Exception $e) {
                        Log::error("Failed to update lastAccessTime for player {$player->id}: {$e->getMessage()}");
                    }
                }
            });

        return 0;
    }
}
