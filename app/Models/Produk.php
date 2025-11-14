<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // Tentukan nama tabel yang benar
    protected $table = 'produk';  // Pastikan ini sesuai dengan nama tabel di database

    protected $fillable = [
        'jenis_id', 'nama_produk', 'harga', 'stok', 'diskon', 'gambar'
    ];

    public function jenis()
    {
        return $this->belongsTo(Jenis::class);
    }
}
