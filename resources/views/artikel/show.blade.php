@extends('layouts.app')

@section('title', $artikel->judul)

@section('content')
<section class="section section-sempit">
    <h1 class="judul-artikel">{{ $artikel->judul }}</h1>
    <p class="meta-artikel">
        Ditulis Oleh : {{ $artikel->penulis }} &nbsp;|&nbsp; {{ $artikel->tanggal }} &nbsp;|&nbsp; {{ $artikel->kategori->nama ?? '' }}
    </p>
    <div class="artikel-isi">
        <img src="{{ asset($artikel->gambar ?: 'img/kategori/jpop.jpg') }}" alt="{{ $artikel->judul }}">
        <div class="artikel-teks">{!! nl2br(e($artikel->konten)) !!}</div>
    </div>
    <div class="komentar">
        <span class="avatar"></span>
        <input type="text" placeholder="Tambahkan Komentar...">
    </div>
</section>
@endsection
