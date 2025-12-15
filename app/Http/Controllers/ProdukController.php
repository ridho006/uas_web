<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\JenisProduk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produks = Produk::with('jenisProduk')->get();
        return view('produk.index', compact('produks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenisProduks = JenisProduk::all();
        return view('produk.create', compact('jenisProduks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|integer|min:0',
            'jenis_produk_id' => 'required|exists:jenis_produk,id'
        ]);
        Produk::create($request->all());
        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        $jenisProduks = JenisProduk::all();
        return view('produk.edit', compact('produk', 'jenisProduks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        if (auth()->user()->role === 'staff') {
            $request->validate(['harga' => 'required|integer|min:0']);
            $produk->update(['harga' => $request->harga]);
        } else {
            $request->validate([
                'nama_produk' => 'required',
                'deskripsi' => 'required',
                'harga' => 'required|integer|min:0',
                'jenis_produk_id' => 'required|exists:jenis_produk,id'
            ]);
            $produk->update($request->all());
        }

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
