<?php
require 'koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_GET['order'])) {
    header("Location: index.php");
    exit;
}

$order_id = (int)$_GET['order'];

// Ambil data pesanan berdasarkan ID
$query = $conn->prepare("SELECT * FROM pesanan WHERE id = ?");
$query->bind_param("i", $order_id);
$query->execute();
$result = $query->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    echo "<h2 style='text-align:center;margin-top:100px;'>Pesanan tidak ditemukan 💐</h2>";
    exit;
}

$metode = strtolower($order['metode']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pembayaran Pesanan - Floresia</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: #fff5fa;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
  }

  .payment-container {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    padding: 40px 30px;
    max-width: 500px;
    width: 100%;
    text-align: center;
  }

  h2 {
    font-family: 'Playfair Display', serif;
    background: linear-gradient(135deg, #8B5CF6, #EC4899);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 10px;
  }

  p {
    color: #555;
    font-size: 0.95rem;
    margin-bottom: 15px;
  }

  .amount {
    font-size: 1.6rem;
    font-weight: 700;
    color: #7C3AED;
    margin: 20px 0;
  }

  .payment-box {
    background: #faf5ff;
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 25px;
    text-align: center;
  }

  .payment-box h3 {
    color: #8B5CF6;
    margin-bottom: 10px;
  }

  .account {
    background: #fff;
    border: 1.5px dashed #b37aff;
    border-radius: 10px;
    padding: 12px;
    margin: 15px 0;
    font-weight: 600;
    color: #8B5CF6;
  }

  img.qris {
    width: 210px;
    margin: 15px auto;
    display: block;
    border-radius: 10px;
  }

  input[type="file"] {
    display: block;
    margin: 15px auto;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 10px;
    width: 100%;
  }

  .btn-upload, .btn-home {
    display: block;
    width: 100%;
    border: none;
    border-radius: 25px;
    padding: 12px 0;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: 0.3s;
    text-decoration: none;
  }

  .btn-upload {
    background: linear-gradient(135deg, #8B5CF6, #EC4899);
    color: white;
    margin-top: 10px;
  }

  .btn-home {
    background: white;
    border: 2px solid #b37aff;
    color: #b37aff;
    margin-top: 12px;
  }

  .btn-upload:hover, .btn-home:hover {
    opacity: 0.9;
    transform: translateY(-2px);
  }
</style>
</head>
<body>

<div class="payment-container">
  <h2>💳 Pembayaran Pesanan</h2>
  <p>Silakan lakukan pembayaran sesuai metode yang Anda pilih.</p>

  <div class="amount">Total: Rp <?= number_format($order['total'], 0, ',', '.') ?></div>

  <div class="payment-box">
    <?php if ($metode === 'qris'): ?>
      <h3>Scan QRIS untuk Membayar</h3>
      <img src="img/qris-floresia.jpg" alt="QRIS Floresia" class="qris">
      <p>Gunakan aplikasi pembayaran yang mendukung QRIS seperti DANA, OVO, atau GoPay.</p>

    <?php elseif ($metode === 'transfer'): ?>
      <h3>Transfer Bank</h3>
      <div class="account">💳 BRI - 7306 0102 5888 533<br>a.n. TERATAI MARIFAH</div>
      <p>Kirim sesuai nominal, lalu upload bukti transfer di bawah ini.</p>

    <?php elseif ($metode === 'ewallet'): ?>
      <h3>Pembayaran via E-Wallet</h3>
      <div class="account">📱 DANA / OVO / GoPay<br>0822-8896-4095 (TERATAI MARIFAH)</div>
      <p>Kirim sesuai nominal, lalu upload bukti pembayaran.</p>

    <?php else: ?>
      <p>Metode pembayaran tidak dikenali ❌</p>
    <?php endif; ?>
  </div>

  <form action="upload_bukti.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="pesanan_id" value="<?= $order_id ?>">
    <input type="file" name="bukti" accept="image/*" required>
    <button type="submit" class="btn-upload"><i class="fas fa-upload"></i> Upload Bukti Pembayaran</button>
  </form>

  <a href="index.php" class="btn-home"><i class="fas fa-home"></i> Kembali ke Beranda</a>
</div>

</body>
</html>
