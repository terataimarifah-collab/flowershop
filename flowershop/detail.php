<?php
require 'koneksi.php';
$id = $_GET['id'] ?? 0;
$produk = $conn->query("SELECT * FROM produk WHERE id=$id")->fetch_assoc();
if (!$produk) die('Produk tidak ditemukan');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($produk['nama']) ?> - Floresia</title>
  <style>
    :root {
      --pink: #ff77b7;
      --purple: #b37aff;
      --gradient: linear-gradient(135deg, #ff77b7, #b37aff);
      --bg: #fdf8ff;
      --text: #3c2a4d;
      --radius: 20px;
      --shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    body {
      background: var(--bg);
      font-family: 'Poppins', sans-serif;
      margin: 0;
      color: var(--text);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background: var(--gradient);
      color: white;
      padding: 15px 25px;
      border-bottom-left-radius: 25px;
      border-bottom-right-radius: 25px;
      box-shadow: var(--shadow);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    header a {
      color: white;
      text-decoration: none;
      font-size: 0.9rem;
    }

    .detail-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: flex-start;
      gap: 40px;
      padding: 40px;
      max-width: 1000px;
      margin: auto;
    }

    .detail-img img {
      width: 300px;
      height: 300px;
      border-radius: var(--radius);
      object-fit: cover;
      box-shadow: var(--shadow);
    }

    .detail-info {
      max-width: 500px;
      background: white;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 25px;
    }

    .detail-info h2 {
      margin-bottom: 10px;
      color: #4b1f5e;
    }

    .detail-info p {
      color: #555;
      line-height: 1.5;
    }

    .detail-price {
      font-weight: 700;
      font-size: 1.2rem;
      margin: 15px 0;
      color: var(--pink);
    }

    .btn-add {
      background: var(--gradient);
      border: none;
      color: white;
      border-radius: 25px;
      padding: 10px 25px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.2s;
    }

    .btn-add:hover {
      opacity: 0.9;
    }

    footer {
      text-align: center;
      font-size: 0.85rem;
      color: #777;
      padding: 20px;
      background: white;
      border-top: 1px solid #eee;
      margin-top: auto;
    }
  </style>
</head>
<body>
  <header>
    <h1>🌸 Detail Produk</h1>
    <a href="index.php">← Kembali</a>
  </header>

  <main class="detail-container">
    <div class="detail-img">
      <img src="<?= $produk['gambar'] ?>" alt="<?= htmlspecialchars($produk['nama']) ?>" onerror="this.src='https://via.placeholder.com/300x300/ff77b7/fff?text=<?= urlencode($produk['nama']) ?>'">
    </div>

    <div class="detail-info">
      <h2><?= htmlspecialchars($produk['nama']) ?></h2>
      <p><?= nl2br(htmlspecialchars($produk['deskripsi'])) ?></p>
      <div class="detail-price">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></div>
      <form method="post" action="cart.php">
        <input type="hidden" name="id" value="<?= $produk['id'] ?>">
        <input type="hidden" name="nama" value="<?= htmlspecialchars($produk['nama']) ?>">
        <input type="hidden" name="harga" value="<?= $produk['harga'] ?>">
        <button type="submit" name="add" class="btn-add">🛒 Tambah ke Keranjang</button>
      </form>
    </div>
  </main>

  <footer>
    <p>Hubungi: 0812-3456-7890 | &copy; 2025 <strong>Floresia</strong></p>
  </footer>
</body>
</html>
