<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatTransaksi extends Model
{
    protected $table = "riwayat_transaksis";

    protected $fillable = [
        'nama_produk',
        'jumlah',
        'harga',
        'subtotal',
    ];
}

