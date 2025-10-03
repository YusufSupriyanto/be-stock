<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TransaksiItem extends Model
{
    use HasUuids;

    protected $table = 'transaksi_item';

    protected $fillable = [
        'transaksi_id',
        'produk_id',
        'jumlah'
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
