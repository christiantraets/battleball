<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->get();
        $categories = News::select('category')->distinct()->get();

        return view('news', ['news' => $news, 'categories' => $categories]);
    }

    public function show(string $slug)
    {
        // nieuwsbericht ophalen op basis van de slug
        $news = News::where('slug', $slug)->firstOrFail();
        $categories = News::select('category')->distinct()->get();
        $otherNews = News::where('slug', '!=', $slug)->latest()->limit(3)->get();

        return view('newsarticle', ['news' => $news, 'categories' => $categories], ['otherNews' => $otherNews]);
    }

    // Filter op basis van categorie
    public function category(string $category)
    {
        $news = News::where('category', $category)->latest()->get();
        $categories = News::select('category')->distinct()->get();

        return view('news', ['news' => $news, 'categories' => $categories, 'selectedCategory' => true]);
    }
}
