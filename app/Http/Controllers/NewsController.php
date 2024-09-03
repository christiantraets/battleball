<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->get();

        return view('news', ['news' => $news]);
    }

    public function show(string $slug)
    {
        // nieuwsbericht ophalen op basis van de slug
        $news = News::where('slug', $slug)->firstOrFail();

        return view('newsarticle', ['news' => $news]);
    }
}
