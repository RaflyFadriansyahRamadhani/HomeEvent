<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Acara;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AcaraController extends Controller
{
    public function index()
    {
        return view('admin.acara.index', ['acara' => Acara::latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.acara.form', ['acara' => new Acara(), 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        $acara = Acara::create($this->data($request));

        return redirect()->route('admin.acara.index')->with('status', "Acara \"{$acara->nama}\" disimpan.");
    }

    public function edit(Acara $acara)
    {
        return view('admin.acara.form', ['acara' => $acara, 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function update(Request $request, Acara $acara)
    {
        $acara->update($this->data($request, $acara));

        return redirect()->route('admin.acara.index')->with('status', 'Acara diperbarui.');
    }

    public function destroy(Acara $acara)
    {
        $acara->delete();

        return back()->with('status', 'Acara dihapus.');
    }

    public function status(Request $request, Acara $acara)
    {
        $acara->update(['status' => $acara->status === 'published' ? 'pending' : 'published']);

        return back()->with('status', $acara->status === 'published' ? 'Acara dipublikasikan.' : 'Acara dikembalikan ke pending.');
    }

    private function data(Request $request, ?Acara $acara = null): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:255'],
            'link' => ['required', 'string', 'max:255'],
            'tempat' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:pending,published'],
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
