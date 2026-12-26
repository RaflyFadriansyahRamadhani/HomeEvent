@extends('layouts.app')

@section('title', 'Category')

@section('content')
<section class="section">
    <div class="dua-kolom">
        <div>
            <h1 class="page-title">Category</h1>
            <div class="grid-kategori dua">
                @foreach ($kategori as $item)
                    <a class="kategori-card {{ $pilih === $item->nama ? 'dipilih' : '' }}" href="{{ route('category', ['kategori' => $item->nama]) }}">
                        <img src="{{ asset($item->gambar ?: 'img/kategori/jpop.jpg') }}" alt="{{ $item->nama }}">
                        <span>{{ $item->nama }}</span>
                    </a>
                @endforeach
            </div>
        </div>
        <div>
            <h2 class="page-title">Acara</h2>
            <div class="list-acara-kecil">
                @forelse ($acara as $item)
                    <div class="acara-kecil">
                        <div class="acara-kecil-head">
                            <span class="tanggal">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg>
                                {{ $item->tanggal }}
                            </span>
                            @auth
                                <form method="POST" action="{{ route('bookmark.toggle', $item) }}">
                                    @csrf
                                    <button class="bookmark" type="submit" title="Simpan acara">
                                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h12v18l-6-4-6 4z"/></svg>
                                    </button>
                                </form>
                            @else
                                <a class="bookmark" href="{{ route('login') }}" title="Login untuk menyimpan">
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h12v18l-6-4-6 4z"/></svg>
                                </a>
                            @endauth
                        </div>
                        <a class="acara-kecil-nama" href="{{ route('event.show', $item) }}">{{ $item->nama }}</a>
                        <div class="acara-kecil-foot">
                            <span>18.00 - selesai</span>
                            <span>{{ $item->tempat }}</span>
                        </div>
                    </div>
                @empty
                    <p class="empty dark">Belum ada acara di kategori ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
