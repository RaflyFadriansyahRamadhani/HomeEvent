<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Acara;
use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'jumlahAcara' => Acara::count(),
            'jumlahArtikel' => Artikel::count(),
            'jumlahKategori' => Kategori::count(),
            'jumlahUser' => User::count(),
            'pending' => Acara::where('status', '!=', 'published')->latest('id')->get(),
            'acara' => Acara::latest('id')->take(10)->get(),
        ]);
    }
}
