@extends('layouts.app')

@section('title', $artikel->exists ? 'Ubah Artikel' : 'Artikel Baru')

@section('content')
<section class="section section-sempit">
    <h1 class="page-title">{{ $artikel->exists ? 'Ubah Artikel' : 'Artikel Baru' }}</h1>
    <form class="form-admin" method="POST" enctype="multipart/form-data"
          action="{{ $artikel->exists ? route('admin.artikel.update', $artikel) : route('admin.artikel.store') }}">
        @csrf
        @if ($artikel->exists) @method('PUT') @endif
        @if ($errors->any()) <p class="error">{{ $errors->first() }}</p> @endif

        <label>Judul</label>
        <input type="text" name="judul" value="{{ old('judul', $artikel->judul) }}" required>

        <label>Kategori</label>
        <select name="kategori_id" required>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}" @selected(old('kategori_id', $artikel->kategori_id) == $item->id)>{{ $item->nama }}</option>
            @endforeach
        </select>

        <label>Penulis</label>
        <input type="text" name="penulis" value="{{ old('penulis', $artikel->penulis) }}" required>

        <label>Tanggal</label>
        <input type="text" name="tanggal" value="{{ old('tanggal', $artikel->tanggal) }}" placeholder="Jakarta 20 Agustus 2024" required>

        <label>Konten</label>
        <textarea name="konten" rows="8" required>{{ old('konten', $artikel->konten) }}</textarea>

        <label>Gambar</label>
        <input type="file" name="gambar" accept="image/*">
        @if ($artikel->gambar)
            <img class="preview" src="{{ asset($artikel->gambar) }}" alt="Gambar artikel">
        @endif

        <div class="form-aksi">
            <a href="{{ route('admin.artikel.index') }}">Batal</a>
            <button class="btn-primary" type="submit">Simpan</button>
        </div>
    </form>
</section>
@endsection
