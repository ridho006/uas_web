<?php

namespace App\Http\Controllers;

use App\Models\JenisProduk;
use Illuminate\Http\Request;

class JenisProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jenisProduks = JenisProduk::all();
        return view('jenis_produk.index', compact('jenisProduks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jenis_produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['nama_jenis' => 'required|unique:jenis_produk']);
        JenisProduk::create($request->all());
        return redirect()->route('jenis_produk.index')->with('success', 'Data berhasil ditambahkan.');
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
    public function edit(JenisProduk $jenisProduk)
    {
        return view('jenis_produk.edit', compact('jenisProduk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JenisProduk $jenisProduk)
    {
        $request->validate(['nama_jenis' => 'required|unique:jenis_produk,nama_jenis,' . $jenisProduk->id]);
        $jenisProduk->update($request->all());
        return redirect()->route('jenis_produk.index')->with('success', 'Data berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JenisProduk $jenisProduk)
    {
        $jenisProduk->delete();
        return redirect()->route('jenis_produk.index')->with('success', 'Data berhasil dihapus.');
    }
}
