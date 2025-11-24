<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pakan extends Model
{
    use HasFactory;

    protected $table = 'pakan';
    protected $fillable = [
        'kode_produk',
        'kemasan',
        'satuan',
        'protein',
        'nama_produk',
        'harga_jual',
        'gambar',
    ];
}
