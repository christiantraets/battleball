<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Participant;
use App\Models\Tournament;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{

    public function index()
    {
        $tournaments = Tournament::orderBy('start_date', 'desc')->get();
        $casualGamesCount = Cache::remember('casual_games_count', 60, function () {
            return Game::where('ranked', false)->count();
        });

        $tournaments->each(function($tournament) {
            $startDate = Carbon::parse($tournament->start_date);
            $endDate = $tournament->end_date ? Carbon::parse($tournament->end_date) : now();

            // Telling direct in de query, zonder alle games op te halen
            $tournament->games_count = Game::whereBetween('creation', [
                $startDate->timestamp * 1000,
                $endDate->timestamp * 1000
            ])->count();
        });

        return view('leaderboards', compact('tournaments', 'casualGamesCount'));
    }

    public function top40(Request $request, $tournamentId = null)
    {
        // Als geen specifiek toernooi is meegegeven, pak dan het meest recente
        if ($tournamentId === null) {
            $tournament = Tournament::orderBy('start_date', 'desc')->first();
            $tournamentId = $tournament->id ?? null;
        }

        // Stuur alleen $tournamentId naar de Blade-view
        return view('leaderboard', compact('tournamentId'));
    }

    // Een top 40 leaderboard voor alle casual games met alleen de gamescore uit casual games. Er is geen TournamentId of timestamp nodig.
    public function top40Casual()
    {
        $top40CasualParticipants = Participant::with(['player'])
            ->select('player_id', DB::raw('SUM(participants.gamescore) as total_score'))
            ->join('games', 'participants.game_id', '=', 'games.id') // Voeg de join toe met games
            ->where('games.ranked', false) // Filter op casual games
            ->groupBy('player_id')
            ->orderBy('total_score', 'desc')
            ->limit(40)
            ->get();

        return view('casual', [
            'participants' => $top40CasualParticipants,
            'filter_disqualified' => false,
            'tournament' => null,
        ]);
    }

    // Een count van alle casual games vanaf het begin van de tijd
    public function casualCount()
    {
        $casualGamesCount = Cache::remember('casual_games_count', 60, function () {
            return Game::where('ranked', false)->count();
        });

        return view('casual_count', compact('casualGamesCount'));
    }








}
