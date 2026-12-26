<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\Bookmark;

class BookmarkController extends Controller
{
    public function index()
    {
        return view('bookmark', [
            'bookmark' => Bookmark::with('acara')->where('user_id', auth()->id())->latest('id')->get(),
        ]);
    }

    public function toggle(Acara $acara)
    {
        $bookmark = Bookmark::where('user_id', auth()->id())->where('acara_id', $acara->id)->first();

        if ($bookmark) {
            $bookmark->delete();
        } else {
            Bookmark::create(['user_id' => auth()->id(), 'acara_id' => $acara->id]);
        }

        return back();
    }
}
