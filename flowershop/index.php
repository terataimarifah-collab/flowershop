<?php
require 'koneksi.php';
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Floresia - Hadirkan Keindahan dalam Setiap Sentuhan</title>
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

    /* HEADER */
    header {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 18px 60px;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      box-shadow: var(--shadow-md);
      z-index: 200;
      backdrop-filter: blur(10px);
      min-height: 70px;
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
    }

    nav a:hover {
      transform: translateY(-2px);
      opacity: 0.9;
    }

    nav a i {
      font-size: 1rem;
    }

    .cart-badge {
      background: var(--secondary);
      color: white;
      border-radius: 12px;
      padding: 2px 8px;
      font-size: 0.75rem;
      font-weight: 600;
      margin-left: 4px;
    }

    /* BANNER */
    .banner {
      background: linear-gradient(rgba(139, 92, 246, 0.15), rgba(236, 72, 153, 0.1)),
                  url('https://media.istockphoto.com/id/1214649846/id/foto/bunga-ceri-cerah-di-langit-biru-abstrak-dalam-panorama-sinar-matahari.jpg?s=612x612&w=0&k=20&c=RB6U1BG_8ybFbfAAY3mfcSRt028C3qnxc1EJQsyCJ5I=') center/cover no-repeat;
      min-height: 500px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: var(--text-dark);
      position: relative;
      margin-top: 70px;
      padding: 60px 20px;
      z-index: 1;
    }

    .banner::before {
      content: "";
      position: relative;
      z-index: 0
      inset: 0;
      background: rgba(255, 255, 255, 0.75);
      backdrop-filter: blur(2px);
    }

    .banner-content {
      position: relative;
      z-index: 2;
      max-width: 700px;
    }

    .banner h2 {
      font-family: 'Playfair Display', serif;
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 20px;
      line-height: 1.2;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      text-shadow: none;
    }

    .banner p {
      font-size: 1.15rem;
      color: var(--text-light);
      margin-bottom: 35px;
      font-weight: 400;
    }

    .banner-buttons {
      display: flex;
      gap: 15px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn-primary, .btn-secondary {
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
      text-decoration: none;
      font-family: 'Poppins', sans-serif;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(139, 92, 246, 0.4);
    }

    .btn-secondary {
      background: white;
      color: var(--primary);
      border: 2px solid var(--primary);
    }

    .btn-secondary:hover {
      background: var(--primary);
      color: white;
      transform: translateY(-3px);
    }

    /* FITUR */
    .fitur {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      padding: 50px 60px;
      background: white;
      box-shadow: var(--shadow-sm);
    }

    .fitur-item {
      display: flex;
      align-items: center;
      gap: 15px;
      padding: 20px;
      border-radius: var(--radius);
      background: var(--bg-main);
      transition: var(--transition);
      border: 1px solid var(--border);
    }

    .fitur-item:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-md);
    }

    .fitur-icon {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.3rem;
      flex-shrink: 0;
    }

    .fitur-text h3 {
      font-size: 1rem;
      font-weight: 600;
      color: var(--text-dark);
      margin-bottom: 4px;
    }

    .fitur-text p {
      font-size: 0.85rem;
      color: var(--text-light);
      font-weight: 400;
    }

    /* PRODUK SECTION */
    .produk-section {
      padding: 60px 60px 80px;
    }

    .section-header {
      text-align: center;
      margin-bottom: 50px;
    }

    .section-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 12px;
    }

    .section-header p {
      font-size: 1.1rem;
      color: var(--text-light);
    }

    .produk-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 30px;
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
      top: 70px;
      left: 0;
      right: 0;
      background: white;
      box-shadow: var(--shadow-lg);
      z-index: 99;
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
    }

    .mobile-menu.active {
      max-height: 500px;
      overflow-y: auto;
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

    .mobile-menu nav a:last-child {
      border-bottom: none;
    }

    /* RESPONSIVE */
    @media (max-width: 1024px) {
      header, .fitur, .produk-section, footer {
        padding-left: 40px;
        padding-right: 40px;
      }
      
      .produk-container {
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      }
    }

    @media (max-width: 768px) {
      header {
        padding: 12px 20px;
        min-height: 60px;
      }

      header .logo h1 {
        font-size: 1.4rem;
      }

      header .logo i {
        font-size: 1.5rem;
      }

      header nav {
        display: none;
      }

      .hamburger {
        display: flex;
      }

      .mobile-menu {
        display: block;
        top: 60px;
      }

      .mobile-menu nav a {
        padding: 18px 20px;
        font-size: 1rem;
      }

      .banner {
        min-height: auto;
        margin-top: 60px;
        padding: 50px 20px;
      }

      .banner h2 {
        font-size: 1.8rem;
        line-height: 1.3;
        margin-bottom: 15px;
      }

      .banner p {
        font-size: 0.95rem;
        margin-bottom: 30px;
        line-height: 1.6;
      }

      .banner-buttons {
        flex-direction: column;
        width: 100%;
        gap: 12px;
      }

      .btn-primary, .btn-secondary {
        width: 100%;
        justify-content: center;
        padding: 14px 20px;
        font-size: 0.95rem;
      }

      .fitur {
        grid-template-columns: 1fr;
        padding: 25px 20px;
        gap: 15px;
      }

      .fitur-item {
        padding: 16px;
      }

      .fitur-icon {
        width: 48px;
        height: 48px;
        font-size: 1.2rem;
      }

      .fitur-text h3 {
        font-size: 0.95rem;
      }

      .fitur-text p {
        font-size: 0.8rem;
      }

      .produk-section {
        padding: 40px 20px;
      }

      .section-header {
        margin-bottom: 30px;
      }

      .section-header h2 {
        font-size: 1.8rem;
      }

      .section-header p {
        font-size: 0.95rem;
      }

      .produk-container {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
      }

      .produk-card {
        max-width: 100%;
      }

      .produk-image {
        height: 160px;
      }

      .produk-info {
        padding: 12px;
      }

      .produk-info h3 {
        font-size: 0.95rem;
        margin-bottom: 6px;
      }

      .produk-price {
        font-size: 1.1rem;
        margin-bottom: 12px;
      }

      .btn-add {
        padding: 10px 16px;
        font-size: 0.85rem;
      }

      .produk-badge {
        font-size: 0.7rem;
        padding: 4px 10px;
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
        width: 38px;
        height: 38px;
      }

      .footer-bottom {
        font-size: 0.8rem;
        padding-top: 20px;
      }
    }

    @media (max-width: 480px) {
      header .logo h1 {
        font-size: 1.25rem;
      }

      header .logo i {
        font-size: 1.3rem;
      }

      .banner {
        padding: 40px 15px;
      }

      .banner h2 {
        font-size: 1.5rem;
      }

      .banner p {
        font-size: 0.9rem;
      }

      .btn-primary, .btn-secondary {
        padding: 12px 20px;
        font-size: 0.9rem;
      }

      .fitur {
        padding: 20px 15px;
      }

      .produk-section {
        padding: 35px 15px;
      }

      .section-header h2 {
        font-size: 1.6rem;
      }

      .produk-container {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .produk-card {
        max-width: 100%;
      }

      .produk-image {
        height: 200px;
      }

      .produk-info {
        padding: 15px;
      }

      .produk-info h3 {
        font-size: 1rem;
      }

      .produk-price {
        font-size: 1.2rem;
      }

      .btn-add {
        padding: 12px 20px;
        font-size: 0.9rem;
      }

      .social-links {
        justify-content: center;
      }

      .footer-bottom {
        font-size: 0.75rem;
        line-height: 1.6;
      }
    }

    @media (max-width: 360px) {
      header .logo h1 {
        font-size: 1.15rem;
      }

      .banner h2 {
        font-size: 1.35rem;
      }

      .banner p {
        font-size: 0.85rem;
      }

      .fitur-icon {
        width: 42px;
        height: 42px;
        font-size: 1.1rem;
      }

      .fitur-text h3 {
        font-size: 0.9rem;
      }

      .fitur-text p {
        font-size: 0.75rem;
      }

      .section-header h2 {
        font-size: 1.4rem;
      }

      .produk-image {
        height: 180px;
      }
    }
  </style>
</head>
<body>
  <!-- HEADER -->
  <header>
    <div class="logo">
      <i class="fas fa-flower-tulip"></i>
      <h1>Floresia</h1>
    </div>
    <nav>
  <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
  <a href="kategori.php"><i class="fas fa-box"></i> Produk</a>
  <a href="tentang.php"><i class="fas fa-info-circle"></i> Tentang</a>
  <a href="cart.php"><i class="fas fa-shopping-cart"></i> Keranjang <span class="cart-badge"><?= count($_SESSION['cart']) ?></span></a>
  <a href="login.php"><i class="fas fa-user"></i> Akun</a>
</nav>
    <div class="hamburger" onclick="toggleMobileMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </header>

  <!-- MOBILE MENU -->
  <div class="mobile-menu" id="mobileMenu">
  <nav>
    <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
    <a href="kategori.php"><i class="fas fa-box"></i> Produk</a>
    <a href="tentang.php"><i class="fas fa-info-circle"></i> Tentang</a>
    <a href="cart.php"><i class="fas fa-shopping-cart"></i> Keranjang</a>
    <a href="login.php"><i class="fas fa-user"></i> Akun</a>
  </nav>
</div>


  <!-- BANNER -->
  <section class="banner">
    <div class="banner-content">
      <h2>Hadirkan Keindahan yang Bermakna</h2>
      <p>Rangkaian bunga segar untuk setiap momen spesial dalam hidup Anda</p>
      <div class="banner-buttons">
        <button class="btn-primary" onclick="window.location.href='kategori.php'">
        <i class="fas fa-shopping-bag"></i> Lihat Koleksi
        </button>
        <button class="btn-secondary" onclick="window.location.href='tentang.php'">
        <i class="fas fa-heart"></i> Tentang Kami
        </button>
      </div>
    </div>
  </section>

  <!-- FITUR -->
  <section class="fitur">
    <div class="fitur-item">
      <div class="fitur-icon">
        <i class="fas fa-gift"></i>
      </div>
      <div class="fitur-text">
        <h3>Personalized Gift</h3>
        <p>Kustomisasi kartu & pesan</p>
      </div>
    </div>
    <div class="fitur-item">
      <div class="fitur-icon">
        <i class="fas fa-truck"></i>
      </div>
      <div class="fitur-text">
        <h3>Pengiriman Nasional</h3>
        <p>Ke seluruh Indonesia</p>
      </div>
    </div>
    <div class="fitur-item">
      <div class="fitur-icon">
        <i class="fab fa-whatsapp"></i>
      </div>
      <div class="fitur-text">
        <h3>Pesan via WhatsApp</h3>
        <p>Respon cepat & mudah</p>
      </div>
    </div>
  </section>

  <!-- PRODUK -->
  <section class="produk-section" id="produk">
    <div class="section-header">
      <h2>Koleksi Bunga Terbaik</h2>
      <p>Dipilih dengan cermat untuk momen istimewa Anda</p>
    </div>
    <div class="produk-container">
      <?php
      $sql = "SELECT id, nama, harga, gambar FROM produk WHERE stok > 0 LIMIT 8";
      $res = $conn->query($sql);
      while ($p = $res->fetch_assoc()):
      ?>
        <div class="produk-card">
          <div class="produk-image">
            <span class="produk-badge">Tersedia</span>
            <img src="<?= $p['gambar'] ?>" alt="<?= htmlspecialchars($p['nama']) ?>" onerror="this.src='https://via.placeholder.com/300x220/8B5CF6/fff?text=<?= urlencode($p['nama']) ?>'">
          </div>
          <div class="produk-info">
            <h3><?= htmlspecialchars($p['nama']) ?></h3>
            <span class="produk-price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
            <form method="post" action="cart.php">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <input type="hidden" name="nama" value="<?= htmlspecialchars($p['nama']) ?>">
            <input type="hidden" name="harga" value="<?= $p['harga'] ?>">
            <input type="hidden" name="gambar" value="<?= htmlspecialchars($p['gambar']) ?>"> <!-- ✅ WAJIB -->
            <button type="submit" name="add" class="btn-add">
              <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
            </button>
          </form>
        </div>
        </div>
      <?php endwhile; ?>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-content">
      <div class="footer-section">
        <h3><i class="fas fa-flower-tulip"></i> Floresia</h3>
        <p>Menghadirkan keindahan dan kebahagiaan melalui rangkaian bunga segar berkualitas premium untuk setiap momen spesial Anda.</p>
        <div class="social-links">
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-facebook"></i></a>
          <a href="#"><i class="fab fa-whatsapp"></i></a>
          <a href="#"><i class="fab fa-tiktok"></i></a>
        </div>
      </div>
      <div class="footer-section">
        <h3>Tautan Cepat</h3>
        <a href="#">Tentang Kami</a>
        <a href="#">Katalog Produk</a>
        <a href="#">Cara Pemesanan</a>
        <a href="#">Kebijakan Privasi</a>
        <a href="#">Syarat & Ketentuan</a>
      </div>
      <div class="footer-section">
        <h3>Hubungi Kami</h3>
        <p><i class="fas fa-map-marker-alt"></i> Batam, Kepulauan Riau</p>
        <p><i class="fas fa-phone"></i> +62 822-8896-4095</p>
        <p><i class="fas fa-envelope"></i> info@floresia.com</p>
        <p><i class="fas fa-clock"></i> Senin - Minggu: 08:00 - 20:00</p>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 <strong>Floresia</strong> | Hadirkan Keindahan yang Bermakna | Made with <i class="fas fa-heart"></i> in Batam</p>
    </div>
  </footer>

  <script>
    function toggleMobileMenu() {
      const menu = document.getElementById('mobileMenu');
      menu.classList.toggle('active');
    }

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
      const menu = document.getElementById('mobileMenu');
      const hamburger = document.querySelector('.hamburger');
      
      if (!menu.contains(event.target) && !hamburger.contains(event.target)) {
        menu.classList.remove('active');
      }
    });

    // Close mobile menu on link click
    document.querySelectorAll('.mobile-menu nav a').forEach(link => {
      link.addEventListener('click', function() {
        document.getElementById('mobileMenu').classList.remove('active');
      });
    });
  </script>
</body>
</html>