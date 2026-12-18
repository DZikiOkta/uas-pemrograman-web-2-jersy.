<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Transaction extends Model
{
    protected $fillable = ['product_id', 'jumlah', 'total_harga'];

    // Relasi: setiap transaksi milik 1 produk jersey
    public function product()
    {
        return $this->belongsTo(product::class, 'product_id');
    }
}
