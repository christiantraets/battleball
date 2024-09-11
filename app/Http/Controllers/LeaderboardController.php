<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Participant;
use App\Models\Tournament;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{

    public function index()
    {
        $tournaments = Tournament::orderBy('start_date', 'desc')->get();

        $tournaments->each(function($tournament) {
            $startDate = Carbon::parse($tournament->start_date);
            $endDate = $tournament->end_date ? Carbon::parse($tournament->end_date) : now();

            // Telling direct in de query, zonder alle games op te halen
            $tournament->games_count = Game::whereBetween('creation', [
                $startDate->timestamp * 1000,
                $endDate->timestamp * 1000
            ])->count();
        });

        return view('leaderboards', compact('tournaments'));
    }

    public function top40(Request $request, $tournamentId = null)
    {
        // Haal het toernooi op waarvoor het leaderboard wordt gegenereerd
        if ($tournamentId === null) {
            // Haal het meest recente toernooi op als geen ID is meegegeven
            $tournament = Tournament::orderBy('start_date', 'desc')->first();
            if (!$tournament) {
                // Als er geen toernooi is gevonden, toon een lege view
                return view('leaderboard', ['participants' => collect(), 'filter_disqualified' => false, 'tournament' => null]);
            }
        } else {
            $tournament = Tournament::findOrFail($tournamentId);
        }

        // Zet start_date en end_date om naar milliseconden
        $tournamentStartMs = Carbon::parse($tournament->start_date)->timestamp * 1000;
        $tournamentEndMs = $tournament->end_date ? Carbon::parse($tournament->end_date)->timestamp * 1000 : now()->timestamp * 1000;

        // Check of de filter voor gediskwalificeerde spelers actief is
        $filterDisqualified = $request->input('filter_disqualified', false);

        // Bereken de totale gamescore per speler voor het geselecteerde toernooi
        $top40Participants = Participant::with(['player', 'player.disqualifications' => function ($query) use ($tournament) {
            $query->where('tournament_id', $tournament->id);
        }])
            ->select('player_id', DB::raw('SUM(gamescore) as total_score'))
            ->whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                $query->where('ranked', true)
                    ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]); // Filter op creation in milliseconden
            });

        // Als de filter actief is, sluit gediskwalificeerde spelers uit
        if ($filterDisqualified) {
            $top40Participants->whereDoesntHave('player.disqualifications', function ($query) use ($tournament) {
                $query->where('tournament_id', $tournament->id);
            });
        }

        $top40Participants = $top40Participants
            ->groupBy('player_id')
            ->orderBy('total_score', 'desc')
            ->limit(40)
            ->get();

        return view('leaderboard', [
            'participants' => $top40Participants,
            'filter_disqualified' => $filterDisqualified,
            'tournament' => $tournament,
        ]);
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
            return \App\Models\Game::where('ranked', false)->count();
        });

        return view('casual_count', compact('casualGamesCount'));
    }








}
