<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class ArticleController extends Controller
{
    public function index()
    {
        return view('artikel.index', ['artikel' => Artikel::latest('id')->get()]);
    }

    public function show(Artikel $artikel)
    {
        return view('artikel.show', ['artikel' => $artikel]);
    }
}
