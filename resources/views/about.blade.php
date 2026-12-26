@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<section class="section">
    <h1 class="wordmark">Home Event</h1>
    <h2 class="about-title">About Us</h2>
    <p class="about-teks">{{ $tentang->deskripsi ?? 'Home Event adalah platform yang mengumpulkan acara, artikel, dan berita singkat dalam satu tempat.' }}</p>
    <h2 class="about-title tengah">Our Logo</h2>
    <div class="logo-box">
        <img src="{{ asset($tentang->logo ?? 'img/logo.png') }}" alt="Logo Home Event">
    </div>
</section>
@endsection
