<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'products';

    // Daftar kolom yang boleh diisi secara massal (create / update)
    protected $fillable = [
        'nama_barang',
        'harga',
        'stok',
        'deskripsi',
        'foto',
    ];
}