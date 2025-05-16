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

        $season = Tournament::where('start_date', '2025-04-07')->first();

        if (!$season) {
            $this->error('Season 1 not found.');
            return self::FAILURE;
        }

        $periodStart = Carbon::create(2025, 4, 7, 0, 0, 0, 'UTC')->startOfDay();
        $periodEnd = Carbon::create(2025, 4, 21, 0, 0, 0, 'UTC')->endOfDay();

        $this->info("Degradation period: {$periodStart->toDateString()} to {$periodEnd->toDateString()} (UTC)");

        $query = Player::whereHas('participants', function ($q) use ($periodStart, $periodEnd) {
            $q->whereHas('game', function ($g) use ($periodStart, $periodEnd) {
                $g->where('ranked', true)
                    ->whereBetween('creation', [$periodStart->timestamp * 1000, $periodEnd->timestamp * 1000]);
            });
        });

        if ($this->argument('player_id')) {
            $query->where('id', $this->argument('player_id'));
        }

        $players = $query->get();

        foreach ($players as $player) {
            $activityDates = $player->participants()
                ->whereHas('game', function ($q) use ($periodStart, $periodEnd) {
                    $q->where('ranked', true)
                        ->whereBetween('creation', [$periodStart->timestamp * 1000, $periodEnd->timestamp * 1000]);
                })
                ->get()
                ->map(fn($p) => Carbon::createFromTimestampMs($p->game->creation, 'UTC')->toDateString())
                ->unique()
                ->sort();

            if ($activityDates->isEmpty()) {
                continue;
            }

            $firstGameDay = Carbon::parse($activityDates->first(), 'UTC')->startOfDay();
            $startedOnFirstDay = $firstGameDay->equalTo($periodStart);

            $inactiveDays = collect();
            for ($day = $firstGameDay->copy(); $day <= $periodEnd; $day->addDay()) {
                if (!$activityDates->contains($day->toDateString())) {
                    $inactiveDays->push($day->toDateString());
                }
            }

            $missedDays = $inactiveDays->count();

            if ($startedOnFirstDay) {
                $penaltyPoints = -30 * $missedDays;
            } else {
                if ($missedDays < 3) {
                    $penaltyPoints = -30 * $missedDays - 30; // extra -30 bij < 3 dagen gemist
                } else {
                    $penaltyPoints = -30 * $missedDays; // vanaf 3 dagen gewoon standaard
                }
            }

            // Alleen opslaan als er straf is
            if ($penaltyPoints !== 0) {
                PlayerStatCorrection::updateOrCreate([
                    'player_id' => $player->id,
                    'tournament_id' => $season->id,
                    'type' => 'elo',
                ], [
                    'value' => $penaltyPoints,
                    'note' => 'Degrade S1 – Based on official Origins leaderboard information',
                ]);
            }

            $this->info("Correction for {$player->name}: {$penaltyPoints} ELO ({$missedDays} missed day(s), started on {$activityDates->first()})");
            $this->line(" - {$player->name} played on: " . implode(', ', $activityDates->toArray()));
        }

        $this->info('All corrections have been applied.');
        return self::SUCCESS;
    }
}
