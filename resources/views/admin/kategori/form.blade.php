@extends('layouts.app')

@section('title', $kategori->exists ? 'Ubah Kategori' : 'Kategori Baru')

@section('content')
<section class="section section-sempit">
    <h1 class="page-title">{{ $kategori->exists ? 'Ubah Kategori' : 'Kategori Baru' }}</h1>
    <form class="form-admin" method="POST" enctype="multipart/form-data"
          action="{{ $kategori->exists ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}">
        @csrf
        @if ($kategori->exists) @method('PUT') @endif
        @if ($errors->any()) <p class="error">{{ $errors->first() }}</p> @endif

        <label>Nama kategori</label>
        <input type="text" name="nama" value="{{ old('nama', $kategori->nama) }}" required>

        <label>Gambar</label>
        <input type="file" name="gambar" accept="image/*">
        @if ($kategori->gambar)
            <img class="preview" src="{{ asset($kategori->gambar) }}" alt="Gambar kategori">
        @endif

        <div class="form-aksi">
            <a href="{{ route('admin.kategori.index') }}">Batal</a>
            <button class="btn-primary" type="submit">Simpan</button>
        </div>
    </form>
</section>
@endsection
