<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    public function index()
    {
        return view('admin.artikel.index', ['artikel' => Artikel::latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.artikel.form', ['artikel' => new Artikel(), 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        Artikel::create($this->data($request));

        return redirect()->route('admin.artikel.index')->with('status', 'Artikel disimpan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.form', ['artikel' => $artikel, 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function update(Request $request, Artikel $artikel)
    {
        $artikel->update($this->data($request));

        return redirect()->route('admin.artikel.index')->with('status', 'Artikel diperbarui.');
    }

    public function destroy(Artikel $artikel)
    {
        $artikel->delete();

        return back()->with('status', 'Artikel dihapus.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'tanggal' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $name = Str::slug($data['judul']).'-'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('img/upload'), $name);
            $data['gambar'] = 'img/upload/'.$name;
        } else {
            unset($data['gambar']);
        }

        return $data;
    }
}
