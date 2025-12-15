<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    /** @use HasFactory<\Database\Factories\ProdukFactory> */
    use HasFactory;
    protected $table = 'produk';
    protected $fillable = ['nama_produk', 'deskripsi', 'harga', 'jenis_produk_id'];

    public function jenisProduk()
    {
        return $this->belongsTo(JenisProduk::class);
    }
}
