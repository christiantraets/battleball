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
    public $tournament;
    public $filterDisqualified = false;
    public bool $includeCorrections = true;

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
        // Als er een specifiek toernooi is opgegeven, haal het op
        if ($tournamentId) {
            $this->tournament = Tournament::find($tournamentId);
        }

        // Als er geen specifiek toernooi is, pak dan het meest recente
        if (!$this->tournament) {
            $this->tournament = Tournament::orderBy('start_date', 'desc')->first();
        }

        // Stel het toernooi-ID correct in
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

        // Bereken de juiste tijdsperiode
        $tournamentStartMs = Carbon::parse($this->tournament->start_date)->timestamp * 1000;
        $tournamentEndMs = $this->tournament->end_date
            ? Carbon::parse($this->tournament->end_date)->timestamp * 1000
            : now()->timestamp * 1000;

        // Controleer of dit het nieuwe seizoen is (met ELO-systeem)
        $isNewSeason = $this->tournament->start_date >= '2025-03-21';

        // Haal het totaal aantal unieke spelers op voor dit toernooi
        $totalPlayers = Participant::whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
            $query->where('ranked', true)
                ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
        })->distinct('player_id')->count();

        // Haal de spelers op voor het geselecteerde toernooi
        if ($isNewSeason) {
            // Gebruik het nieuwe ELO-systeem voor ranked games
            $participantsQuery = Participant::with('player')
                ->select('player_id',
                    DB::raw('1000 + SUM(participants.ratingadjustment) as total_score'),
                    DB::raw('COUNT(*) as total_games'))
                ->whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                    $query->where('ranked', true)
                        ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
                });
        } else {
            // Gebruik het oude gamescore-systeem voor ranked games
            $participantsQuery = Participant::with('player')
                ->select('player_id',
                    DB::raw('SUM(gamescore) as total_score'),
                    DB::raw('COUNT(*) as total_games'))
                ->whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                    $query->where('ranked', true)
                        ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
                });
        }

        // Filter gediskwalificeerde spelers als de optie is aangevinkt
        if ($this->filterDisqualified) {
            $participantsQuery->whereDoesntHave('player.disqualifications', function ($query) {
                $query->where('tournament_id', $this->tournamentId);
            });
        }

        // Haal de deelnemers op
        $participants = $participantsQuery
            ->groupBy('player_id')
            ->orderBy('total_score', 'desc')
            ->limit(202)
            ->get()
            ->map(function ($participant) use ($isNewSeason) {
                if ($isNewSeason) {
                    // Voeg handmatige ELO-correctie toe als aanwezig
                    $correction = $participant->player->statCorrections()
                        ->where('tournament_id', $this->tournamentId)
                        ->where('type', 'elo')
                        ->sum('value');

                    if ($this->includeCorrections) {
                        $participant->total_score += $correction;
                    }
                }

                return $participant;
            })
            ->sortByDesc('total_score')
            ->values();

        return view('livewire.player-leaderboard', [
            'participants' => $participants,
            'tournament' => $this->tournament,
            'filter_disqualified' => $this->filterDisqualified,
            'is_new_season' => $isNewSeason,
            'total_players' => $totalPlayers,
        ]);
    }
}

