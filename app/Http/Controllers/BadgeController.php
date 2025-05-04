<?php

namespace App\Http\Controllers;

use App\Models\Badge;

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

        $players = $badge->players
            ->unique('habboId')
            ->sortBy('name');

        $playersCount = $players->count();

        return view('badges.show', compact('badge', 'players', 'playersCount'));
    }

}
