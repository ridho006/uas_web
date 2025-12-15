@extends('layouts.main')

@section('title', 'Tambah Produk')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Tambah Produk Baru</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produk.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="nama_produk" class="block text-sm font-medium text-gray-700">Nama Produk</label>
            <input
                type="text"
                name="nama_produk"
                id="nama_produk"
                value="{{ old('nama_produk') }}"
                class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                required
            >
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea
                name="deskripsi"
                id="deskripsi"
                class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                rows="4"
                required
            >{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-4">
            <label for="harga" class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
            <input
                type="number"
                name="harga"
                id="harga"
                value="{{ old('harga') }}"
                min="0"
                class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                required
            >
        </div>

        <div class="mb-6">
            <label for="jenis_produk_id" class="block text-sm font-medium text-gray-700">Jenis Produk</label>
            <select
                name="jenis_produk_id"
                id="jenis_produk_id"
                class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                required
            >
                <option value="">-- Pilih Jenis --</option>
                @foreach($jenisProduks as $jp)
                    <option value="{{ $jp->id }}" {{ old('jenis_produk_id') == $jp->id ? 'selected' : '' }}>
                        {{ $jp->nama_jenis }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Produk</button>
            <a href="{{ route('produk.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection