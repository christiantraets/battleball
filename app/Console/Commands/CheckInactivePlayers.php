<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Player;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CheckInactivePlayers extends Command
{
    protected $signature = 'players:check-inactive';
    protected $description = 'Check a sample of inactive players to see if they have become active again.';

    public function handle()
    {
        $players = Player::where('lastAccessTime', '<', Carbon::now()->subDays(30))
            ->orWhereNull('lastAccessTime')
            ->inRandomOrder()
            ->take(10) // Selecteer een beperkt aantal spelers
            ->get();

        foreach ($players as $player) {
            try {
                $url = config('app.hotel_url') . "/api/public/users?name={$player->name}";
                $response = Http::get($url);

                if ($response->successful()) {
                    $data = $response->json();
                    $player->update([
                        'lastAccessTime' => isset($data['lastAccessTime']) ? Carbon::parse($data['lastAccessTime'])->format('Y-m-d H:i:s') : null, // Converteer naar MySQL-formaat
                        'figureString' => $data['figureString'] ?? null,
                    ]);
                    Log::info("Player {$player->id} lastAccessTime and figureString updated.");
                }
            } catch (RequestException $e) {
                // Afvangen van specifieke HTTP-fouten
                if ($e->response && $e->response->status() === 429) {
                    Log::error("Rate limit reached for player {$player->id}. Stopping further processing.");
                    break; // Stop de loop bij rate limiting
                }

                Log::error("HTTP request failed for player {$player->id}: {$e->getMessage()}");
            } catch (\Exception $e) {
                // Andere onverwachte fouten loggen
                Log::error("Unexpected error for player {$player->id}: {$e->getMessage()}");
            }

            usleep(500000); // Wacht 0,5 seconde tussen elke request
        }
    }
}
