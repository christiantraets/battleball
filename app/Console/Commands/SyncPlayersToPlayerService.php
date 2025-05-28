<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Player;

class SyncPlayersToPlayerService extends Command
{
    protected $signature = 'players:sync';
    protected $description = 'Sync all existing players and badges to the central player-service';

    public function handle(): int
    {
        $this->info('🔄 Starting player sync...');

        $players = Player::with('badges')->whereNotNull('habboId')->get();
        $hotel = config('app.hotel');

        $bar = $this->output->createProgressBar($players->count());
        $bar->start();

        foreach ($players as $player) {
            // 1. Sync player
            try {
                $this->habbobaseRequest()->post('/players/push', [
                    'habboId' => $player->habboId,
                    'name' => $player->name,
                    'hotel' => $hotel,
                    'source' => 'battleball',
                ]);
            } catch (\Throwable $e) {
                Log::warning("Player sync failed for {$player->name} ({$player->habboId}): {$e->getMessage()}");
                $this->warn("⚠️ Player failed: {$player->name} - {$e->getMessage()}");
            }

            // 2. Sync player badges
            foreach ($player->badges as $badge) {
                try {
                    $this->habbobaseRequest()->post("/players/{$player->habboId}/badges", [
                        'badge_code' => $badge->code,
                        'badge_name' => $badge->name,
                        'badge_description' => $badge->description,
                    ]);
                } catch (\Throwable $e) {
                    Log::warning("Badge sync failed for {$player->name} ({$player->habboId}): {$badge->code} - {$e->getMessage()}");
                    $this->warn("⚠️ Badge failed: {$player->name} ({$badge->code}) - {$e->getMessage()}");
                }
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('✅ Sync completed.');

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
