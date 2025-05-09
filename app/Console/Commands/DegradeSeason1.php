<?php

namespace App\Console\Commands;

use App\Models\Player;
use App\Models\PlayerStatCorrection;
use App\Models\Tournament;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DegradeSeason1 extends Command
{
    protected $signature = 'degrade:season1 {player_id?}';
    protected $description = 'Apply ELO degradation for Season 1 (April 7 – April 21) based on inactivity';

    public function handle(): int
    {
        // Haal het toernooi op voor seizoen 1
        $season = Tournament::where('start_date', '2025-04-07')->first();

        if (!$season) {
            $this->error('Season 1 not found.');
            return self::FAILURE;
        }

        $start = Carbon::create(2025, 4, 7)->startOfDay();
        $end = Carbon::create(2025, 4, 21)->endOfDay();

        $query = Player::whereHas('participants', function ($q) use ($start, $end) {
            $q->whereHas('game', function ($g) use ($start, $end) {
                $g->where('ranked', true)
                    ->whereBetween('creation', [$start->timestamp * 1000, $end->timestamp * 1000]);
            });
        });

        // Alleen specifieke speler als opgegeven
        if ($this->argument('player_id')) {
            $query->where('id', $this->argument('player_id'));
        }

        $players = $query->get();

        foreach ($players as $player) {
            // Haal alle dagen waarop de speler ranked heeft gespeeld
            $activityDates = $player->participants()
                ->whereHas('game', function ($q) use ($start, $end) {
                    $q->where('ranked', true)
                        ->whereBetween('creation', [$start->timestamp * 1000, $end->timestamp * 1000]);
                })
                ->get()
                ->map(function ($participant) {
                    return Carbon::createFromTimestampMs($participant->game->creation)->toDateString();
                })->unique();

            $inactiveDays = collect();
            for ($date = $start->copy(); $date <= $end; $date->addDay()) {
                if (!$activityDates->contains($date->toDateString())) {
                    $inactiveDays->push($date->toDateString());
                }
            }

            $penaltyPoints = $inactiveDays->count() * 30;

            // Maak correctie aan
            PlayerStatCorrection::updateOrCreate([
                'player_id' => $player->id,
                'tournament_id' => $season->id,
                'type' => 'elo',
            ], [
                'value' => -$penaltyPoints,
            ]);

            $this->info("Correction for Player {$player->name}: -{$penaltyPoints} ELO");
        }

        $this->info('Corrections completed.');
        return self::SUCCESS;
    }
}
