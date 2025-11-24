<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('frozen', function (Blueprint $table) {
            $table->id();
            $table->string('jenis'); // bebek, ikan, ayam
            $table->string('nama_produk');
            $table->string('satuan', 10);
            $table->decimal('harga', 15, 2);
            $table->string('keterangan')->nullable();
            $table->string('gambar')->nullable(); // path contoh: images/bebek1.jpg
            $table->timestamps();
        });

        DB::table('frozen')->insert([
            // BEBEK
            ['jenis' => 'bebek', 'nama_produk' => 'Bebek Frozen 1.0', 'satuan' => 'PCS', 'harga' => 47000.00, 'keterangan' => 'KOSONG', 'gambar' => 'images/bebek1.jpg'],
            ['jenis' => 'bebek', 'nama_produk' => 'Bebek Frozen 1.10', 'satuan' => 'PCS', 'harga' => 51000.00, 'keterangan' => 'READY', 'gambar' => 'images/bebek2.jpg'],
            ['jenis' => 'bebek', 'nama_produk' => 'Bebek Frozen 1.20', 'satuan' => 'PCS', 'harga' => 54000.00, 'keterangan' => 'READY', 'gambar' => 'images/bebek3.jpg'],
            ['jenis' => 'bebek', 'nama_produk' => 'Bebek Frozen 1.30', 'satuan' => 'PCS', 'harga' => 57000.00, 'keterangan' => 'READY', 'gambar' => 'images/bebek4.jpg'],
            ['jenis' => 'bebek', 'nama_produk' => 'Bebek Frozen 1.40', 'satuan' => 'PCS', 'harga' => 61000.00, 'keterangan' => 'READY', 'gambar' => 'images/bebek5.jpg'],
            ['jenis' => 'bebek', 'nama_produk' => 'Bebek Frozen 1.50', 'satuan' => 'PCS', 'harga' => 65000.00, 'keterangan' => 'READY', 'gambar' => 'images/bebek6.jpg'],
            ['jenis' => 'bebek', 'nama_produk' => 'Bebek Frozen 1.60', 'satuan' => 'PCS', 'harga' => 69000.00, 'keterangan' => 'READY', 'gambar' => 'images/bebek7.jpg'],
            ['jenis' => 'bebek', 'nama_produk' => 'Bebek Frozen 1.70', 'satuan' => 'PCS', 'harga' => 72000.00, 'keterangan' => 'READY', 'gambar' => 'images/bebek8.jpg'],

            // IKAN
            ['jenis' => 'ikan', 'nama_produk' => 'GURAME FROZEN', 'satuan' => 'KG', 'harga' => 44000.00, 'keterangan' => 'READY', 'gambar' => 'images/gurame.jpg'],
            ['jenis' => 'ikan', 'nama_produk' => 'PATIN FROZEN', 'satuan' => 'KG', 'harga' => 27500.00, 'keterangan' => 'READY', 'gambar' => 'images/patin.jpg'],
            ['jenis' => 'ikan', 'nama_produk' => 'PATIN SLICE', 'satuan' => 'KG', 'harga' => 30000.00, 'keterangan' => 'READY', 'gambar' => 'images/patin_slice.jpg'],

            // AYAM
            ['jenis' => 'ayam', 'nama_produk' => 'AYAM 0,8', 'satuan' => 'PCS', 'harga' => 38500.00, 'keterangan' => 'KOSONG', 'gambar' => 'images/ayam08.jpg'],
            ['jenis' => 'ayam', 'nama_produk' => 'AYAM 0,9', 'satuan' => 'PCS', 'harga' => 38500.00, 'keterangan' => 'READY', 'gambar' => 'images/ayam09.jpg'],
            ['jenis' => 'ayam', 'nama_produk' => 'AYAM 1,2', 'satuan' => 'PCS', 'harga' => 41000.00, 'keterangan' => 'KOSONG', 'gambar' => 'images/ayam12.jpg'],
            ['jenis' => 'ayam', 'nama_produk' => 'KULIT AYAM', 'satuan' => 'KG', 'harga' => 36000.00, 'keterangan' => 'READY', 'gambar' => 'images/kulityam.jpg'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('frozen');
    }
};
