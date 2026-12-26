@extends('layouts.app')

@section('title', 'Kelola Artikel')

@section('content')
<section class="section">
    <h1 class="page-title">Kelola Artikel</h1>
    <div class="admin-aksi"><a class="btn-primary" href="{{ route('admin.artikel.create') }}">+ Artikel baru</a></div>
    <table class="tabel">
        <thead><tr><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Tanggal</th><th></th></tr></thead>
        <tbody>
        @foreach ($artikel as $item)
            <tr>
                <td>{{ $item->judul }}</td>
                <td>{{ $item->kategori->nama ?? '-' }}</td>
                <td>{{ $item->penulis }}</td>
                <td>{{ $item->tanggal }}</td>
                <td class="tabel-aksi">
                    <a href="{{ route('artikel.show', $item) }}">Lihat</a>
                    <a href="{{ route('admin.artikel.edit', $item) }}">Ubah</a>
                    <form method="POST" action="{{ route('admin.artikel.destroy', $item) }}" onsubmit="return confirm('Hapus artikel ini?')">@csrf @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</section>
@endsection
