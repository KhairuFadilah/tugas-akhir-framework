@extends('layouts.app')

@section('content')
<section class="produk">
    <h1>Frozen Food</h1>

    <h2>Bebek</h2>
    <div class="produk-grid">
        @foreach ($produkBebek as $produk)
        <div class="produk-item">
            <img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama_produk }}">
            <h3>{{ $produk->nama_produk }}</h3>
            <p>Satuan: {{ $produk->satuan }}</p>
            <p>Harga: Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
            <p>Status: {{ $produk->keterangan }}</p>
            <button>Pesan</button>
        </div>
        @endforeach
    </div>

    <h2>Ikan</h2>
    <div class="produk-grid">
        @foreach ($produkIkan as $produk)
        <div class="produk-item">
            <img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama_produk }}">
            <h3>{{ $produk->nama_produk }}</h3>
            <p>Satuan: {{ $produk->satuan }}</p>
            <p>Harga: Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
            <p>Status: {{ $produk->keterangan }}</p>
            <button>Pesan</button>
        </div>
        @endforeach
    </div>

    <h2>Ayam</h2>
    <div class="produk-grid">
        @foreach ($produkAyam as $produk)
        <div class="produk-item">
            <img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama_produk }}">
            <h3>{{ $produk->nama_produk }}</h3>
            <p>Satuan: {{ $produk->satuan }}</p>
            <p>Harga: Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
            <p>Status: {{ $produk->keterangan }}</p>
            <button>Pesan</button>
        </div>
        @endforeach
    </div>
</section>
@endsection
