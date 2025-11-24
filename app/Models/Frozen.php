<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Frozen extends Model
{
    use HasFactory;

    protected $table = 'frozen';
    protected $fillable = [
        'jenis',
        'nama_produk',
        'satuan',
        'harga',
        'keterangan',
        'gambar',
    ];
}
