<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\Artikel;
use App\Models\Kategori;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q'));

        $acara = Acara::published()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                        ->orWhere('genre', 'like', "%{$cari}%")
                        ->orWhere('tempat', 'like', "%{$cari}%");
                });
            })
            ->latest('id')
            ->get();

        return view('home', [
            'kategori' => Kategori::orderBy('id')->get(),
            'acara' => $acara,
            'artikel' => Artikel::latest('id')->take(3)->get(),
            'cari' => $cari,
        ]);
    }
}
