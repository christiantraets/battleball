<?php

namespace App\Livewire;

use App\Models\PlayerStatCorrection;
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

        $tournamentStartMs = Carbon::parse($this->tournament->start_date)->timestamp * 1000;
        $tournamentEndMs = $this->tournament->end_date
            ? Carbon::parse($this->tournament->end_date)->timestamp * 1000
            : now()->timestamp * 1000;

        $isNewSeason = $this->tournament->start_date >= '2025-03-21';

        $totalPlayers = Participant::whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
            $query->where('ranked', true)
                ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
        })->distinct('player_id')->count();

        if ($isNewSeason) {
            $participantsQuery = Participant::with('player')
                ->select('player_id',
                    DB::raw('SUM(participants.ratingadjustment) as base_adjustment'),
                    DB::raw('COUNT(*) as total_games'))
                ->whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                    $query->where('ranked', true)
                        ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
                });
        } else {
            $participantsQuery = Participant::with('player')
                ->select('player_id',
                    DB::raw('SUM(gamescore) as total_score'),
                    DB::raw('COUNT(*) as total_games'))
                ->whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                    $query->where('ranked', true)
                        ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
                });
        }

        if ($this->filterDisqualified) {
            $participantsQuery->whereDoesntHave('player.disqualifications', function ($query) {
                $query->where('tournament_id', $this->tournamentId);
            });
        }

        $participants = $participantsQuery
            ->groupBy('player_id')
            ->get();

        $corrections = collect();

        if ($isNewSeason && $this->includeCorrections) {
            $corrections = PlayerStatCorrection::query()
                ->select('player_id', DB::raw('SUM(value) as total_correction'))
                ->where('tournament_id', $this->tournamentId)
                ->where('type', 'elo')
                ->groupBy('player_id')
                ->pluck('total_correction', 'player_id');
        }

        $participants = $participants
            ->map(function ($participant) use ($isNewSeason, $corrections) {
                if ($isNewSeason) {
                    $base = 1000 + ($participant->base_adjustment ?? 0);
                    $correction = $corrections->get($participant->player_id, 0);

                    $participant->total_score = $base + $correction;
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
            'has_disqualified' => Participant::whereHas('player.disqualifications', function ($q) {
                $q->where('tournament_id', $this->tournamentId);
            })->exists(),
            'has_corrections' => PlayerStatCorrection::where('tournament_id', $this->tournamentId)
                ->where('type', 'elo')
                ->exists(),

        ]);
    }
}
