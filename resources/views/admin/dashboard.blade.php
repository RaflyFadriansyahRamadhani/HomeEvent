@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<section class="section">
    <h1 class="page-title">Dashboard Admin</h1>
    <div class="stat-grid">
        <div class="stat"><span>{{ $jumlahAcara }}</span>Acara</div>
        <div class="stat"><span>{{ $jumlahArtikel }}</span>Artikel</div>
        <div class="stat"><span>{{ $jumlahKategori }}</span>Kategori</div>
        <div class="stat"><span>{{ $jumlahUser }}</span>User</div>
    </div>

    <div class="admin-aksi">
        <a class="btn-primary" href="{{ route('admin.acara.create') }}">+ Acara</a>
        <a class="btn-primary" href="{{ route('admin.artikel.create') }}">+ Artikel</a>
        <a class="btn-primary" href="{{ route('admin.kategori.create') }}">+ Kategori</a>
    </div>

    <h2 class="sub-title">Menunggu publikasi ({{ $pending->count() }})</h2>
    <table class="tabel">
        <thead><tr><th>Nama</th><th>Tanggal</th><th>Tempat</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($pending as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->tanggal }}</td>
                <td>{{ $item->tempat }}</td>
                <td><span class="badge pending">{{ $item->status }}</span></td>
                <td>
                    <form method="POST" action="{{ route('admin.acara.status', $item) }}">@csrf
                        <button class="btn-kecil" type="submit">Publikasikan</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada acara pending.</td></tr>
        @endforelse
        </tbody>
    </table>

    <h2 class="sub-title">Semua acara</h2>
    <table class="tabel">
        <thead><tr><th>Nama</th><th>Genre</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach ($acara as $item)
            <tr>
                <td><a href="{{ route('event.show', $item) }}">{{ $item->nama }}</a></td>
                <td>{{ $item->genre }}</td>
                <td>{{ $item->tanggal }}</td>
                <td><span class="badge {{ $item->status }}">{{ $item->status }}</span></td>
                <td class="tabel-aksi">
                    <a href="{{ route('admin.acara.edit', $item) }}">Ubah</a>
                    <form method="POST" action="{{ route('admin.acara.destroy', $item) }}" onsubmit="return confirm('Hapus acara ini?')">@csrf @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</section>
@endsection
