<?php
require 'koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Pastikan keranjang tidak kosong
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Hitung total harga keseluruhan
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['harga'] * $item['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - Floresia</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: #fff5fa;
    margin: 0;
    padding: 0;
    color: #333;
  }
  .checkout-container {
    max-width: 700px;
    margin: 60px auto;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    padding: 30px 25px;
  }
  h2 {
    text-align: center;
    background: linear-gradient(135deg, #ff77b7, #b37aff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-family: 'Playfair Display', serif;
    margin-bottom: 10px;
  }
  p {
    text-align: center;
    color: #777;
    font-size: 0.95rem;
    margin-bottom: 25px;
  }
  input, select {
    width: 100%;
    padding: 10px;
    margin-bottom: 12px;
    border: 1px solid #ddd;
    border-radius: 10px;
    font-size: 0.9rem;
  }
  .ringkasan {
    margin-top: 25px;
    background: #faf5ff;
    border-radius: 12px;
    padding: 20px;
  }
  .ringkasan h3 {
    font-size: 1.2rem;
    margin-bottom: 15px;
    color: #8b5cf6;
  }
  .produk-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 0.95rem;
  }
  .total {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
    font-weight: 700;
    color: #8b5cf6;
    font-size: 1.1rem;
  }
  .btn-primary {
    background: linear-gradient(135deg, #8B5CF6, #EC4899);
    color: white;
    border: none;
    border-radius: 25px;
    padding: 12px 0;
    width: 100%;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    margin-top: 25px;
    transition: 0.3s;
  }
  .btn-primary:hover {
    opacity: 0.9;
    transform: translateY(-2px);
  }
</style>
</head>
<body>

<div class="checkout-container">
  <h2>🛍️ Checkout Pembelian</h2>
  <p>Lengkapi data di bawah untuk menyelesaikan pesanan Anda.</p>

  <form action="proses_checkout.php" method="post">
    <input type="text" name="nama" placeholder="Nama Lengkap" required>
    <input type="text" name="alamat" placeholder="Alamat Lengkap" required>
    <input type="text" name="telepon" placeholder="Nomor Telepon Aktif" required>

    <select name="metode" required>
      <option value="">-- Pilih Metode Pembayaran --</option>
      <option value="qris">QRIS (Scan QR)</option>
      <option value="transfer">Transfer Bank</option>
      <option value="ewallet">Dompet Digital (DANA / OVO / Gopay)</option>
    </select>

    <div class="ringkasan">
      <h3>Ringkasan Pesanan</h3>
      <?php foreach ($_SESSION['cart'] as $item): 
        $subtotal = $item['harga'] * $item['jumlah']; ?>
        <div class="produk-item">
          <span><?= htmlspecialchars($item['nama']) ?> x<?= $item['jumlah'] ?></span>
          <span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
        </div>
      <?php endforeach; ?>
      <div class="total">
        <span>Total Pembayaran:</span>
        <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
      </div>
    </div>

    <button type="submit" class="btn-primary">
      <i class="fas fa-credit-card"></i> Selesaikan Pembayaran
    </button>
  </form>
</div>

</body>
</html>
