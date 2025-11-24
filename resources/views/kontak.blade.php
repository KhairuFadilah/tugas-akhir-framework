@extends('layouts.app')

@section('content')
<section class="kontak-page">
    <!-- Info Kontak -->
    <div class="kontak-info">
        <div class="info-box">
            <i class="fa fa-map-marker-alt"></i>
            <div>
                <h3>Alamat Kantor</h3>
                <p>Jalan Griya Mukti Sejahtera Blok R-30, RT.06<br>Kel. Gunung Lingai, Kec. Sungai Pinang, Kota Samarinda, Kalimantan Timur</p>
            </div>
        </div>

        <div class="info-box">
            <i class="fa fa-phone"></i>
            <div>
                <h3>Telepon</h3>
                <p>0823-5450-6845</p>
            </div>
        </div>

        <div class="info-box">
            <i class="fa fa-envelope"></i>
            <div>
                <h3>Email</h3>
                <p>sumberlumintu18@gmail.com</p>
            </div>
        </div>
    </div>

    <!-- Form & Map -->
    <div class="kontak-content">
        <!-- Form -->
        <form class="kontak-form">
            <h2>Kirim Pesan</h2>
            <input type="text" placeholder="Nama Lengkap" required>
            <input type="email" placeholder="Alamat Email" required>
            <textarea placeholder="Tulis pesan Anda..." rows="5" required></textarea>
            <button type="submit">Kirim Pesan</button>
        </form>

        <!-- Google Map -->
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps?q=Jalan%20Griya%20Mukti%20Sejahtera%20Blok%20R-30%20Samarinda&output=embed"
                width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy">
            </iframe>
        </div>
    </div>
</section>
@endsection
