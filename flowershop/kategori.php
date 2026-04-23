<?php
require 'koneksi.php';

// Pastikan koneksi.php mendefinisikan $conn

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Ambil jumlah item di keranjang untuk badge
$cart_count = count($_SESSION['cart']);

// Logika untuk mengambil data produk dari database
// ASUMSI:
// 1. Ada tabel 'produk' dengan kolom: id, nama, harga, gambar, kategori_id, stok
// 2. Ada tabel 'kategori' dengan kolom: id, nama
// 3. Kolom 'gambar' berisi path/URL gambar.

$sql = "SELECT p.id, p.nama, p.harga, p.gambar, k.nama AS kategori 
        FROM produk p
        LEFT JOIN kategori k ON p.kategori_id = k.id
        WHERE p.stok > 0
        ORDER BY p.id DESC"; // Tambahkan ORDER BY agar konsisten
$res = $conn->query($sql);

$produk_data = [];
if ($res) {
    while ($p = $res->fetch_assoc()) {
        $produk_data[] = $p;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Produk - Floresia</title>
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
        }

        /* TOPBAR */
        .topbar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            text-align: center;
            padding: 12px 20px;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .topbar i {
            font-size: 1.1rem;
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
            /* backdrop-filter: blur(10px); /* Dihapus karena kurang universal */
        }

        header .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Playfair Display', serif;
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
            position: relative;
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

        nav a i {
            font-size: 1rem;
        }

        .header-icons {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .header-icons i {
            font-size: 1.3rem;
            cursor: pointer;
            transition: var(--transition);
            position: relative; /* Untuk badge */
        }

        .header-icons i:hover {
            transform: scale(1.1);
        }

        .cart-badge {
            background: var(--secondary);
            color: white;
            border-radius: 12px;
            padding: 2px 8px;
            font-size: 0.75rem;
            font-weight: 600;
            /* margin-left: 4px; */
            position: absolute;
            top: -10px;
            right: -10px;
            min-width: 20px;
            text-align: center;
        }

        /* HAMBURGER MENU */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 5px;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: white;
            border-radius: 3px;
            transition: var(--transition);
        }

        .mobile-menu {
            display: none;
            position: fixed;
            top: 75px; /* Sesuaikan dengan tinggi header */
            left: 0;
            right: 0;
            background: white;
            box-shadow: var(--shadow-lg);
            z-index: 99;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        @media (max-width: 768px) {
            .mobile-menu {
                top: 105px; /* Sesuaikan tinggi header + topbar di mobile */
            }
        }
        

        .mobile-menu.active {
            max-height: 400px;
        }

        .mobile-menu nav {
            flex-direction: column;
            padding: 20px;
            gap: 0;
        }

        .mobile-menu nav a {
            color: var(--text-dark);
            padding: 15px 10px;
            border-bottom: 1px solid var(--border);
            width: 100%;
        }

        .mobile-menu nav a.active {
            color: var(--primary);
            border-bottom: 1px solid var(--primary);
        }

        .mobile-menu nav a:last-child {
            border-bottom: none;
        }

        /* BANNER */
        .banner {
            background: linear-gradient(rgba(139, 92, 246, 0.2), rgba(236, 72, 153, 0.15)),
                    url('https://media.istockphoto.com/id/1203906976/id/foto/latar-belakang-musim-semi-dengan-telur-paskah-di-rumput-hijau-dan-bunga-daffodil.jpg?s=612x612&w=0&k=20&c=zeBB61zbJeAefD8b_OwkiVhk-3cTbh7bYQLm3L8YcyY=') center/cover no-repeat;
            min-height: 350px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: var(--text-dark);
            position: relative;
            padding: 80px 20px;
        }

        .banner::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(2px);
            z-index: 1;
        }

        .banner-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
        }

        .banner h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.2;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .banner p {
            font-size: 1.15rem;
            color: var(--text-light);
            margin-bottom: 30px;
            font-weight: 400;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 50px;
            padding: 14px 32px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
            text-decoration: none; /* Pastikan berfungsi untuk tombol */
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.4);
        }

        /* FILTER KATEGORI */
        .filter-section {
            background: white;
            padding: 30px 60px;
            box-shadow: var(--shadow-sm);
        }

        .filter-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: center; /* Diposisikan di tengah */
        }

        .filter-title i {
            color: var(--primary);
        }

        .filter {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter button {
            border: 2px solid var(--border);
            background: white;
            border-radius: 50px;
            padding: 10px 24px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
            font-size: 0.95rem;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0; /* Hindari pengecilan paksa */
        }

        .filter button i {
            font-size: 0.9rem;
        }

        .filter button:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
        }

        .filter button.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-color: transparent;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
        }

        /* PRODUK SECTION */
        .produk-section {
            padding: 50px 60px 80px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .section-header p {
            font-size: 1rem;
            color: var(--text-light);
        }

        .produk-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 25px;
            justify-items: center;
        }

        .produk-card {
            background: var(--bg-card);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            width: 100%;
            max-width: 300px;
            transition: var(--transition);
            border: 1px solid var(--border);
            position: relative;
        }

        .produk-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .produk-image {
            position: relative;
            overflow: hidden;
            height: 220px;
            background-color: var(--bg-main); /* Placeholder warna latar belakang */
        }

        .produk-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .produk-card:hover img {
            transform: scale(1.08);
        }

        .produk-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: var(--accent);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 1;
        }

        .produk-info {
            padding: 20px;
        }

        .produk-info h3 {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-family: 'Playfair Display', serif;
            min-height: 40px; /* Jaga agar tinggi tetap */
        }

        .produk-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 15px;
            display: block;
        }

        .btn-add {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            font-family: 'Poppins', sans-serif;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
        }

        .btn-add i {
            font-size: 1rem;
        }

        .empty-state {
            grid-column: 1 / -1; /* Mengambil semua kolom di grid */
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
            background: var(--bg-card);
            border-radius: var(--radius);
            margin: 0 auto;
            max-width: 600px;
            box-shadow: var(--shadow-sm);
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        /* FOOTER */
        footer {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: white;
            padding: 50px 60px 30px;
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
            font-weight: 600;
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
            transition: var(--transition);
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
            header, .filter-section, .produk-section, footer {
                padding-left: 40px;
                padding-right: 40px;
            }
            
            .produk-container {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .topbar {
                font-size: 0.85rem;
                padding: 10px 15px;
            }

            header {
                padding: 12px 20px;
            }

            header h1 {
                font-size: 1.4rem;
            }

            header .logo i {
                font-size: 1.5rem;
            }

            header nav {
                display: none;
            }

            .header-icons {
                gap: 15px;
            }

            .hamburger {
                display: flex;
            }

            .mobile-menu {
                display: block;
            }

            .banner {
                min-height: auto;
                padding: 60px 20px;
            }

            .banner h2 {
                font-size: 2.2rem;
                line-height: 1.2;
            }

            .banner p {
                font-size: 1.0rem;
                margin-bottom: 25px;
            }

            .btn-primary {
                padding: 13px 28px;
                font-size: 0.95rem;
            }

            .filter-section {
                padding: 25px 20px;
            }
            
            .filter-title {
                font-size: 1rem;
                margin-bottom: 15px;
            }

            .filter {
                gap: 10px;
            }

            .filter button {
                padding: 9px 18px;
                font-size: 0.9rem;
            }

            .produk-section {
                padding: 35px 20px;
            }

            .section-header h2 {
                font-size: 1.8rem;
            }

            .section-header p {
                font-size: 0.95rem;
            }

            .produk-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .produk-card {
                max-width: 100%;
            }

            .produk-image {
                height: 160px;
            }

            .produk-badge {
                font-size: 0.7rem;
                padding: 5px 10px;
            }

            .produk-info {
                padding: 12px;
            }

            .produk-info h3 {
                font-size: 0.95rem;
                margin-bottom: 6px;
                min-height: 38px;
            }

            .produk-price {
                font-size: 1.1rem;
                margin-bottom: 12px;
            }

            .btn-add {
                padding: 10px 16px;
                font-size: 0.85rem;
            }

            .btn-add i {
                font-size: 0.9rem;
            }

            footer {
                padding: 35px 20px 20px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .footer-section h3 {
                font-size: 1.1rem;
                margin-bottom: 15px;
            }

            .footer-section p, .footer-section a {
                font-size: 0.85rem;
                margin-bottom: 10px;
            }

            .social-links a {
                width: 36px;
                height: 36px;
            }

            .footer-bottom {
                padding-top: 20px;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 480px) {
            .topbar {
                font-size: 0.8rem;
                padding: 8px 10px;
            }

            header {
                padding: 10px 15px;
            }

            header h1 {
                font-size: 1.25rem;
            }

            header .logo i {
                font-size: 1.3rem;
            }

            .hamburger span {
                width: 22px;
                height: 2.5px;
            }

            .mobile-menu {
                top: 105px;
            }

            .mobile-menu nav {
                padding: 15px;
            }

            .mobile-menu nav a {
                padding: 12px 8px;
                font-size: 0.9rem;
            }

            .banner {
                padding: 50px 15px;
            }

            .banner h2 {
                font-size: 1.6rem;
            }

            .banner p {
                font-size: 0.9rem;
                margin-bottom: 20px;
            }

            .btn-primary {
                padding: 12px 24px;
                font-size: 0.9rem;
            }

            .filter-section {
                padding: 20px 15px;
            }

            .filter button {
                padding: 8px 16px;
                font-size: 0.85rem;
            }

            .produk-section {
                padding: 30px 15px;
            }

            .section-header {
                margin-bottom: 25px;
            }

            .section-header h2 {
                font-size: 1.6rem;
            }

            .section-header p {
                font-size: 0.9rem;
            }

            .produk-container {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .produk-card {
                 max-width: 350px; /* Batasi lebar agar tidak terlalu lebar di mobile */
            }

            .produk-image {
                height: 200px;
            }

            .produk-info {
                padding: 14px;
            }

            .produk-info h3 {
                font-size: 1rem;
            }

            .produk-price {
                font-size: 1.2rem;
            }

            .btn-add {
                padding: 11px 18px;
                font-size: 0.9rem;
            }

            footer {
                padding: 30px 15px 20px;
            }

            .footer-section h3 {
                font-size: 1.05rem;
            }

            .footer-section p, .footer-section a {
                font-size: 0.85rem;
            }

            .social-links {
                justify-content: flex-start;
            }

            .footer-bottom {
                font-size: 0.75rem;
                line-height: 1.6;
            }
        }

        @media (max-width: 360px) {
            header h1 {
                font-size: 1.15rem;
            }

            .banner h2 {
                font-size: 1.4rem;
            }

            .banner p {
                font-size: 0.85rem;
            }

            .filter button {
                padding: 7px 14px;
                font-size: 0.8rem;
            }

            .section-header h2 {
                font-size: 1.45rem;
            }

            .produk-info h3 {
                font-size: 0.95rem;
            }

            .produk-price {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>

<div class="topbar">
    <i class="fas fa-shipping-fast"></i>
    <span>Gratis Ongkir untuk pemesanan di atas Rp 500.000</span>
</div>

<header>
    <div class="logo">
        <i class="fas fa-flower-tulip"></i>
        <h1>Floresia</h1>
    </div>
    <nav>
        <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
        <a href="kategori.php" class="active"><i class="fas fa-box"></i> Produk</a>
        <a href="tentang.php"><i class="fas fa-info-circle"></i> Tentang</a>
        <a href="login.php"><i class="fas fa-user"></i> Akun</a>
    </nav>
    <div class="header-icons">
        <a href="search.php" style="color:white;"><i class="fas fa-search"></i></a>
        <a href="cart.php" style="color:white;">
            <i class="fas fa-shopping-cart"><span class="cart-badge"><?= $cart_count ?></span></i>
        </a>
    </div>
    <div class="hamburger" onclick="toggleMobileMenu()">
        <span></span>
        <span></span>
        <span></span>
    </div>
</header>

<div class="mobile-menu" id="mobileMenu">
    <nav>
        <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
        <a href="kategori.php" class="active"><i class="fas fa-box"></i> Produk</a>
        <a href="tentang.php"><i class="fas fa-info-circle"></i> Tentang</a>
        <a href="login.php"><i class="fas fa-user"></i> Akun</a>
    </nav>
</div>

<section class="banner">
    <div class="banner-content">
        <h2>Temukan Bunga Impian Anda</h2>
        <p>Koleksi lengkap rangkaian bunga segar untuk setiap momen spesial</p>
        <button class="btn-primary" onclick="document.querySelector('.produk-section').scrollIntoView({behavior: 'smooth'})">
            <i class="fas fa-arrow-down"></i> Lihat Produk
        </button>
    </div>
</section>

<section class="filter-section">
    <div class="filter-title">
        <i class="fas fa-filter"></i>
        <span>Filter Kategori</span>
    </div>
    <div class="filter" id="productFilter">
        <button class="active" onclick="filterProducts('all', this)">
            <i class="fas fa-th"></i> Semua
        </button>
        <?php
        // Mengambil semua kategori unik dari data produk untuk filter
        $kategori_unik = array_unique(array_column($produk_data, 'kategori'));
        
        // Asumsi: Kita tahu kategori yang ada di DB dan JS filter sesuai
        // Jika ingin dinamis sepenuhnya, ganti hardcode ini dengan loop DB kategori.
        
        // Contoh kategori hardcode sesuai kebutuhan:
        $default_kategori = [
            'Buket' => 'gifts',
            'Gift Box' => 'box-open',
            'Papan Bunga' => 'clipboard',
            'Aromatherapy' => 'spa',
            'Custom Bouquet' => 'magic'
        ];
        
        // Loop kategori yang di hardcode
        foreach ($default_kategori as $nama => $icon):
            $kategori_slug = strtolower(str_replace(' ', '', $nama));
        ?>
            <button onclick="filterProducts('<?= htmlspecialchars($kategori_slug) ?>', this)">
                <i class="fas fa-<?= htmlspecialchars($icon) ?>"></i> <?= htmlspecialchars($nama) ?>
            </button>
        <?php endforeach; ?>

    </div>
</section>

<section class="produk-section">
    <div class="section-header">
        <h2>Koleksi Produk Kami</h2>
        <p>Dipilih dengan cermat untuk momen istimewa Anda</p>
    </div>
    <div class="produk-container">
        <?php if (!empty($produk_data)): ?>
            <?php foreach ($produk_data as $p):
                // ubah nama kategori jadi huruf kecil tanpa spasi biar sama dengan filter JS
                $kategori_slug = strtolower(str_replace(' ', '', $p['kategori']));
            ?>
                <div class="produk-card" data-category="<?= htmlspecialchars($kategori_slug) ?>">
                    <div class="produk-image">
                        <span class="produk-badge">Tersedia</span>
                        <img src="<?= htmlspecialchars($p['gambar']) ?>" 
                             alt="<?= htmlspecialchars($p['nama']) ?>" 
                             onerror="this.src='https://via.placeholder.com/300x220/8B5CF6/fff?text=<?= urlencode($p['nama'] . ' (' . $p['kategori'] . ')') ?>'">
                    </div>
                    <div class="produk-info">
                        <h3><?= htmlspecialchars($p['nama']) ?></h3>
                        <span class="produk-price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                        <form method="post" action="cart.php">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="nama" value="<?= htmlspecialchars($p['nama']) ?>">
                            <input type="hidden" name="harga" value="<?= $p['harga'] ?>">
                            <input type="hidden" name="add" value="1"> <button type="submit" class="btn-add">
                                <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-flower"></i>
                <h3>Belum Ada Produk</h3>
                <p>Produk sedang dalam proses penambahan. Silakan cek kembali nanti 🌸</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<footer>
    <div class="footer-content">
        <div class="footer-section">
            <h3><i class="fas fa-flower-tulip"></i> Floresia</h3>
            <p>Menghadirkan keindahan dan kebahagiaan melalui rangkaian bunga segar berkualitas premium untuk setiap momen spesial Anda.</p>
            <div class="social-links">
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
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
            <p><i class="fas fa-map-marker-alt"></i> Medan, Sumatera Utara</p>
            <p><i class="fas fa-phone"></i> +62 812-3456-7890</p>
            <p><i class="fas fa-envelope"></i> info@floresia.com</p>
            <p><i class="fas fa-clock"></i> Senin - Minggu: 08:00 - 20:00</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2025 <strong>Floresia</strong> | Hadirkan Keindahan yang Bermakna | Made with <i class="fas fa-heart"></i> in Medan</p>
    </div>
</footer>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('active');
        // Tutup menu saat di klik ulang
    }

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        const menu = document.getElementById('mobileMenu');
        const hamburger = document.querySelector('.hamburger');
        const header = document.querySelector('header');
        
        // Cek jika klik di luar menu dan di luar hamburger/header utama
        if (menu.classList.contains('active') && !menu.contains(event.target) && !hamburger.contains(event.target) && !header.contains(event.target)) {
            menu.classList.remove('active');
        }
    });

    // Close mobile menu on link click
    document.querySelectorAll('.mobile-menu nav a').forEach(link => {
        link.addEventListener('click', function() {
            document.getElementById('mobileMenu').classList.remove('active');
        });
    });

    // Filter products
    function filterProducts(category, button) {
        // Remove active class from all buttons
        document.querySelectorAll('#productFilter button').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Add active class to clicked button
        button.classList.add('active');
        
        // Filter products
        const products = document.querySelectorAll('.produk-card');
        let found = false;
        
        products.forEach(product => {
            if (category === 'all' || product.dataset.category === category) {
                product.style.display = 'block';
                found = true;
            } else {
                product.style.display = 'none';
            }
        });

        // Tampilkan/Sembunyikan empty state jika ada
        const emptyState = document.querySelector('.empty-state');
        if (emptyState) {
            if (found) {
                emptyState.style.display = 'none';
            } else {
                emptyState.style.display = 'block';
            }
        }
    }
</script>

</body>
</html>