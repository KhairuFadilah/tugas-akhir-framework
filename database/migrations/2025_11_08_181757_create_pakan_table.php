<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pakan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_produk');
            $table->integer('kemasan');
            $table->string('satuan', 10);
            $table->integer('protein');
            $table->string('nama_produk');
            $table->decimal('harga_jual', 15, 2);
            $table->string('gambar')->nullable(); // path: images/pakan1.jpg
            $table->timestamps();
        });

        DB::table('pakan')->insert([
            ['kode_produk' => '9100/0,5-B10', 'kemasan' => 10, 'satuan' => 'KG', 'protein' => 40, 'nama_produk' => 'PIA DIAMOND-0.8', 'harga_jual' => 205000.00, 'gambar' => 'images/pakan1.jpg'],
            ['kode_produk' => '9130/1B20', 'kemasan' => 20, 'satuan' => 'KG', 'protein' => 34, 'nama_produk' => 'PIA ONYX SP', 'harga_jual' => 280000.00, 'gambar' => 'images/pakan2.jpg'],
            ['kode_produk' => '9082/1.2-B30', 'kemasan' => 20, 'satuan' => 'KG', 'protein' => 28, 'nama_produk' => 'PIA RUBY HG SP1', 'harga_jual' => 255000.00, 'gambar' => 'images/pakan3.jpg'],
            ['kode_produk' => '9144/2-B30', 'kemasan' => 30, 'satuan' => 'KG', 'protein' => 35, 'nama_produk' => 'PIA SAFIR PRO2', 'harga_jual' => 445000.00, 'gambar' => 'images/pakan4.jpg'],
            ['kode_produk' => '9144/3-B30', 'kemasan' => 30, 'satuan' => 'KG', 'protein' => 35, 'nama_produk' => 'PIA SAFIR PRO3', 'harga_jual' => 440000.00, 'gambar' => 'images/pakan5.jpg'],
            ['kode_produk' => '9143/2-B30', 'kemasan' => 30, 'satuan' => 'KG', 'protein' => 32, 'nama_produk' => 'PIA SAFIR -2', 'harga_jual' => 400000.00, 'gambar' => 'images/pakan6.jpg'],
            ['kode_produk' => '9143/3-B30', 'kemasan' => 30, 'satuan' => 'KG', 'protein' => 32, 'nama_produk' => 'PIA SAFIR-3', 'harga_jual' => 395000.00, 'gambar' => 'images/pakan7.jpg'],
            ['kode_produk' => '9082/2-B30', 'kemasan' => 30, 'satuan' => 'KG', 'protein' => 28, 'nama_produk' => 'PIA RUBY HG 2', 'harga_jual' => 350000.00, 'gambar' => 'images/pakan8.jpg'],
            ['kode_produk' => '9082/3-B30', 'kemasan' => 30, 'satuan' => 'KG', 'protein' => 28, 'nama_produk' => 'PIA RUBY HG 3', 'harga_jual' => 345000.00, 'gambar' => 'images/pakan9.jpg'],
            ['kode_produk' => '9021/3-B30', 'kemasan' => 30, 'satuan' => 'KG', 'protein' => 22, 'nama_produk' => 'PIA JADE -3', 'harga_jual' => 285000.00, 'gambar' => 'images/pakan10.jpg'],
            ['kode_produk' => '9022/3-B30', 'kemasan' => 30, 'satuan' => 'KG', 'protein' => 16, 'nama_produk' => 'PIA NEO-3', 'harga_jual' => 220000.00, 'gambar' => 'images/pakan11.jpg'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pakan');
    }
};
