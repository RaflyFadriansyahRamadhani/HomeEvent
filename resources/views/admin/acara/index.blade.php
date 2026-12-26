@extends('layouts.app')

@section('title', 'Kelola Acara')

@section('content')
<section class="section">
    <h1 class="page-title">Kelola Acara</h1>
    <div class="admin-aksi"><a class="btn-primary" href="{{ route('admin.acara.create') }}">+ Acara baru</a></div>
    <table class="tabel">
        <thead><tr><th>Nama</th><th>Genre</th><th>Tanggal</th><th>Tempat</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach ($acara as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->genre }}</td>
                <td>{{ $item->tanggal }}</td>
                <td>{{ $item->tempat }}</td>
                <td><span class="badge {{ $item->status }}">{{ $item->status }}</span></td>
                <td class="tabel-aksi">
                    <form method="POST" action="{{ route('admin.acara.status', $item) }}">@csrf
                        <button type="submit">{{ $item->status === 'published' ? 'Tarik' : 'Publikasikan' }}</button>
                    </form>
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
