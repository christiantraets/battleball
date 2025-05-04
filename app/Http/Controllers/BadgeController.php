<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use Illuminate\Support\Facades\DB;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::withCount('players')
            ->orderBy('name')
            ->get();
        return view('badges.index', compact('badges'));
    }

    public function show(string $code)
    {
        $badge = Badge::where('code', $code)->firstOrFail();

        // Haal unieke spelers op via habboId (of name als dat je unieke veld is)
        $players = $badge->players()
            ->select('players.*')
            ->join(DB::raw('(SELECT MIN(id) as id FROM players GROUP BY habboId) as unique_players'), 'players.id', '=', 'unique_players.id')
            ->orderBy('name')
            ->get();

        return view('badges.show', compact('badge', 'players'));
    }

}
