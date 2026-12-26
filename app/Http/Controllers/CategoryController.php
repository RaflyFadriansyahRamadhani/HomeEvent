<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\Kategori;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $pilih = $request->query('kategori');

        $acara = Acara::published()
            ->when($pilih, fn ($q) => $q->where('genre', $pilih))
            ->latest('id')
            ->get();

        return view('category', [
            'kategori' => Kategori::orderBy('id')->get(),
            'acara' => $acara,
            'pilih' => $pilih,
        ]);
    }
}
