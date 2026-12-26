@extends('layouts.app')

@section('body-class', 'page-home')

@section('content')
<section class="hero">
    <div class="hero-bg" style="background-image:url('{{ asset('img/hero.jpg') }}')"></div>
    <div class="hero-content">
        <h1>Home Event</h1>
        <p class="hero-sub">The home for every event in Indonesia</p>
        <form class="search" method="GET" action="{{ route('home') }}">
            <input type="text" name="q" value="{{ $cari }}" placeholder="Cari acara, kategori, atau kota...">
            <button type="submit" aria-label="Cari">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="7"/><path d="M16.5 16.5 21 21"/></svg>
            </button>
        </form>
    </div>
</section>

<section class="section">
    <h2 class="section-title">Our Event</h2>
    @if ($cari !== '')
        <p class="section-note">Hasil pencarian untuk &ldquo;{{ $cari }}&rdquo; &middot; <a href="{{ route('home') }}">hapus</a></p>
    @endif
    <div class="grid-kategori">
        @foreach ($kategori as $item)
            <a class="kategori-card" href="{{ route('category', ['kategori' => $item->nama]) }}">
                <img src="{{ asset($item->gambar ?: 'img/kategori/jpop.jpg') }}" alt="{{ $item->nama }}">
                <span>{{ $item->nama }}</span>
            </a>
        @endforeach
    </div>
</section>

<section class="section section-navy">
    <h2 class="section-title light">Latest Event</h2>
    <div class="list-acara">
        @forelse ($acara as $item)
            <article class="acara-card">
                <img src="{{ asset($item->gambar ?: 'img/kategori/jpop.jpg') }}" alt="{{ $item->nama }}">
                <div class="acara-body">
                    <h3>{{ $item->nama }}</h3>
                    <p class="acara-meta">{{ $item->tempat }} &middot; {{ $item->tanggal }}</p>
                    <p class="acara-desc">{{ Str::limit($item->deskripsi, 260) }}</p>
                    <a class="more" href="{{ route('event.show', $item) }}">More...</a>
                </div>
            </article>
        @empty
            <p class="empty">Belum ada acara yang dipublikasikan.</p>
        @endforelse
    </div>
</section>

@if ($artikel->isNotEmpty())
<section class="section">
    <h2 class="section-title">Artikel &amp; Berita</h2>
    <div class="grid-artikel">
        @foreach ($artikel as $tulisan)
            <a class="artikel-card" href="{{ route('artikel.show', $tulisan) }}">
                <img src="{{ asset($tulisan->gambar ?: 'img/kategori/jpop.jpg') }}" alt="{{ $tulisan->judul }}">
                <h3>{{ $tulisan->judul }}</h3>
                <p class="acara-meta">{{ $tulisan->penulis }} &middot; {{ $tulisan->tanggal }}</p>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="section">
    <h2 class="section-title">Temukan Kami</h2>
    <div class="testimoni">
        <button class="testimoni-nav" type="button" aria-label="Sebelumnya">&larr;</button>
        <div class="testimoni-card">
            <span class="quote">&ldquo;</span>
            <p>Pengalaman yang tak terlupakan sih, mulai dari band sampe event beragam banget.</p>
            <span class="quote right">&rdquo;</span>
        </div>
        <div class="testimoni-orang">
            <span class="avatar big"></span>
            <strong>Fadri</strong>
            <span>Jakarta</span>
        </div>
        <button class="testimoni-nav" type="button" aria-label="Berikutnya">&rarr;</button>
    </div>
</section>
@endsection
