@extends('layouts.main')
@section('title', 'Produk')
@section('content')
    <h2 class="text-2xl font-bold mb-4">Daftar Produk</h2>

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('produk.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">Tambah Produk</a>
    @endif

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 mb-4">{{ session('success') }}</div>
    @endif

    <table class="min-w-full bg-white border">
        <thead>
            <tr>
                <th class="border px-4 py-2">Nama</th>
                <th class="border px-4 py-2">Jenis</th>
                <th class="border px-4 py-2">Harga</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produks as $p)
            <tr>
                <td class="border px-4 py-2">{{ $p->nama_produk }}</td>
                <td class="border px-4 py-2">{{ $p->jenisProduk->nama_jenis }}</td>
                <td class="border px-4 py-2">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td class="border px-4 py-2">
                    <a href="{{ route('produk.edit', $p) }}" class="text-blue-600">Edit</a>
                    @if(auth()->user()->role === 'admin')
                        <form action="{{ route('produk.destroy', $p) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 ml-2">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection