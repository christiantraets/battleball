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

        if ($isNewSeason) {
            // 🔁 NIEUW ELO-SYSTEEM

            // Haal alle spelers-ID's die ranked games speelden in dit toernooi
            $playerIds = Participant::whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                $query->where('ranked', true)
                    ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
            })->pluck('player_id')->unique();

            // Haal de spelers op met benodigde relaties
            $players = Player::with(['statCorrections', 'participants.game', 'disqualifications'])
                ->whereIn('id', $playerIds)
                ->get()
                ->filter(function ($player) {
                    // Filter gediskwalificeerden indien aangevinkt
                    if ($this->filterDisqualified) {
                        return !$player->disqualifications->contains('tournament_id', $this->tournamentId);
                    }
                    return true;
                })
                ->map(function ($player) {
                    $player->elo = $player->getEloForTournament($this->tournamentId);
                    $player->totalGames = $player->participants->filter(function ($p) {
                        return $p->game && $p->game->ranked;
                    })->count();
                    return $player;
                })
                ->sortByDesc('elo')
                ->values()
                ->take(202);

            $participants = $players;
        } else {
            // 🧾 OUD GAMESCORE-SYSTEEM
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

