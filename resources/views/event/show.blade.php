@extends('layouts.app')

@section('title', $acara->nama)

@section('content')
<section class="section section-sempit">
    <h1 class="judul-tengah">{{ $acara->nama }}</h1>
    <p class="teks-besar"><strong>{{ $acara->nama }}</strong> adalah {{ $acara->deskripsi }}</p>
    <div class="strip-gambar">
        <img src="{{ asset($acara->gambar ?: 'img/kategori/jpop.jpg') }}" alt="{{ $acara->nama }}">
        <img src="{{ asset('img/kategori/kpop.jpg') }}" alt="Suasana acara">
        <img src="{{ asset($acara->gambar ?: 'img/kategori/rock.jpg') }}" alt="{{ $acara->nama }}">
    </div>
    <p class="acara-meta tengah">{{ $acara->tempat }} &middot; {{ $acara->tanggal }} &middot; {{ $acara->genre }}</p>
    <div class="baris-bawah">
        <a class="link-kembali" href="{{ url()->previous() }}">&larr; Back</a>
        <a class="btn-primary" href="{{ $acara->link }}" target="_blank" rel="noopener">Buy Now</a>
    </div>
</section>
@endsection
