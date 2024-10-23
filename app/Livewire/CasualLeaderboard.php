<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Participant;
use Carbon\Carbon;
use DB;

class CasualLeaderboard extends Component
{
    public $filterPeriod = 'all-time'; // Standaardwaarde is "All-Time"

    public function placeholder()
    {
        return <<<'HTML'
        <div class="loading-overlay-active">
            <img src="assets/images/progress_habbos.gif" alt="Loading" style="width: 100px;">
        </div>
        HTML;
    }

    public function render()
    {
        // Start met het bouwen van de query
        $participantsQuery = Participant::with(['player'])
            ->select('player_id', DB::raw('SUM(participants.gamescore) as total_score'))
            ->join('games', 'participants.game_id', '=', 'games.id')
            ->where('games.ranked', false); // Filter op casual games

        // Filter op basis van de geselecteerde periode
        if ($this->filterPeriod == 'this-month') {
            $participantsQuery->whereBetween('games.created_at', [
                Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()
            ]);
        } elseif ($this->filterPeriod == 'last-month') {
            $participantsQuery->whereBetween('games.created_at', [
                Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()
            ]);
        } elseif ($this->filterPeriod == 'this-week') {
            $participantsQuery->whereBetween('games.created_at', [
                Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()
            ]);
        } elseif ($this->filterPeriod == 'today') {
            $participantsQuery->whereDate('games.created_at', Carbon::today());
        }

        // Voer de query uit om de deelnemers op te halen
        $participants = $participantsQuery
            ->groupBy('player_id')
            ->orderBy('total_score', 'desc')
            ->limit(40)
            ->get();

        return view('livewire.casual-leaderboard', [
            'participants' => $participants,
        ]);
    }

    // Methode om het filter bij te werken
    public function setFilter($filter)
    {
        $this->filterPeriod = $filter;
    }
}
