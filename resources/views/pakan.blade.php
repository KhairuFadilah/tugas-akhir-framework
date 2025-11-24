@extends('layouts.app')

@section('content')
<section class="produk">
    <h1>Pakan Ikan</h1>
    <div class="produk-grid">
        @foreach ($produks as $produk)
        <div class="produk-item">
            <img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama_produk }}">
            <h3>{{ $produk->nama_produk }}</h3>
            <p>Kode: {{ $produk->kode_produk }}</p>
            <p>Kemasan: {{ $produk->kemasan }} {{ $produk->satuan }}</p>
            <p>Protein: {{ $produk->protein }}%</p>
            <p>Harga: Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}</p>
            <button>Pesan</button>
        </div>
        @endforeach
    </div>
</section>
@endsection
