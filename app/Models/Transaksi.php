<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = "transaksis";
    protected $fillable = ["total_harga"];

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}
