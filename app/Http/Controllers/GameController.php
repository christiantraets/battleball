<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Map;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Verzameling van recente games, met filtermogelijkheden
        $query = Game::with('map');

        // Filter op basis van de gekozen map (optioneel)
        if ($request->has('map_id')) {
            $query->where('map_id', $request->input('map_id'));
        }

        // Sorteren en pagineren
        $games = $query->orderBy('creation', 'desc')->paginate(10);

        // Haal alle maps op voor de filter dropdown
        $maps = Map::all();

        return view('matches', [
            'games' => $games,
            'maps' => $maps, // voor de filteroptie
        ]);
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

    public function show_by_map(string $map)
    {
        $map = Map::where('name', $map)->firstOrFail();
        $games = Game::where('map_id', $map->id)->orderBy('creation', 'desc')->paginate(10);

        return view('matches', [
            'games' => $games,
            'maps' => Map::all(),
        ]);
    }

}
