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
    protected $description = 'Apply ELO degradation for Season 1 (April 7 – April 21) based on inactivity starting from each player\'s first ranked match.';

    public function handle(): int
    {
        // Seizoen ophalen
        $season = Tournament::where('start_date', '2025-04-07')->first();

        if (!$season) {
            $this->error('Season 1 not found.');
            return self::FAILURE;
        }

        $periodStart = Carbon::create(2025, 4, 7)->startOfDay();
        $periodEnd = Carbon::create(2025, 4, 21)->endOfDay();

        // Query voor spelers die ranked hebben gespeeld in deze periode
        $query = Player::whereHas('participants', function ($q) use ($periodStart, $periodEnd) {
            $q->whereHas('game', function ($g) use ($periodStart, $periodEnd) {
                $g->where('ranked', true)
                    ->whereBetween('creation', [$periodStart->timestamp * 1000, $periodEnd->timestamp * 1000]);
            });
        });

        // Optioneel filter op één speler
        if ($this->argument('player_id')) {
            $query->where('id', $this->argument('player_id'));
        }

        $players = $query->get();

        foreach ($players as $player) {
            // Haal alle unieke speeldagen van de speler
            $activityDates = $player->participants()
                ->whereHas('game', function ($q) use ($periodStart, $periodEnd) {
                    $q->where('ranked', true)
                        ->whereBetween('creation', [$periodStart->timestamp * 1000, $periodEnd->timestamp * 1000]);
                })
                ->get()
                ->map(fn($p) => Carbon::createFromTimestampMs($p->game->creation)->toDateString())
                ->unique()
                ->sort();

            if ($activityDates->isEmpty()) {
                continue;
            }

            // Bepaal vanaf welke dag we moeten gaan tellen
            $startFrom = Carbon::parse($activityDates->first())->startOfDay();
            $inactiveDays = collect();

            for ($day = $startFrom->copy(); $day <= $periodEnd; $day->addDay()) {
                if (!$activityDates->contains($day->toDateString())) {
                    $inactiveDays->push($day->toDateString());
                }
            }

            $missedDays = $inactiveDays->count();

            if ($missedDays === 0) {
                $penaltyPoints = -30; // standaard 1x straf, zelfs als niets gemist
            } elseif ($missedDays === 1) {
                $penaltyPoints = -60; // 1 gemist + standaard straf
            } else {
                $penaltyPoints = -30 * $missedDays; // normale berekening vanaf 2 gemiste dagen
            }

            PlayerStatCorrection::updateOrCreate([
                'player_id' => $player->id,
                'tournament_id' => $season->id,
                'type' => 'elo',
            ], [
                'value' => $penaltyPoints,
            ]);

            $this->info("Correction for {$player->name}: -{$penaltyPoints} ELO ({$inactiveDays->count()} days)");
        }

        $this->info('All corrections have been applied.');
        return self::SUCCESS;
    }
}
