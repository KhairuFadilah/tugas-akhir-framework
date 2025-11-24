@extends('layouts.app')

@section('content')
<section class="tentang">
    <div class="hero-tentang">
        <div class="hero-text">
            <h1>Tentang CV. Sumber Lumintu</h1>
            <p>Sejak 2018, CV. Sumber Lumintu berdiri dengan semangat membangun dari akar lokal untuk memberikan manfaat nyata bagi masyarakat. Kami berfokus pada tiga bidang utama: konstruksi, pakan ikan, dan frozen food. Tiga bidang yang berbeda, namun memiliki satu tujuan: menciptakan hasil kerja yang berkualitas, berkelanjutan, dan bermakna.</p>
        </div>
        <div class="hero-image">
            <img src="{{ asset('images/company_building_placeholder.jpg') }}" alt="Kantor CV. Sumber Lumintu">
        </div>
    </div>

    <div class="divider"></div>

    <div class="section bidang konstruksi">
        <div class="image">
            <img src="{{ asset('images/construction_placeholder.jpg') }}" alt="Proyek Konstruksi">
        </div>
        <div class="text">
            <h2>Bidang Konstruksi</h2>
            <p>Kami berpengalaman dalam pembangunan infrastruktur dan proyek sipil berskala kecil hingga menengah. Dari perumahan, fasilitas publik, hingga bangunan komersial, setiap proyek kami jalankan dengan ketelitian dan tanggung jawab tinggi.</p>
            <p>Tim kami terdiri dari tenaga profesional yang memahami pentingnya kualitas material, efisiensi waktu, dan keselamatan kerja. Kami percaya, konstruksi bukan sekadar membangun fisik, tapi juga membangun kepercayaan jangka panjang dengan klien.</p>
            <!-- <a href="#" class="btn-detail">Lihat Proyek Kami</a> -->
        </div>
    </div>

    <div class="section bidang pakan">
        <div class="text">
            <h2>Bidang Pakan Ikan</h2>
            <p>Melalui divisi pakan ikan, kami menghadirkan produk nutrisi tinggi untuk mendukung pertumbuhan ikan air tawar seperti lele, nila, dan gurame. Setiap formulasi pakan dikembangkan dengan mempertimbangkan kebutuhan nutrisi spesifik, efisiensi pakan, serta dampaknya terhadap lingkungan.</p>
            <p>Produk kami telah digunakan oleh banyak peternak di berbagai daerah yang percaya bahwa pakan berkualitas adalah fondasi keberhasilan budidaya.</p>
            <a href="{{ route('pakan.index') }}" class="btn-detail">Lihat Produk Pakan</a>
        </div>
        <div class="image">
            <img src="{{ asset('images/fish_feed_placeholder.jpg') }}" alt="Pakan Ikan CV. Sumber Lumintu">
        </div>
    </div>

    <div class="section bidang frozen">
        <div class="image">
            <img src="{{ asset('images/frozen_food_placeholder.jpg') }}" alt="Produk Frozen Food">
        </div>
        <div class="text">
            <h2>Bidang Frozen Food</h2>
            <p>Divisi SLFrozen menghadirkan berbagai produk olahan beku seperti ikan, ayam, dan bebek. Kami memproses bahan segar pilihan dengan sistem pendingin modern untuk menjaga cita rasa, tekstur, dan kandungan gizi alami.</p>
            <p>Produk kami cocok untuk kebutuhan rumah tangga, restoran, maupun bisnis kuliner. Kami percaya makanan berkualitas dimulai dari bahan yang terjaga dan proses yang bersih.</p>
            <a href="{{ route('frozen.index') }}" class="btn-detail">Lihat Produk Frozen</a>
        </div>
    </div>

    <div class="divider"></div>

    <div class="visi-misi">
        <h2>Visi & Misi Kami</h2>
        <div class="grid">
            <div class="visi">
                <h3>Visi</h3>
                <p>Menjadi perusahaan lokal yang mampu memberikan dampak ekonomi dan sosial positif melalui inovasi di bidang konstruksi, agribisnis, dan pangan.</p>
            </div>
            <div class="misi">
                <h3>Misi</h3>
                <ul>
                    <li>Mengutamakan kualitas dan kejujuran dalam setiap layanan.</li>
                    <li>Mendukung pertumbuhan ekonomi lokal melalui kemitraan berkelanjutan.</li>
                    <li>Meningkatkan efisiensi dan inovasi di setiap lini usaha.</li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
