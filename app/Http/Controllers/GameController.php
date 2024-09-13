<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Verzameling van alle recente games ophalen met limiet van 10 en sorteren op datum, inclusief de map relatie
        $games = Game::with('map')->orderBy('creation', 'desc')->limit(16)->get();

        return view('matches', ['games' => $games]);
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
        $game = Game::with(['map', 'teams.participants.player'])->findOrFail($id);

        foreach ($game->teams as $team) {
            $team->participants = $team->participants->sortByDesc('gamescore');
            $team->total_tiles_locked = $team->participants->sum('totaltileslocked');
            $team->total_tiles_stolen = $team->participants->sum('totaltilesstolen');
            $team->total_tiles_cleaned = $team->participants->sum('totaltitelcleaned');
            $team->total_tiles_coloured = $team->participants->sum('totaltitlescoloured');
            $team->total_tiles_coloured_for_opps = $team->participants->sum('totaltilescolouredforopponnents');
            $team->total_powerups_pickups = $team->participants->sum('totalpoweruppickups');
            $team->total_powerups_used = $team->participants->sum('totalpowerupactivations');
            $team->total_times_stunned = $team->participants->sum('totaltimestunned');
        }

        return view('match', compact('game'));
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

    //

}
