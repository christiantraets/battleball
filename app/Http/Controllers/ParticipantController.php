<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Game;
use App\Models\News;
use App\Models\Player;
use Carbon\Carbon;
use Illuminate\Http\Request;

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

    public function top5()
    {

        // Get last 3 games
        $lastGames = Game::orderBy('creation', 'desc')->limit(12)->get();
        $lastNews = News::orderBy('created_at', 'desc')->limit(1)->get();
        $lastEvents = Event::orderBy('start_date', 'desc')->limit(1)->get();

//        // Bereken de totale gamescore per speler uit ranked games (ranked = true)
//        $top5Participants = Participant::with('player')
//            ->select('player_id', DB::raw('SUM(gamescore) as total_score'))
//            ->groupBy('player_id')
//            ->orderBy('total_score', 'desc')
//            ->limit(5)
//            ->get();

        $todayStart = Carbon::today();
        $yesterdayStart = Carbon::yesterday();

        $totalGames = Game::count();
        $totalPlayers = Player::count();
        $gamesToday = Game::whereBetween('creation', [
            $todayStart->timestamp * 1000,
            $todayStart->copy()->endOfDay()->timestamp * 1000,
        ])->count();
        $gamesYesterday = Game::whereBetween('creation', [
            $yesterdayStart->timestamp * 1000,
            $yesterdayStart->copy()->endOfDay()->timestamp * 1000,
        ])->count();

        return view('index', [
            'lastGames' => $lastGames,
            'totalGames' => $totalGames,
            'totalPlayers' => $totalPlayers,
            'gamesToday' => $gamesToday,
            'gamesYesterday' => $gamesYesterday,
            'lastNews' => $lastNews,
            'lastEvents' => $lastEvents
        ]);
    }



}
