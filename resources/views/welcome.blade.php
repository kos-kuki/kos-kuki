
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kos Kuki | Hunian Nyaman</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #172b3a;
            --cream: #f7f4ed;
            --gold: #b9975b;
            --text: #263746;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        .navbar {
            background: var(--navy);
            padding: 18px 0;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            color: white;
            font-size: 27px;
            font-weight: 700;
            text-decoration: none;
        }

        .nav-link {
            color: #eee !important;
            margin-left: 20px;
        }

        .hero {
            background: var(--navy);
            color: white;
            padding: 110px 0;
            position: relative;
            overflow: hidden;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(40px, 6vw, 66px);
            line-height: 1.2;
        }

        .hero p {
            color: #d0d8dd;
            font-size: 17px;
            max-width: 540px;
        }

        .gold-text {
            color: var(--gold);
        }

        .btn-gold {
            background: var(--gold);
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-gold:hover {
            background: #a58349;
            color: white;
        }

        .hero-decoration {
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
            width: 360px;
            height: 360px;
            position: absolute;
            right: 5%;
            top: 10%;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: var(--navy);
            font-size: 38px;
        }

        .info-card {
            background: white;
            border: 1px solid #eee8dc;
            border-radius: 12px;
            padding: 30px;
            height: 100%;
            transition: .3s;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(23,43,58,.08);
        }

        .icon-box {
            background: #f2eadb;
            color: var(--gold);
            width: 55px;
            height: 55px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .about {
            background: white;
            padding: 85px 0;
        }

        footer {
            background: var(--navy);
            color: #d0d8dd;
            padding: 30px 0;
        }

        @media(max-width: 768px) {
            .hero {
                padding: 75px 0;
            }

            .hero-decoration {
                display: none;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a href="#" class="brand">Kos <span class="gold-text">Kuki.</span></a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link" href="#">Beranda</a>
                <a class="nav-link" href="#tentang">Tentang</a>
                <a class="nav-link" href="#fasilitas">Fasilitas</a>
                <a class="nav-link" href="#kamar">Informasi Kamar</a>
            </div>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="hero-decoration"></div>

    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <p class="gold-text fw-bold mb-3">
                    SELAMAT DATANG DI KOS KUKI
                </p>

                <h1>
                    Hunian Nyaman,<br>
                    <span class="gold-text">Tempat Pulang</span><br>
                    yang Menyenangkan.
                </h1>

                <p class="mt-4 mb-4">
                    Temukan hunian yang nyaman untuk mendukung
                    aktivitas, produktivitas, dan kehidupan sehari-hari Anda.
                </p>

                <a href="#tentang" class="btn-gold">
                    Jelajahi Kos Kuki →
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-5" id="tentang">
    <div class="container py-4">
        <div class="text-center mb-5">
            <p class="gold-text fw-bold">TENTANG KAMI</p>
            <h2 class="section-title">Kenali Kos Kuki</h2>
            <p class="text-muted">
                Informasi hunian dalam satu tempat.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <p class="text-muted fs-5">
                    Kos Kuki merupakan sistem informasi rumah kos
                    yang membantu calon penghuni mengenal hunian,
                    melihat informasi kamar, serta memperoleh
                    informasi fasilitas dengan lebih mudah.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="about" id="fasilitas">
    <div class="container">
        <div class="text-center mb-5">
            <p class="gold-text fw-bold">KENYAMANAN PENGHUNI</p>
            <h2 class="section-title">Informasi Fasilitas</h2>
            <p class="text-muted">
                Kenali fasilitas yang tersedia di Kos Kuki.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card">
                    <div class="icon-box">⌂</div>
                    <h5 class="fw-bold">Informasi Kamar</h5>
                    <p class="text-muted mb-0">
                        Lihat informasi dan detail kamar kos.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <div class="icon-box">✦</div>
                    <h5 class="fw-bold">Fasilitas Kos</h5>
                    <p class="text-muted mb-0">
                        Kenali fasilitas yang disediakan untuk penghuni.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <div class="icon-box">♡</div>
                    <h5 class="fw-bold">Layanan Penghuni</h5>
                    <p class="text-muted mb-0">
                        Sistem informasi untuk membantu kebutuhan penghuni.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" id="kamar">
    <div class="container py-4 text-center">
        <p class="gold-text fw-bold">PILIH HUNIAN ANDA</p>
        <h2 class="section-title">Informasi Kamar Kos</h2>
        <p class="text-muted mt-3">
            Informasi kamar akan ditampilkan di sini setelah
            data kamar terhubung dengan sistem.
        </p>
    </div>
</section>

<footer>
    <div class="container text-center">
        <h4 class="brand mb-3">Kos <span class="gold-text">Kuki.</span></h4>
        <p class="mb-2">Sistem Informasi Manajemen Rumah Kos Berbasis Web</p>
        <small>© {{ date('Y') }} Kos Kuki. All Rights Reserved.</small>
    </div>
</footer>

</body>
</html>
