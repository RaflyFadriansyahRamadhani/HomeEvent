<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\Kategori;

class EventController extends Controller
{
    public function show(Acara $acara)
    {
        abort_unless($acara->status === 'published' || (auth()->check() && auth()->user()->isAdmin()), 404);

        $galeri = collect([$acara->gambar])
            ->merge(Kategori::orderBy('id')->pluck('gambar'))
            ->filter()
            ->unique()
            ->take(3)
            ->values();

        return view('event.show', [
            'acara' => $acara,
            'galeri' => $galeri,
            'lainnya' => Acara::published()->where('genre', $acara->genre)->whereKeyNot($acara->id)->take(3)->get(),
            'kategori' => Kategori::orderBy('id')->get(),
        ]);
    }
}
