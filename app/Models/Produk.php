<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Produk extends Model
{
    use HasUuids;

    protected $table = 'produk';

    protected $fillable = [
        'nama_produk',
        'deskripsi',
        'gambar',
        'kategori_id',
        'stok'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_id');
    }

    public function transaksiItem()
    {
        return $this->hasMany(TransaksiItem::class);
    }
}
