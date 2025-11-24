<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV. Sumber Lumintu</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://kit.fontawesome.com/a2e0d3b6e5.js" crossorigin="anonymous"></script>
</head>
<body>
    <header style="padding: 10px 30px 10px 30px">
        <nav class="navbar">
            <div class="logo">
                <span class="sumber">Sumber</span>
                <span class="lumintu">Lumintu</span>
            </div>
            <ul class="nav-links">
                <li><a href="/">Beranda</a></li>
                <li><a href="/pakan">Pakan Ikan</a></li>
                <li><a href="/frozen">Frozen Food</a></li>
                <li><a href="/kontak">Kontak Kami</a></li>
                <li><a href="/tentang">Tentang Kami</a></li>
                <li><a href="#"><i class="fa fa-user"></i> Login</a></li>
            </ul>
        </nav>
    </header>

    <main style="padding: 0px 0px 0px 0px">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-logo">
                <div class="logo">
                    <span class="sumber">Sumber</span>
                    <span class="lumintu">Lumintu</span>
                </div>
                <p>CV. Sumber Lumintu berdiri sejak 2018, berfokus pada tiga bidang utama: konstruksi, pakan ikan, dan frozen food.</p>
            </div>

            <div class="footer-nav">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="/">Beranda</a></li>
                    <li><a href="/pakan">Pakan Ikan</a></li>
                    <li><a href="/frozen">Frozen Food</a></li>
                    <li><a href="/tentang">Tentang Kami</a></li>
                    <li><a href="/kontak">Kontak Kami</a></li>
                </ul>
            </div>

            <div class="footer-kontak">
                <h4>Kontak Kami</h4>
                <p><strong>Kantor :</strong><br>Jalan Griya Mukti Sejahtera Blok R-30, RT.06 Kel. Gunung Lingai, Kec. Sungai Pinang, Kota Samarinda, Kalimantan Timur</p>
                <p><strong>Gudang Pakan & Frozen:</strong><br>Jl. Bayur, Samarinda</p>
                <p><i class="fa fa-phone"></i> 0823-5450-6845</p>
                <p><i class="fa fa-envelope"></i> sumberlumintu18@gmail.com</p>
            </div>

            <div class="footer-sosmed">
                <h4>Ikuti Kami</h4>
                <div class="sosmed-icons">
                    <a href="#" class="sosmed"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="sosmed"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="sosmed"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" class="sosmed"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 CV. Sumber Lumintu. Semua Hak Dilindungi.</p>
        </div>
    </footer>
</body>
<script>
let slides = document.querySelectorAll('.hero-slider .slide');
let currentSlide = 0;
setInterval(() => {
    slides[currentSlide].classList.remove('active');
    currentSlide = (currentSlide + 1) % slides.length;
    slides[currentSlide].classList.add('active');
}, 5000);
</script>
</html>
