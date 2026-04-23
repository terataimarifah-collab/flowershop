<?php
require 'koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Ambil kategori dari URL
$kategori = $_GET['kategori'] ?? '';
$kategori = trim($kategori);

// Query produk berdasarkan kategori
$sql = $kategori
  ? "SELECT * FROM produk WHERE kategori LIKE '%$kategori%' AND stok > 0"
  : "SELECT * FROM produk WHERE stok > 0";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Produk <?= htmlspecialchars($kategori ? " - $kategori" : '') ?> | Floresia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #7C3AED;
      --secondary: #EC4899;
      --gradient: linear-gradient(135deg, #7C3AED, #EC4899);
      --bg: #FDF4FF;
      --text: #2e1065;
      --shadow: 0 6px 20px rgba(124, 58, 237, 0.15);
      --radius: 16px;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: var(--bg);
      color: var(--text);
    }

    /* HEADER */
    header {
      background: var(--gradient);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 50px;
      box-shadow: var(--shadow);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    header h1 {
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem;
    }

    nav a {
      color: white;
      text-decoration: none;
      margin: 0 14px;
      font-weight: 500;
      transition: 0.3s;
    }

    nav a:hover { opacity: 0.9; }

    /* TITLE */
    .title-section {
      text-align: center;
      margin: 100px 20px 40px;
    }

    .title-section h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2.2rem;
      color: var(--primary);
      margin-bottom: 10px;
    }

    .title-section p {
      color: #6b21a8;
      font-size: 1rem;
    }

    /* PRODUK GRID */
    .produk-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 30px;
      padding: 0 60px 80px;
      justify-items: center;
    }

    .produk-card {
      background: white;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      width: 100%;
      max-width: 280px;
      text-align: center;
      transition: 0.3s;
      border: 1px solid #f3e8ff;
    }

    .produk-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 25px rgba(124, 58, 237, 0.25);
    }

    .produk-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .produk-info {
      padding: 15px;
    }

    .produk-info h3 {
      color: var(--primary);
      font-size: 1.1rem;
      font-family: 'Playfair Display', serif;
      margin-bottom: 5px;
    }

    .produk-info p {
      color: #444;
      font-size: 1rem;
      margin: 5px 0 12px;
    }

    .btn-add {
      background: var(--gradient);
      color: white;
      border: none;
      border-radius: 25px;
      padding: 10px 20px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-add:hover {
      transform: scale(1.05);
      box-shadow: 0 5px 12px rgba(139, 92, 246, 0.3);
    }

    /* FOOTER */
    footer {
      text-align: center;
      background: var(--gradient);
      color: white;
      padding: 20px;
      margin-top: 60px;
    }

    @media (max-width: 768px) {
      header { flex-direction: column; padding: 12px 25px; }
      .produk-container { padding: 0 20px 60px; gap: 20px; }
      .produk-card img { height: 170px; }
      .title-section h2 { font-size: 1.8rem; }
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <header>
    <h1><i class="fas fa-spa"></i> Floresia</h1>
    <nav>
      <a href="index.php">Beranda</a>
      <a href="kategori.php">Kategori</a>
      <a href="tentang.php">Tentang</a>
      <a href="cart.php">Keranjang (<?= count($_SESSION['cart']) ?>)</a>
      <a href="login.php">Akun</a>
    </nav>
  </header>

  <!-- TITLE -->
  <section class="title-section">
    <h2><?= $kategori ? htmlspecialchars($kategori) : "Semua Produk" ?></h2>
    <p><?= $kategori ? "Koleksi bunga dari kategori ini 💐" : "Temukan semua produk indah Floresia 🌸" ?></p>
  </section>

  <!-- PRODUK -->
  <main class="produk-container">
    <?php
    if ($res && $res->num_rows > 0):
      while ($p = $res->fetch_assoc()):
    ?>
      <div class="produk-card">
        <img src="<?= htmlspecialchars($p['gambar']) ?>" alt="<?= htmlspecialchars($p['nama']) ?>" onerror="this.src='https://via.placeholder.com/280x200/7C3AED/fff?text=<?= urlencode($p['nama']) ?>'">
        <div class="produk-info">
          <h3><?= htmlspecialchars($p['nama']) ?></h3>
          <p>Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
          <form method="post" action="cart.php">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <input type="hidden" name="nama" value="<?= htmlspecialchars($p['nama']) ?>">
            <input type="hidden" name="harga" value="<?= $p['harga'] ?>">
            <button type="submit" name="add" class="btn-add">
              <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
            </button>
          </form>
        </div>
      </div>
    <?php
      endwhile;
    else:
      echo "<p style='text-align:center;color:#6b21a8;'>Belum ada produk di kategori ini 🌷</p>";
    endif;
    ?>
  </main>

  <!-- FOOTER -->
  <footer>
    &copy; 2025 <strong>Floresia</strong> | Hadirkan Keindahan dalam Setiap Sentuhan
  </footer>

</body>
</html>
