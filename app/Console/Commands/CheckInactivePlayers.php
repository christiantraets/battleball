<?php

namespace App\Console\Commands;

use App\Models\Badge;
use App\Models\Player;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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
                $url = config('app.hotel_url')."/api/public/users?name={$player->name}";
                $response = Http::get($url);

                if ($response->successful() && $response->json()) {
                    $data = $response->json();
                    // Update last access info + profielgegevens
                    $player->update([
                        'lastAccessTime' => isset($data['lastAccessTime']) ? Carbon::parse($data['lastAccessTime'])->format('Y-m-d H:i:s') : null,
                        'figureString' => $data['figureString'] ?? null,
                        'motto' => $data['motto'] ?? null,
                        'selected_badge_code' => $data['selectedBadges'][0]['code'] ?? null,
                        'profile_fetched_at' => now(),
                    ]);

                    // Verwerk badge
                    $this->syncBadgeHistory($player, $data);
                    Log::info("Player {$player->id} lastAccessTime and Playerinfo updated.");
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

    private function syncBadgeHistory(Player $player, array $playerData): void
    {
        if (! isset($playerData['selectedBadges']) || ! is_array($playerData['selectedBadges'])) {
            Log::info("Missing or invalid 'selectedBadges' structure for player {$player->name} (Inactive)");

            return;
        }

        if (empty($playerData['selectedBadges'])) {
            Log::info("Player {$player->name} has no selected badges (Inactive)");

            return;
        }

        $badgeData = $playerData['selectedBadges'][0];

        if (! is_array($badgeData) || ! isset($badgeData['code'])) {
            Log::info("Invalid badge format in 'selectedBadges' for player {$player->name} (Inactive)");

            return;
        }

        $code = $badgeData['code'];
        $name = $badgeData['name'] ?? null;
        $description = $badgeData['description'] ?? null;

        Badge::updateOrCreate(
            ['code' => $code],
            ['name' => $name, 'description' => $description]
        );

        if (! $player->badges()->where('badge_code', $code)->exists()) {
            $player->badges()->attach($code);
            Log::info("Badge {$code} attached to player {$player->name} (Inactive)");
        }
    }
}
