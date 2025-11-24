@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section class="hero-slider">
    <div class="slide active" style="background-image: url('{{ asset('images/slide1.jpg') }}'); ">
        <div class="hero-caption">
            <h1>Membangun dengan Integritas dan Kualitas</h1>
            <p>Sejak 2018, CV. Sumber Lumintu menghadirkan solusi konstruksi, pakan ikan, dan frozen food terpercaya di Kalimantan Timur.</p>
        </div>
    </div>
    <div class="slide" style="background-image: url('{{ asset('images/slide2.jpg') }}');">
        <div class="hero-caption">
            <h1>Dedikasi dalam Setiap Proyek</h1>
            <p>Kami telah menyelesaikan lebih dari 20 proyek hunian dan komersial dengan ketepatan dan keandalan tinggi.</p>
        </div>
    </div>
    <div class="slide" style="background-image: url('{{ asset('images/slide3.jpg') }}');">
        <div class="hero-caption">
            <h1>Mendukung Kesejahteraan dan Kemandirian Lokal</h1>
            <p>Melalui produk pakan ikan dan frozen food berkualitas untuk masyarakat Samarinda dan sekitarnya.</p>
        </div>
    </div>
</section>

<!-- Company Stats -->
<section class="company-stats">
    <div class="stat-item">
        <h2>2018</h2>
        <p>Tahun Berdiri</p>
    </div>
    <div class="stat-item">
        <h2>20+</h2>
        <p>Jumlah Karyawan</p>
    </div>
    <div class="stat-item">
        <h2>20+</h2>
        <p>Proyek Terselesaikan</p>
    </div>
</section>

<!-- Tentang Kami -->
<section class="about-company">
    <div class="about-text">
        <h2>Tentang CV. Sumber Lumintu</h2>
        <p>CV. Sumber Lumintu adalah perusahaan lokal di Samarinda, Kalimantan Timur, yang bergerak di tiga bidang utama: konstruksi, pakan ikan, dan frozen food. Berdiri sejak 2018 di bawah kepemimpinan Arif Setiawan, kami berkomitmen menghadirkan solusi terbaik dengan kualitas dan presisi tinggi.</p>
        <p>Dengan pengalaman dan tim yang solid, kami terus tumbuh untuk menjadi mitra terpercaya bagi klien individu maupun korporasi di berbagai sektor.</p>
    </div>
    <div class="about-image">
        <img src="{{ asset('images/about.jpg') }}" alt="Tentang Sumber Lumintu">
    </div>
</section>

<!-- Layanan Kami -->
<section class="services">
    <h2>Layanan Kami</h2>
    <div class="service-cards">
        <div class="service-card">
            <img src="{{ asset('images/construction.jpg') }}" alt="Konstruksi">
            <h3>Konstruksi</h3>
            <p>Melayani proyek hunian, bangunan komersial, jalan, dan drainase dengan ketelitian dan kontrol kualitas tinggi.</p>
        </div>
        <div class="service-card">
            <img src="{{ asset('images/fishfeed.jpg') }}" alt="Pakan Ikan">
            <h3>Pakan Ikan</h3>
            <p>Menyediakan pakan ikan berkualitas tinggi yang mendukung pertumbuhan ikan lebih cepat dan efisien.</p>
        </div>
        <div class="service-card">
            <img src="{{ asset('images/frozen.jpg') }}" alt="Frozen Food">
            <h3>Frozen Food</h3>
            <p>Menawarkan berbagai produk makanan beku yang higienis, segar, dan praktis untuk kebutuhan rumah tangga dan bisnis.</p>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section" style="background-image: url('{{ asset('images/cta-bg.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; color: white; text-align: center; padding: 100px 20px; position: relative;">
    <div class="cta-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0,0,0,0.5);"></div>
    <div class="cta-content" style="position: relative; z-index: 2;">
        <h2 style="font-size: 2rem; margin-bottom: 20px;">Ingin Bekerja Sama?</h2>
        <p style="max-width: 600px; margin: 0 auto 30px;">Kami siap membantu Anda mewujudkan proyek dan kebutuhan bisnis Anda dengan layanan terbaik.</p>
        <a href="/kontak" class="cta-button" style="background-color: #76af61; color: white; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-weight: bold;">Hubungi Kami</a>
    </div>
</section>

@endsection