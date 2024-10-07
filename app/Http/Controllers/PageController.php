<?php

namespace App\Http\Controllers;

use App\Models\Map;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        return view('page', compact('page'));
    }

    public function maps()
    {

        $maps = Map::withCount('games')->get();

        return view('pages.maps', compact('maps'));
    }

    public function howToPlay()
    {
        return view('pages.howtoplay');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function serverTime()
    {
        return view('servertime');
    }

}
