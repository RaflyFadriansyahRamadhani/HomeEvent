<?php

namespace App\Http\Controllers;

use App\Models\TentangKami;

class AboutController extends Controller
{
    public function index()
    {
        return view('about', ['tentang' => TentangKami::first()]);
    }
}
