@extends('layouts.app')

@section('title', 'Artikel')

@section('content')
<section class="section">
    <h1 class="page-title">Artikel &amp; Berita</h1>
    <div class="grid-artikel">
        @forelse ($artikel as $tulisan)
            <a class="artikel-card" href="{{ route('artikel.show', $tulisan) }}">
                <img src="{{ asset($tulisan->gambar ?: 'img/kategori/jpop.jpg') }}" alt="{{ $tulisan->judul }}">
                <h3>{{ $tulisan->judul }}</h3>
                <p class="acara-meta">{{ $tulisan->penulis }} &middot; {{ $tulisan->tanggal }} &middot; {{ $tulisan->kategori->nama ?? '' }}</p>
            </a>
        @empty
            <p class="empty">Belum ada artikel.</p>
        @endforelse
    </div>
</section>
@endsection
