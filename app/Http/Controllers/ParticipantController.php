<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ParticipantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

//    public function top40(Request $request, $tournamentId = null)
//    {
//        // Als geen specifiek toernooi is opgegeven, selecteer het meest recente toernooi
//        if ($tournamentId === null) {
//            $tournament = Tournament::orderBy('start_date', 'desc')->first();
//            if (!$tournament) {
//                // Als er geen toernooi is gevonden, kun je een foutmelding geven of een lege view tonen
//                return view('leaderboard', ['participants' => collect(), 'filter_disqualified' => false, 'tournament' => null]);
//            }
//        } else {
//            $tournament = Tournament::findOrFail($tournamentId);
//        }
//
//        // Check of de filter voor gediskwalificeerde spelers actief is
//        $filterDisqualified = $request->input('filter_disqualified', false);
//
//        // Bereken de totale gamescore per speler voor het geselecteerde toernooi
//        $top40Participants = Participant::with('player')
//            ->select('player_id', DB::raw('SUM(gamescore) as total_score'))
//            ->whereHas('game', function ($query) use ($tournament) {
//                $query->where('ranked', true)
//                    ->where('tournament_id', $tournament->id); // Filter op toernooi
//            });
//
//        // Als de filter actief is, sluit gediskwalificeerde spelers uit
//        if ($filterDisqualified) {
//            $top40Participants->whereDoesntHave('disqualifications', function ($query) use ($tournament) {
//                $query->where('tournament_id', $tournament->id);
//            });
//        }
//
//        $top40Participants = $top40Participants
//            ->groupBy('player_id')
//            ->orderBy('total_score', 'desc')
//            ->limit(40)
//            ->get();
//
//        return view('leaderboard', [
//            'participants' => $top40Participants,
//            'filter_disqualified' => $filterDisqualified,
//            'tournament' => $tournament,
//        ]);
//    }

    public function top5()
    {
        // Bereken de totale gamescore per speler uit ranked games (ranked = true)
        $top5Participants = Participant::with('player')
            ->select('player_id', DB::raw('SUM(gamescore) as total_score'))
            ->whereHas('game', function ($query) {
                $query->where('ranked', true);
            })
            ->groupBy('player_id')
            ->orderBy('total_score', 'desc')
            ->limit(5)
            ->get();

        return view('index', ['participants' => $top5Participants]);
    }



}
