@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<section class="section">
    <h1 class="page-title">Kelola Kategori</h1>
    <div class="admin-aksi"><a class="btn-primary" href="{{ route('admin.kategori.create') }}">+ Kategori baru</a></div>
    <table class="tabel">
        <thead><tr><th>Nama</th><th>Gambar</th><th></th></tr></thead>
        <tbody>
        @foreach ($kategori as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td>@if ($item->gambar)<img class="thumb" src="{{ asset($item->gambar) }}" alt="">@endif</td>
                <td class="tabel-aksi">
                    <a href="{{ route('admin.kategori.edit', $item) }}">Ubah</a>
                    <form method="POST" action="{{ route('admin.kategori.destroy', $item) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</section>
@endsection
