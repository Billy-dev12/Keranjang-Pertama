<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = "detail_transaksis";
    protected $fillable = [
        "transaksi_id",
        "nama_produk",
        "jumlah",
        "harga",
        "subtotal"
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
}
