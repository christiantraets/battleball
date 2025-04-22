<?php

namespace App\Livewire;

use App\Models\Player;
use App\Models\Tournament;
use Livewire\Component;

class PlayerStatistics extends Component
{
    public Player $player;

    public string $selectedTournamentId;
    public array $rankedStats = [];
    public $tournaments; // ← deze miste nog

    public function mount(Player $player)
    {
        $this->player = $player;

        // Haal alle toernooien op
        $this->tournaments = Tournament::orderByDesc('start_date')->get();

        // Selecteer het nieuwste toernooi
        $this->selectedTournamentId = $this->tournaments->first()?->id ?? '';

        // Laad direct de bijbehorende stats
        $this->rankedStats = $this->getRankedStats();
    }

    public function updated(string $property)
    {
        if ($property === 'selectedTournamentId') {
            $this->rankedStats = $this->getRankedStats();
        }
    }

    public function getRankedStats(): array
    {
        $tournament = Tournament::find($this->selectedTournamentId);

        if (!$tournament) {
            return [];
        }

        $stats = $this->player->getRankedStatisticsForTournament($tournament);
        $stats['frequently_played_with'] = $this->player->getFrequentlyPlayedWithInTournament($tournament);

        return $stats;
    }


    public function render()
    {
        return view('livewire.player-statistics', [
            'tournaments' => Tournament::orderByDesc('start_date')->get(),
            'rankedStats' => $this->rankedStats,

            // General stats (zoals in originele Blade)
            'totalGames' => $this->player->total_games,
            'totalScore' => $this->player->total_gamescore,
            'averageScore' => $this->player->average_score,
            'totalDuration' => $this->player->total_duration,
            'highestScore' => $this->player->highest_score,
            'lowestScore' => $this->player->lowest_score,
            'totalWins' => $this->player->wins,
            'totalWinratio' => $this->player->winratio,
            'totalTilesLocked' => $this->player->total_tiles_locked,
            'totalTilesStolen' => $this->player->total_tiles_stolen,
            'totalTilesColoured' => $this->player->total_tiles_coloured,
        ]);
    }

}

