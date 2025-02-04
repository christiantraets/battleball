<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Participant;
use App\Models\Tournament;
use Carbon\Carbon;
use DB;

class PlayerLeaderboard extends Component
{
    public $tournamentId;
    public $filterDisqualified = false;
    public $tournament; // Extra variabele om het toernooi object bij te houden

    public function placeholder()
    {
        return <<<'HTML'
        <div class="loading-overlay-active">
            <img src="assets/images/progress_habbos.gif" alt="Loading" style="width: 100px;">
        </div>
        HTML;
    }

    public function mount($tournamentId = null)
    {
        // Stap 1: Check of een specifiek toernooi is opgegeven via de URL
        if ($tournamentId) {
            $this->tournament = Tournament::find($tournamentId);
        }

        // Stap 2: Als geen toernooi is opgegeven, pak het meest recente toernooi
        if (!$this->tournament) {
            $this->tournament = Tournament::orderBy('start_date', 'desc')->first();
        }

        // Stap 3: Zet het juiste toernooi ID in de component
        $this->tournamentId = $this->tournament->id ?? null;
    }

    public function toggleFilter()
    {
        $this->filterDisqualified = !$this->filterDisqualified;
    }

    public function render()
    {
        if (!$this->tournamentId) {
            return view('livewire.player-leaderboard', ['participants' => collect()]);
        }

        // Stap 4: Zet start_date en end_date om naar timestamps in milliseconden
        $tournamentStartMs = Carbon::parse($this->tournament->start_date)->timestamp * 1000;
        $tournamentEndMs = $this->tournament->end_date
            ? Carbon::parse($this->tournament->end_date)->timestamp * 1000
            : now()->timestamp * 1000;

        // Stap 5: Haal de spelers op voor het geselecteerde toernooi
        $participantsQuery = Participant::with('player')
            ->select('player_id', DB::raw('SUM(gamescore) as total_score'))
            ->whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                $query->where('ranked', true)
                    ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
            });

        // Stap 6: Filtering op gediskwalificeerde spelers
        if ($this->filterDisqualified) {
            $participantsQuery->whereDoesntHave('player.disqualifications', function ($query) {
                $query->where('tournament_id', $this->tournamentId);
            });
        }

        // Stap 7: Haal de Top 40 op
        $participants = $participantsQuery->groupBy('player_id')
            ->orderBy('total_score', 'desc')
            ->limit(40)
            ->get();

        return view('livewire.player-leaderboard', [
            'participants' => $participants,
            'tournament' => $this->tournament,
        ]);
    }
}

