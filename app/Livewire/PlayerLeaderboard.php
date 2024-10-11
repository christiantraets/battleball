<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Participant;
use App\Models\Tournament;

class PlayerLeaderboard extends Component
{
    public $tournamentId;
    public $filterDisqualified = false;

    public function mount($tournamentId = null)
    {
        $this->tournamentId = $tournamentId;

        // Als er geen specifiek toernooi wordt meegegeven, haal dan het meest recente toernooi op
        if ($this->tournamentId === null) {
            $tournament = Tournament::orderBy('start_date', 'desc')->first();
            $this->tournamentId = $tournament->id ?? null;
        }
    }

    public function placeholder()
    {
        return <<<'HTML'
        <div class="loading-overlay-active">
            <img src="assets/images/progress_habbos.gif" alt="Loading" style="width: 100px;">
        </div>
        HTML;
    }

    public function toggleFilter()
    {
        $this->filterDisqualified = !$this->filterDisqualified;
    }

    public function render()
    {
        // Haal de spelers op voor het geselecteerde toernooi
        $participantsQuery = Participant::with('player')
            ->select('player_id', \DB::raw('SUM(gamescore) as total_score'))
            ->whereHas('game', function ($query) {
                $query->where('ranked', true);
            });

        // Als het filter voor gediskwalificeerde spelers is ingeschakeld
        if ($this->filterDisqualified) {
            $participantsQuery->whereDoesntHave('player.disqualifications', function ($query) {
                $query->where('tournament_id', $this->tournamentId);
            });
        }

        $participants = $participantsQuery->groupBy('player_id')
            ->orderBy('total_score', 'desc')
            ->limit(40)
            ->get();

        return view('livewire.player-leaderboard', [
            'participants' => $participants,
        ]);
    }
}

