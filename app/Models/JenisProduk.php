<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisProduk extends Model
{
    /** @use HasFactory<\Database\Factories\JenisProdukFactory> */
    use HasFactory;

    protected $table = 'jenis_produk';
    protected $fillable = ['nama_jenis'];

    public function produk()
    {
        return $this->hasMany(Produk::class);
    }
}
