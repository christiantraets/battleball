<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use Illuminate\Http\Request;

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
        $badge = Badge::with('players')->withCount('players')->where('code', $code)->firstOrFail();
        return view('badges.show', compact('badge'));
    }
}
