@extends('layouts.app')

@section('title', 'Bookmark')

@section('content')
<section class="section">
    <h1 class="page-title">Bookmark</h1>
    <div class="list-acara-kecil">
        @forelse ($bookmark as $item)
            <div class="acara-kecil">
                <div class="acara-kecil-head">
                    <span class="tanggal">{{ $item->acara->tanggal }}</span>
                    <form method="POST" action="{{ route('bookmark.toggle', $item->acara) }}">
                        @csrf
                        <button class="bookmark aktif" type="submit" title="Hapus bookmark">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" stroke="currentColor" stroke-width="2"><path d="M6 3h12v18l-6-4-6 4z"/></svg>
                        </button>
                    </form>
                </div>
                <a class="acara-kecil-nama" href="{{ route('event.show', $item->acara) }}">{{ $item->acara->nama }}</a>
                <div class="acara-kecil-foot">
                    <span>18.00 - selesai</span>
                    <span>{{ $item->acara->tempat }}</span>
                </div>
            </div>
        @empty
            <p class="empty">Belum ada acara yang kamu simpan.</p>
        @endforelse
    </div>
</section>
@endsection
