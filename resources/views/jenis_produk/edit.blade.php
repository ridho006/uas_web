@extends('layouts.main')

@section('title', 'Edit Jenis Produk')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Edit Jenis Produk</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('jenis_produk.update', $jenisProduk) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nama_jenis" class="block text-sm font-medium text-gray-700">Nama Jenis</label>
            <input
                type="text"
                name="nama_jenis"
                id="nama_jenis"
                value="{{ old('nama_jenis', $jenisProduk->nama_jenis) }}"
                class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                required
            >
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Perbarui</button>
            <a href="{{ route('jenis_produk.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection