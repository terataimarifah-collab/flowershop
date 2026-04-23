<?php
require 'koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Fungsi untuk mendapatkan jumlah item di keranjang (untuk badge)
$cart_count = count($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Floresia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #8B5CF6;
            --primary-dark: #7C3AED;
            --secondary: #EC4899;
            --accent: #10B981;
            --text-dark: #1F2937;
            --text-light: #6B7280;
            --bg-main: #FDF4FF;
            --bg-card: #FFFFFF;
            --border: #E5E7EB;
            --shadow-sm: 0 2px 8px rgba(139, 92, 246, 0.08);
            --shadow-md: 0 4px 16px rgba(139, 92, 246, 0.12);
            --shadow-lg: 0 10px 30px rgba(139, 92, 246, 0.15);
            --radius: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-main);
            color: var(--text-dark);
            overflow-x: hidden;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 60px;
            position: sticky;
            top: 0;
            box-shadow: var(--shadow-md);
            z-index: 100;
        }

        header .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Playfair Display', serif;
            text-decoration: none;
            color: white;
        }

        header .logo i {
            font-size: 1.8rem;
        }

        header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 0;
        }

        nav a.active {
            border-bottom: 2px solid white;
        }

        nav a:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .header-icons {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .header-icons a {
            color: white;
            text-decoration: none;
            position: relative;
        }

        .header-icons i {
            font-size: 1.3rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .header-icons i:hover {
            transform: scale(1.1);
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -10px;
            background: var(--secondary);
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.7rem;
            font-weight: 600;
            line-height: 1;
        }

        /* HAMBURGER */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 5px;
            margin-left: 20px; /* Jarak antara ikon keranjang dan hamburger */
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: white;
            border-radius: 3px;
            transition: var(--transition);
        }

        /* MOBILE MENU */
        .mobile-menu {
            display: none;
            position: fixed;
            top: 60px; /* Sesuaikan dengan tinggi header mobile */
            left: 0;
            right: 0;
            background: var(--bg-card); /* Warna latar putih agar kontras */
            box-shadow: var(--shadow-lg);
            z-index: 99;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, border-top 0.3s ease;
            border-top: 2px solid var(--primary); /* Garis pemisah */
        }

        .mobile-menu.active {
            max-height: 400px;
            display: block; /* Pastikan menu muncul */
        }

        .mobile-menu nav {
            flex-direction: column;
            padding: 10px 0; /* Kurangi padding atas/bawah */
            gap: 0;
        }

        .mobile-menu nav a {
            color: var(--text-dark);
            padding: 15px 25px; /* Tambah padding samping */
            border-bottom: 1px solid var(--border);
            width: 100%;
            transition: background-color 0.2s ease;
        }
        
        .mobile-menu nav a:hover {
            background-color: var(--bg-main); /* Efek hover */
            transform: none; /* Hilangkan transform Y */
            opacity: 1;
        }

        .mobile-menu nav a.active {
            color: var(--primary);
            font-weight: 600;
            border-left: 5px solid var(--primary); /* Penanda halaman aktif yang lebih jelas */
            border-bottom: 1px solid var(--border); /* Pertahankan border bawah */
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(rgba(139, 92, 246, 0.1), rgba(236, 72, 153, 0.1)),
                        url('https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=1200&auto=format') center/cover no-repeat;
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 80px 20px;
            position: relative;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(1px);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.2rem;
            color: var(--text-dark);
            font-weight: 400;
        }

        /* STORY SECTION */
        .story-section {
            padding: 80px 60px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .story-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            margin-bottom: 60px;
        }
        
        .story-grid:nth-child(2) {
            /* Logika Pembalikan untuk Desktop */
            direction: rtl; 
        }

        .story-image {
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            direction: ltr; /* Penting untuk mengabaikan direction: rtl; parent */
        }

        .story-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            transition: var(--transition);
        }

        .story-image:hover img {
            transform: scale(1.05);
        }

        .story-content {
            direction: ltr; /* Penting untuk mengabaikan direction: rtl; parent */
        }
        
        .story-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--text-dark);
            margin-bottom: 20px;
        }

        .story-content p {
            font-size: 1.05rem;
            color: var(--text-light);
            margin-bottom: 15px;
            line-height: 1.8;
        }

        /* VALUES SECTION */
        .values-section {
            background: white;
            padding: 80px 60px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            color: var(--text-dark);
            margin-bottom: 15px;
        }

        .section-title p {
            font-size: 1.1rem;
            color: var(--text-light);
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .value-card {
            background: var(--bg-main);
            padding: 40px 30px;
            border-radius: var(--radius);
            text-align: center;
            transition: var(--transition);
            border: 1px solid var(--border);
        }

        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .value-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2rem;
            color: white;
        }

        .value-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--text-dark);
            margin-bottom: 15px;
        }

        .value-card p {
            color: var(--text-light);
            line-height: 1.7;
        }

        /* TEAM SECTION */
        .team-section {
            padding: 80px 60px;
            background: var(--bg-main);
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .team-card {
            background: white;
            border-radius: var(--radius);
            overflow: hidden;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .team-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .team-image {
            width: 100%;
            height: 280px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            color: white;
        }
        
        .team-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .team-info {
            padding: 25px;
        }

        .team-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .team-info p {
            color: var(--primary);
            font-weight: 500;
            margin-bottom: 15px;
        }

        .team-social {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .team-social a {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: var(--bg-main);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            transition: var(--transition);
        }

        .team-social a:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }

        /* CTA SECTION */
        .cta-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 80px 60px;
            text-align: center;
            color: white;
        }

        .cta-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            margin-bottom: 20px;
        }

        .cta-content p {
            font-size: 1.2rem;
            margin-bottom: 35px;
            opacity: 0.95;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-white, .btn-outline {
            padding: 14px 35px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap; /* Penting untuk mobile: pastikan teks tidak memotong */
        }

        .btn-white {
            background: white;
            color: var(--primary);
            border: none;
        }

        .btn-white:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-outline:hover {
            background: white;
            color: var(--primary);
        }

        /* FOOTER */
        footer {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: white;
            padding: 50px 60px 30px;
            margin-top: auto;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            margin-bottom: 20px;
        }

        .footer-section p, .footer-section a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            display: block;
            margin-bottom: 12px;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .footer-section a:hover {
            color: white;
            transform: translateX(5px);
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            color: white;
        }

        .social-links a:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 25px;
            text-align: center;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.85);
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            header, .story-section, .values-section, .team-section, .cta-section, footer {
                padding-left: 40px;
                padding-right: 40px;
            }
        }

        @media (max-width: 768px) {
            /* === HEADER MOBILE OPTIMIZATION === */
            header {
                padding: 12px 20px;
                height: 60px; /* Atur tinggi tetap */
            }
            
            header nav {
                display: none;
            }

            .hamburger {
                display: flex;
            }

            .header-icons {
                /* Atur ulang untuk menampung hamburger */
                gap: 15px; 
            }
            
            header .logo h1 {
                font-size: 1.4rem; 
            }
            
            header .logo i {
                font-size: 1.5rem;
            }
            
            .header-icons i {
                font-size: 1.2rem; 
            }
            
            /* Ganti top mobile-menu agar menempel di bawah header */
             .mobile-menu {
                top: 60px;
             }

            /* === CONTENT MOBILE OPTIMIZATION === */
            .hero {
                min-height: auto;
                padding: 60px 20px;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .story-section {
                padding: 50px 20px;
            }

            .story-grid {
                grid-template-columns: 1fr; /* Stack di mobile */
                gap: 40px;
            }

            .story-grid:nth-child(2) {
                /* BATALKAN RTL di mobile dan gunakan flex-direction: column-reverse */
                direction: ltr; 
                display: flex;
                flex-direction: column-reverse; /* Memastikan Gambar tetap di bawah konten saat dibalik */
            }

            .story-image img {
                height: 300px;
            }

            .story-content h2 {
                font-size: 2rem;
            }

            .story-content p {
                font-size: 1rem;
            }

            .values-section, .team-section, .cta-section {
                padding: 50px 20px;
            }

            .section-title {
                margin-bottom: 40px; /* Kurangi jarak bawah */
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .values-grid {
                grid-template-columns: 1fr; /* Stack card nilai */
            }
            
            .team-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); /* Atur ulang untuk 2 kolom atau lebih */
            }

            .cta-content h2 {
                font-size: 2rem;
            }

            .cta-content p {
                font-size: 1rem;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-white, .btn-outline {
                width: 100%;
                justify-content: center;
            }

            footer {
                padding: 35px 20px 20px;
            }
            
            .footer-content {
                grid-template-columns: 1fr; /* Stack footer section */
            }
        }
        
        @media (max-width: 480px) {
            /* Styles yang lebih spesifik untuk layar sangat kecil */
            .hero h1 {
                font-size: 1.8rem;
            }
            .story-content h2 {
                font-size: 1.75rem;
            }
            .section-title h2 {
                font-size: 1.75rem;
            }
            .cta-content h2 {
                font-size: 1.75rem;
            }
            
            /* Pastikan logo tidak terlalu besar */
            header .logo h1 {
                font-size: 1.2rem; 
            }
            
            header .logo i {
                font-size: 1.3rem;
            }
            
            .header-icons i {
                font-size: 1.1rem;
            }
            
            .hamburger {
                gap: 4px;
            }
            
            .hamburger span {
                width: 20px;
                height: 2px;
            }
        }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="logo">
        <i class="fas fa-flower-tulip"></i>
        <h1>Floresia</h1>
    </a>
    <nav>
        <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
        <a href="kategori.php"><i class="fas fa-box"></i> Produk</a>
        <a href="tentang.php" class="active"><i class="fas fa-info-circle"></i> Tentang</a>
        <a href="login.php"><i class="fas fa-user"></i> Akun</a>
    </nav>
    <div style="display: flex; align-items: center;">
        <div class="header-icons">
            <a href="#">
                <i class="fas fa-search"></i>
            </a>
            <a href="cart.php">
                <i class="fas fa-shopping-cart"></i><span class="cart-badge"><?= $cart_count ?></span>
            </a>
        </div>
        <div class="hamburger" onclick="toggleMobileMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</header>

<div class="mobile-menu" id="mobileMenu">
    <nav>
        <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
        <a href="kategori.php"><i class="fas fa-box"></i> Produk</a>
        <a href="tentang.php" class="active"><i class="fas fa-info-circle"></i> Tentang</a>
        <a href="login.php"><i class="fas fa-user"></i> Akun</a>
    </nav>
</div>

<main>
    <section class="hero">
        <div class="hero-content">
            <h1>Tentang Floresia</h1>
            <p>Menghadirkan keindahan dan kebahagiaan melalui setiap rangkaian bunga</p>
        </div>
    </section>

    <section class="story-section">
        <div class="story-grid">
            <div class="story-image">
                <img src="https://media.istockphoto.com/id/1777254614/id/foto/toko-bunga-di-tempat-kerja-wanita-membuat-dekorasi-bunga-musim-gugur.jpg?s=612x612&w=0&k=20&c=NQvGpzjoFUi89ZluwTTDbeVcQEIIwq179fcP3sZbk3Q=" alt="Floresia Story - Seorang Florist Merangkai Bunga">
            </div>
            <div class="story-content">
                <h2>Cerita Kami</h2>
                <p>Floresia lahir dari sebuah mimpi sederhana: berbagi keindahan yang abadi dari bunga. Sejak 2020, kami telah berkomitmen untuk menjadi perangkai momen spesial Anda. Kami percaya bahwa setiap bunga memiliki cerita, dan kami berdedikasi untuk menyampaikannya dengan sempurna.</p>
                <p>Setiap rangkaian dibuat dengan sentuhan hati dan keahlian, menggunakan bunga-bunga segar berkualitas premium yang dipilih langsung dari petani lokal terbaik.</p>
            </div>
        </div>

        <div class="story-grid"> 
            <div class="story-image">
                <img src="https://media.istockphoto.com/id/1364882145/id/foto/tepat-di-atas-dekat-toko-bunga-wanita-cina-asia-pemilik-usaha-kecil-cwrapping-bunga-buket-di.jpg?s=612x612&w=0&k=20&c=SSU645OQ1cTGHrvCwKbxXtr1M3nf2-dxEjTgW9TWRF8=" alt="Floresia Mission - Buket Bunga Berwarna Cerah">
            </div>
            <div class="story-content">
                <h2>Misi Kami</h2>
                <p>Kami hadir untuk lebih dari sekadar menjual bunga. Misi utama kami adalah menghadirkan kebahagiaan, ekspresi cinta, dan apresiasi yang mendalam melalui setiap helai kelopak. Kami ingin menjadi mitra terpercaya Anda dalam merayakan kehidupan, mulai dari ulang tahun, hari jadi, hingga momen duka cita.</p>
                <p>Kami menjamin pelayanan yang tulus dan produk yang berkualitas yang akan selalu melampaui harapan Anda.</p>
            </div>
        </div>
    </section>

    <section class="values-section">
        <div class="section-title">
            <h2>Nilai-Nilai Kami</h2>
            <p>Prinsip yang memandu setiap langkah kami dalam merangkai keindahan</p>
        </div>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">
                    <i class="fas fa-seedling"></i> 
                </div>
                <h3>Kesegaran Terjamin</h3>
                <p>Kami hanya menggunakan bunga yang baru dipetik, diolah, dan dikirim pada hari yang sama untuk menjamin kesegaran dan daya tahan maksimal.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <i class="fas fa-wand-magic-sparkles"></i> 
                </div>
                <h3>Desain Kreatif</h3>
                <p>Florist ahli kami selalu mengikuti tren terbaru dan mempertahankan sentuhan personal, menciptakan rangkaian bunga yang unik dan memukau.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <i class="fas fa-truck-fast"></i> 
                </div>
                <h3>Pengiriman Cepat</h3>
                <p>Kami menawarkan layanan pengiriman yang andal dan cepat, memastikan karangan bunga Anda tiba tepat waktu dan dalam kondisi sempurna.</p>
            </div>
        </div>
    </section>

    <section class="team-section">
        <div class="section-title">
            <h2>Tim Kami</h2>
            <p>Florist dan Staf Profesional di balik setiap rangkaian indah Floresia</p>
        </div>
        <div class="team-grid">
            <div class="team-card">
                <div class="team-image">
                    <img src="https://media.istockphoto.com/id/1204670905/id/foto/wanita-memegang-buket-musim-semi-mawar-merah-muda-lembut-tulip-dan-anyelir-yang-dihiasi-dengan.jpg?s=612x612&w=0&k=20&c=SW44RgFVCsHUxAxgzQYevcS6DhysuvaeBRQmubnFGIs=" alt="Foto Sarah Wijaya, Founder & CEO">
                </div>
                <div class="team-info">
                    <h3>Teratai Ma'rifah</h3>
                    <p>Founder & CEO</p>
                    <div class="team-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="team-card">
                <div class="team-image">
                    <img src="https://media.istockphoto.com/id/1083412338/id/foto/mengatur-dekorasi-rompi-bunga-buatan-di-rumah-wanita-muda-penjual-bunga-bekerja-membuat.jpg?s=612x612&w=0&k=20&c=Wl2Ns8ByZYj9apa-jkBzxg4FkPvDyUHk7egqDTWbBNs=" alt="Foto Dimas Pratama, Head Florist">
                </div>
                <div class="team-info">
                    <h3>Dimas Pratama</h3>
                    <p>Head Florist</p>
                    <div class="team-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="team-card">
                <div class="team-image">
                    <img src="https://media.istockphoto.com/id/2151702593/id/foto/buket-indah-dengan-bunga-peony-di-tangan-wanita-konsep-toko-bunga-buket-potongan-segar-yang.jpg?s=612x612&w=0&k=20&c=t7wEIy7V_k38HZ8jVN6pXWHgkOCjTtJc_84SeECjLRw=" alt="Foto Anisa Rahman, Customer Service Lead">
                </div>
                <div class="team-info">
                    <h3>Anisa Rahman</h3>
                    <p>Customer Service Lead</p>
                    <div class="team-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="cta-content">
            <h2>Siap Memesan Bunga Impian Anda?</h2>
            <p>Hubungi kami sekarang dan biarkan kami membantu mewujudkan momen spesial Anda</p>
            <div class="cta-buttons">
                <a href="kategori.php" class="btn-white">
                    <i class="fas fa-shopping-bag"></i> Lihat Produk
                </a>
                <a href="https://wa.me/6282288964095" target="_blank" class="btn-outline">
                    <i class="fab fa-whatsapp"></i> Hubungi WhatsApp
                </a>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="footer-content">
        <div class="footer-section">
            <h3><i class="fas fa-flower-tulip"></i> Floresia</h3>
            <p>Menghadirkan keindahan dan kebahagiaan melalui rangkaian bunga segar berkualitas premium untuk setiap momen spesial Anda.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="https://wa.me/6282288964095" target="_blank"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>
        <div class="footer-section">
            <h3>Tautan Cepat</h3>
            <a href="index.php">Beranda</a>
            <a href="kategori.php">Katalog Produk</a>
            <a href="tentang.php">Tentang Kami</a>
            <a href="#">Cara Pemesanan</a>
            <a href="#">Kebijakan Privasi</a>
        </div>
        <div class="footer-section">
            <h3>Hubungi Kami</h3>
            <p><i class="fas fa-map-marker-alt"></i> Batam, Kepulauan Riau</p>
            <p><i class="fas fa-phone"></i> +62 822-8896-4095</p>
            <p><i class="fas fa-envelope"></i> info@floresia.com</p>
            <p><i class="fas fa-clock"></i> Senin - Minggu: 08.00 - 21.00 WIB</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2025 Floresia. Hak Cipta Dilindungi.</p>
    </div>
</footer>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        const header = document.querySelector('header');
        
        // Toggle class 'active' untuk menampilkan/menyembunyikan menu
        menu.classList.toggle('active');
        
        // Mengatur box-shadow header saat menu terbuka/tertutup
        if (menu.classList.contains('active')) {
            header.style.boxShadow = 'none'; 
            document.body.style.overflow = 'hidden'; // Nonaktifkan scroll saat menu terbuka
        } else {
            header.style.boxShadow = 'var(--shadow-md)';
            document.body.style.overflow = 'auto'; // Aktifkan scroll saat menu tertutup
        }
    }
    
    // Opsional: Menutup menu mobile saat ukuran layar berubah (kembali ke desktop)
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            const menu = document.getElementById('mobileMenu');
            menu.classList.remove('active');
            document.body.style.overflow = 'auto';
            document.querySelector('header').style.boxShadow = 'var(--shadow-md)';
        }
    });
</script>
</body>
</html>