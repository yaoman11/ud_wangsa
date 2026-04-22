<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UD Wangsa Jaya Food - Quality Food Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Navbar */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: #ff8c00 !important;
        }

        .nav-link {
            font-weight: 500;
            color: #495057 !important;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #ff8c00 !important;
        }

        .btn-order-nav {
            background: linear-gradient(135deg, #ffa500 0%, #ff8c00 100%);
            color: white !important;
            border-radius: 25px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-order-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 165, 0, 0.4);
        }

        /* Hero Section */
        .hero-section {
            background: url('{{ asset('storage/products/Background_Company_Profile.jpeg') }}') center/cover no-repeat;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 140, 0, 0.85) 0%, rgba(255, 165, 0, 0.75) 100%);
            z-index: 1;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
            z-index: 1;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: white;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            text-shadow: 3px 3px 8px rgba(0,0,0,0.5), 0 0 20px rgba(0,0,0,0.3);
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: white;
            margin-bottom: 2rem;
            font-weight: 400;
            text-shadow: 2px 2px 6px rgba(0,0,0,0.4);
            line-height: 1.8;
        }

        .btn-hero {
            background: white;
            color: #ff8c00;
            border-radius: 30px;
            padding: 1rem 2.5rem;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
            color: #ffa500;
        }

        .hero-image {
            position: relative;
            z-index: 2;
        }

        .hero-image img {
            max-width: 100%;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));
        }

        /* About Section */
        .about-section {
            padding: 100px 0;
            background: #f8f9fa;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: #6c757d;
            margin-bottom: 3rem;
        }

        .about-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            height: 100%;
            transition: transform 0.3s ease;
        }

        .about-card:hover {
            transform: translateY(-10px);
        }

        .about-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #ffa500 0%, #ff8c00 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .about-icon i {
            font-size: 2rem;
            color: white;
        }

        .about-card h4 {
            font-weight: 600;
            color: #333;
            margin-bottom: 1rem;
        }

        .about-card p {
            color: #6c757d;
            line-height: 1.8;
        }

        /* History Section */
        .history-section {
            padding: 100px 0;
            background: white;
        }

        .history-content {
            padding: 2rem;
        }

        .history-content p {
            color: #6c757d;
            line-height: 2;
            font-size: 1.05rem;
        }

        .history-image {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .history-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .stats-box {
            background: white;
            border-radius: 15px;
            padding: 1.5rem 1rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
            border: 2px solid #ffa500;
        }

        .stats-box h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.25rem;
            background: linear-gradient(135deg, #ffa500 0%, #ff8c00 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stats-box p {
            font-size: 0.85rem;
            font-weight: 600;
            color: #495057;
            margin: 0;
        }

        /* Products Section */
        .products-section {
            padding: 100px 0;
            background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
        }

        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-10px);
        }

        .product-image {
            height: 200px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image i {
            font-size: 4rem;
            color: white;
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-info h5 {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .product-info p {
            color: #6c757d;
            font-size: 0.9rem;
        }

        /* CTA Section */
        .cta-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #ffa500 0%, #ff8c00 100%);
            text-align: center;
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
        }

        .cta-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
        }

        .btn-cta {
            background: white;
            color: #ff8c00;
            border-radius: 30px;
            padding: 1rem 3rem;
            font-weight: 700;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
            color: #ffa500;
        }

        /* Footer */
        .footer {
            background: #1a1a2e;
            color: white;
            padding: 60px 0 30px;
        }

        .footer h5 {
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .footer p, .footer a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            line-height: 2;
        }

        .footer a:hover {
            color: #ffa500;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            margin-top: 2rem;
            text-align: center;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            margin-right: 0.5rem;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: #ffa500;
            transform: translateY(-3px);
        }

        .social-icons i {
            font-size: 1.2rem;
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .cta-title {
                font-size: 2rem;
            }

            .stats-box h2 {
                font-size: 1.75rem;
            }

            .stats-box p {
                font-size: 0.75rem;
            }

            .stats-box {
                padding: 1rem 0.5rem;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-box-seam-fill me-2"></i>UD Wangsa Jaya
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#home">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#history">Sejarah</a></li>
                    <li class="nav-item"><a class="nav-link" href="#products">Produk</a></li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-order-nav" href="{{ route('public.order') }}">
                            <i class="bi bi-cart-fill me-1"></i> Pesan Sekarang
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">Produk Makanan Unggulan</h1>
                    <p class="hero-subtitle">
                        Produsen madu krisna dan sirup cap semut berkualitas sejak tahun 2000. Dipercaya oleh ratusan toko kelontong, warung makan, dan pelanggan setia di seluruh wilayah Surabaya dan sekitarnya.
                    </p>
                    <a href="{{ route('public.order') }}" class="btn btn-hero">
                        <i class="bi bi-cart-plus me-2"></i>Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="about">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Mengapa Memilih Kami?</h2>
                <p class="section-subtitle">Lebih dari 25 tahun pengalaman dalam industri makanan olahan</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="about-card">
                        <div class="about-icon">
                            <i class="bi bi-award"></i>
                        </div>
                        <h4>Kualitas Terjamin</h4>
                        <p>Produk kami dibuat dengan bahan-bahan pilihan dan proses produksi yang higienis. Madu krisna dan sirup cap semut kami memiliki cita rasa khas yang telah dipercaya selama lebih dari dua dekade.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="about-card">
                        <div class="about-icon">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h4>Pengiriman Cepat</h4>
                        <p>Tim distribusi kami siap mengantar pesanan ke toko kelontong, warung makan, dan pelanggan tetap di wilayah Surabaya dan sekitarnya dengan cepat dan tepat waktu.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="about-card">
                        <div class="about-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4>Terpercaya & Handal</h4>
                        <p>Berdiri sejak 18 Maret 2000, UD Wangsa Jaya Food telah menjadi mitra terpercaya bagi pelaku usaha kuliner. Dikelola langsung oleh pemilik dengan tim yang profesional.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- History Section -->
    <section class="history-section" id="history">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="history-image">
                        <img src="{{ asset('storage/products/Sejarah.jpeg') }}" alt="Sejarah UD Wangsa Jaya Food">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="history-content">
                        <h2 class="section-title">Sejarah Kami</h2>
                        <p>
                            UD Wangsa Jaya Food didirikan pada tanggal 18 Maret 2000 di Kota Surabaya. Berawal dari usaha kecil-kecilan, kini kami telah berkembang menjadi produsen makanan olahan yang dipercaya banyak pelanggan.
                        </p>
                        <p>
                            Perusahaan kami bergerak di bidang industri makanan dengan produk unggulan berupa madu krisna dan sirup cap semut dengan berbagai varian rasa. Produk-produk kami dipasarkan kepada toko kelontong, warung makan, serta pelanggan tetap.
                        </p>
                        <p>
                            Dalam menjalankan operasionalnya, UD Wangsa Jaya Food dikelola langsung oleh pemilik dengan dibantu beberapa pegawai yang terbagi pada bagian produksi, pengemasan, dan distribusi untuk memastikan kualitas dan pelayanan terbaik.
                        </p>
                        <div class="row mt-4">
                            <div class="col-4">
                                <div class="stats-box">
                                    <h2>25+</h2>
                                    <p>Tahun Pengalaman</p>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stats-box">
                                    <h2>500+</h2>
                                    <p>Pelanggan Puas</p>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stats-box">
                                    <h2>2</h2>
                                    <p>Produk Unggulan</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section" id="products">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Produk Unggulan Kami</h2>
                <p class="section-subtitle">Madu krisna dan sirup cap semut berkualitas tinggi dengan berbagai varian rasa</p>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image" style="background: #fff; padding: 0;">
                            <img src="{{ asset('storage/products/Produk1.jpeg') }}" alt="Madu Krisna" style="width: 100%; height: 200px; object-fit: cover;">
                        </div>
                        <div class="product-info">
                            <h5>Madu Krisna</h5>
                            <p>Madu alami dengan kualitas terbaik yang manis dan menyehatkan untuk keluarga.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image" style="background: #fff; padding: 0;">
                            <img src="{{ asset('storage/products/Produk2.jpeg') }}" alt="Sirup Cap Semut" style="width: 100%; height: 200px; object-fit: cover;">
                        </div>
                        <div class="product-info">
                            <h5>Sirup Cap Semut</h5>
                            <p>Sirup cap semut dengan rasa manis dan segar.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title">Siap Memesan?</h2>
            <p class="cta-subtitle">Hubungi kami sekarang atau pesan langsung melalui form pemesanan online!</p>
            <a href="{{ route('public.order') }}" class="btn btn-cta">
                <i class="bi bi-cart-check-fill me-2"></i>Pesan Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5><i class="bi bi-box-seam-fill me-2"></i>UD Wangsa Jaya Food</h5>
                    <p>Produsen kecap manis dan sirup berkualitas sejak tahun 2000. Berlokasi di Surabaya, melayani toko kelontong, warung makan, dan pelanggan setia.</p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-whatsapp"></i></a>
                        <a href="#"><i class="bi bi-envelope"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h5>Menu</h5>
                    <p><a href="#home">Beranda</a></p>
                    <p><a href="#about">Tentang Kami</a></p>
                    <p><a href="#products">Produk</a></p>
                    <p><a href="{{ route('public.order') }}">Pemesanan</a></p>
                </div>
                <div class="col-lg-3 col-md-4 mb-4 mb-md-0">
                    <h5>Kontak Kami</h5>
                    <p><i class="bi bi-geo-alt me-2"></i>Surabaya, Jawa Timur</p>
                    <p><i class="bi bi-telephone me-2"></i>+62 123 456 7890</p>
                    <p><i class="bi bi-envelope me-2"></i>info@wangsajaya.com</p>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h5>Jam Operasional</h5>
                    <p>Senin - Jumat: 08:00 - 17:00</p>
                    <p>Sabtu: 08:00 - 14:00</p>
                    <p>Minggu: Tutup</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 UD Wangsa Jaya Food. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 2px 30px rgba(0, 0, 0, 0.15)';
            } else {
                navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
            }
        });
    </script>

</body>

</html>
