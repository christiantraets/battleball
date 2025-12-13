<?php

namespace App\Console\Commands;

use App\Models\Hotel;
use App\Models\Player;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Carbon;

class SyncPlayersFromHabbobase extends Command
{
    protected $signature = 'players:pull';
    protected $description = 'Sync player data from the central Habbobase service';

    public function handle(): int
    {
        $this->info('⬇️ Importing all players from Habbobase...');

        $hotel = config('app.hotel'); // bijv. 'com', 'es' of 'br'
        $page = 1;
        $imported = 0;

        while (true) {
            $response = $this->habbobaseRequest()->get('/players/all', [
                'page' => $page,
                'hotel' => $hotel,
            ]);

            if (!$response->ok()) {
                $this->error("❌ API request failed on page {$page}");
                break;
            }

            $players = $response->json('data');

            if (empty($players)) break;

            foreach ($players as $data) {
                Player::updateOrCreate(
                    ['habboId' => $data['habboId']],
                    [
                        'name' => $data['name'],
                        'figureString' => $data['figureString'],
                        'motto' => $data['motto'],
                        'lastAccessTime' => $data['lastAccessTime'] ? Carbon::parse($data['lastAccessTime']) : null,
                        'memberSince' => $data['memberSince'] ? Carbon::parse($data['memberSince']) : null,
                        'selected_badge_code' => $data['selected_badge_code'] ?? null,
                        'bouncerPlayerId' => $data['bouncerPlayerId'] ?? null,
                        'hotel_id' => Hotel::where('name', $hotel)->first()->id,
                    ]
                );

                $imported++;
            }

            $this->info("✅ Page {$page} processed...");
            $page++;
        }

        $this->info("🎉 Import complete! Total imported/updated: {$imported}");

        return Command::SUCCESS;
    }

    private function habbobaseRequest(): \Illuminate\Http\Client\PendingRequest
    {
        return Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.habbobase.token'),
        ])
            ->baseUrl(config('services.habbobase.url'));
    }
}
