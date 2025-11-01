<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NewsArticle;
use App\Models\NewsCategory;

class BeritaController extends Controller
{
    public function index()
    {
        $articles = NewsArticle::latest()->take(6)->get();
        return view('visitor.menu.berita', compact('articles'));
    }
        public function show(NewsArticle $article)
    {
        $article->load(['category', 'author', 'tags']);
        return view('visitor.menu.rincian-berita', compact('article'));
    }
}
