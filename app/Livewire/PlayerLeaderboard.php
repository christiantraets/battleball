<?php

namespace App\Livewire;

use App\Models\Player;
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
            // Haal speler-IDs die meedoen aan dit toernooi
            $playerIds = Participant::whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                $query->where('ranked', true)
                    ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
            })
                ->pluck('player_id')
                ->unique()
                ->take(202); // Limiteer IDs direct om geheugen te besparen

            $players = Player::with([
                'statCorrections' => function ($q) {
                    $q->where('type', 'elo');
                },
                'disqualifications' => function ($q) {
                    $q->where('tournament_id', $this->tournamentId);
                },
            ])
                ->whereIn('id', $playerIds)
                ->get()
                ->filter(function ($player) {
                    if ($this->filterDisqualified) {
                        return $player->disqualifications->isEmpty();
                    }
                    return true;
                })
                ->map(function ($player) use ($tournamentStartMs, $tournamentEndMs) {
                    $player->elo = $player->getEloForTournament($this->tournamentId);

                    // Tel games zonder alle deelnemers in te laden
                    $player->totalGames = Participant::where('player_id', $player->id)
                        ->whereHas('game', function ($q) use ($tournamentStartMs, $tournamentEndMs) {
                            $q->where('ranked', true)
                                ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
                        })->count();

                    return $player;
                })
                ->sortByDesc('elo')
                ->values();

            $participants = $players;
        } else {
            // OUD systeem
            $participantsQuery = Participant::with('player')
                ->select('player_id')
                ->selectRaw('SUM(gamescore) as total_score')
                ->selectRaw('COUNT(*) as total_games')
                ->whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                    $query->where('ranked', true)
                        ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
                })
                ->groupBy('player_id')
                ->orderByDesc('total_score');

            if ($this->filterDisqualified) {
                $participantsQuery->whereDoesntHave('player.disqualifications', function ($query) {
                    $query->where('tournament_id', $this->tournamentId);
                });
            }

            $participants = $participantsQuery->limit(202)->get();
        }

        return view('livewire.player-leaderboard', [
            'participants' => $participants,
            'tournament' => $this->tournament,
            'filter_disqualified' => $this->filterDisqualified,
            'is_new_season' => $isNewSeason,
            'total_players' => $totalPlayers,
        ]);
    }
}

