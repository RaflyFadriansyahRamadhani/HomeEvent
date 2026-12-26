@extends('layouts.app')

@section('title', $acara->nama)

@section('content')
<section class="section section-sempit">
    <h1 class="judul-tengah">{{ $acara->nama }}</h1>
    <p class="teks-besar"><strong>{{ $acara->nama }}</strong> adalah {{ $acara->deskripsi }}</p>
    <div class="strip-gambar">
        @foreach ($galeri as $foto)
            <img src="{{ asset($foto) }}" alt="{{ $acara->nama }}">
        @endforeach
    </div>
    <p class="acara-meta tengah">{{ $acara->tempat }} &middot; {{ $acara->tanggal }} &middot; {{ $acara->genre }}</p>
    <div class="baris-bawah">
        <a class="link-kembali" href="{{ url()->previous() }}">&larr; Back</a>
        <a class="btn-primary" href="{{ $acara->link }}" target="_blank" rel="noopener">Buy Now</a>
    </div>
</section>
@endsection
