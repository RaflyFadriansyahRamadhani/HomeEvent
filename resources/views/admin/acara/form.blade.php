@extends('layouts.app')

@section('title', $acara->exists ? 'Ubah Acara' : 'Acara Baru')

@section('content')
<section class="section section-sempit">
    <h1 class="page-title">{{ $acara->exists ? 'Ubah Acara' : 'Acara Baru' }}</h1>
    <form class="form-admin" method="POST" enctype="multipart/form-data"
          action="{{ $acara->exists ? route('admin.acara.update', $acara) : route('admin.acara.store') }}">
        @csrf
        @if ($acara->exists) @method('PUT') @endif
        @if ($errors->any()) <p class="error">{{ $errors->first() }}</p> @endif

        <label>Nama acara</label>
        <input type="text" name="nama" value="{{ old('nama', $acara->nama) }}" required>

        <label>Genre / kategori</label>
        <select name="genre" required>
            @foreach ($kategori as $item)
                <option value="{{ $item->nama }}" @selected(old('genre', $acara->genre) === $item->nama)>{{ $item->nama }}</option>
            @endforeach
        </select>

        <label>Tanggal</label>
        <input type="text" name="tanggal" value="{{ old('tanggal', $acara->tanggal) }}" placeholder="Jakarta, 20 Agustus 2024" required>

        <label>Tempat</label>
        <input type="text" name="tempat" value="{{ old('tempat', $acara->tempat) }}" required>

        <label>Link pembelian tiket</label>
        <input type="text" name="link" value="{{ old('link', $acara->link) }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4" required>{{ old('deskripsi', $acara->deskripsi) }}</textarea>

        <label>Gambar</label>
        <input type="file" name="gambar" accept="image/*">
        @if ($acara->gambar)
            <img class="preview" src="{{ asset($acara->gambar) }}" alt="Gambar acara">
        @endif

        <label>Status</label>
        <select name="status" required>
            <option value="pending" @selected(old('status', $acara->status ?: 'pending') === 'pending')>pending</option>
            <option value="published" @selected(old('status', $acara->status) === 'published')>published</option>
        </select>

        <div class="form-aksi">
            <a href="{{ route('admin.acara.index') }}">Batal</a>
            <button class="btn-primary" type="submit">Simpan</button>
        </div>
    </form>
</section>
@endsection
