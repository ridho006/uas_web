@extends('layouts.main')
@section('title', 'Edit Produk')
@section('content')
    <h2 class="text-2xl font-bold mb-4">Edit Produk</h2>

    <form action="{{ route('produk.update', $produk) }}" method="POST">
        @csrf @method('PUT')

        @if(auth()->user()->role !== 'staff')
            <div class="mb-4">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" class="w-full border px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="w-full border px-3 py-2" required>{{ $produk->deskripsi }}</textarea>
            </div>
            <div class="mb-4">
                <label>Jenis Produk</label>
                <select name="jenis_produk_id" class="w-full border px-3 py-2" required>
                    @foreach($jenisProduks as $jp)
                        <option value="{{ $jp->id }}" {{ $jp->id == $produk->jenis_produk_id ? 'selected' : '' }}>
                            {{ $jp->nama_jenis }}
                        </option>
                    @endforeach
                </select>
            </div>
        @else
            <input type="hidden" name="nama_produk" value="{{ $produk->nama_produk }}">
            <input type="hidden" name="deskripsi" value="{{ $produk->deskripsi }}">
            <input type="hidden" name="jenis_produk_id" value="{{ $produk->jenis_produk_id }}">
        @endif

        <div class="mb-4">
            <label>Harga</label>
            <input type="number" name="harga" value="{{ $produk->harga }}" class="w-full border px-3 py-2" required>
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2">Simpan</button>
        <a href="{{ route('produk.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
@endsection