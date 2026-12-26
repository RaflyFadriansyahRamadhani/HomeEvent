<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        return view('admin.kategori.index', ['kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function create()
    {
        return view('admin.kategori.form', ['kategori' => new Kategori()]);
    }

    public function store(Request $request)
    {
        Kategori::create($this->data($request));

        return redirect()->route('admin.kategori.index')->with('status', 'Kategori disimpan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.form', ['kategori' => $kategori]);
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->data($request));

        return redirect()->route('admin.kategori.index')->with('status', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return back()->with('status', 'Kategori dihapus.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $name = Str::slug($data['nama']).'-'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('img/upload'), $name);
            $data['gambar'] = 'img/upload/'.$name;
        } else {
            unset($data['gambar']);
        }

        return $data;
    }
}
