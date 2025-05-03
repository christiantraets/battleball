<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::orderBy('name')->get();
        return view('badges.index', compact('badges'));
    }

    public function show(string $code)
    {
        $badge = Badge::with('players')->findOrFail($code);
        return view('badges.show', compact('badge'));
    }
}
