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

    public function toggleFilter()
    {
        $this->filterDisqualified = !$this->filterDisqualified;
    }

    public function render()
    {
        // Bouw de basis query om deelnemers op te halen
        $participantsQuery = Participant::with('player')
            ->select('participants.player_id', \DB::raw('SUM(gamescore) as total_score'))
            ->leftJoin('disqualifications', function ($join) {
                $join->on('participants.player_id', '=', 'disqualifications.player_id')
                    ->where('disqualifications.tournament_id', $this->tournamentId);
            })
            ->whereHas('game', function ($query) {
                $query->where('ranked', true);
            });

        // Filter gediskwalificeerde spelers uit als de filter actief is
        if ($this->filterDisqualified) {
            $participantsQuery->whereNull('disqualifications.player_id');
        }

        // Haal de top 40 deelnemers op
        $participants = $participantsQuery
            ->groupBy('participants.player_id')
            ->orderBy('total_score', 'desc')
            ->limit(40)
            ->get();

        return view('livewire.player-leaderboard', [
            'participants' => $participants,
        ]);
    }

}

