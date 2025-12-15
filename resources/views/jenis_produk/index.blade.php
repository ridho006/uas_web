@extends('layouts.main')
@section('title', 'Jenis Produk')
@section('content')
    <h2 class="text-2xl font-bold mb-4">Daftar Jenis Produk</h2>

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('jenis_produk.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">Tambah Jenis</a>
    @endif

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 mb-4">{{ session('success') }}</div>
    @endif

    <table class="min-w-full bg-white border">
        <thead>
            <tr>
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Nama Jenis</th>
                @if(auth()->user()->role === 'admin')
                    <th class="border px-4 py-2">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($jenisProduks as $jp)
            <tr>
                <td class="border px-4 py-2">{{ $jp->id }}</td>
                <td class="border px-4 py-2">{{ $jp->nama_jenis }}</td>
                @if(auth()->user()->role === 'admin')
                <td class="border px-4 py-2">
                    <a href="{{ route('jenis_produk.edit', $jp) }}" class="text-blue-600">Edit</a>
                    <form action="{{ route('jenis_produk.destroy', $jp) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 ml-2">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection