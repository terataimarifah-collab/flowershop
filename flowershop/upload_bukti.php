<?php
require 'koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Pastikan pesanan_id dikirim
if (!isset($_POST['pesanan_id'])) {
    die("Pesanan tidak ditemukan 💐");
}

$pesanan_id = (int) $_POST['pesanan_id'];

// Pastikan file bukti ada
if (!isset($_FILES['bukti']) || $_FILES['bukti']['error'] != 0) {
    die("Upload bukti gagal. Silakan coba lagi.");
}

// Buat folder penyimpanan bukti jika belum ada
$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// Nama file unik (biar tidak bentrok)
$filename = "bukti_" . $pesanan_id . "_" . time() . "." . pathinfo($_FILES["bukti"]["name"], PATHINFO_EXTENSION);
$target_file = $target_dir . $filename;

// Validasi tipe file (hanya gambar)
$allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
$file_ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
if (!in_array($file_ext, $allowed_types)) {
    die("Hanya file gambar (JPG, PNG, GIF) yang diperbolehkan.");
}

// Pindahkan file upload ke folder tujuan
if (move_uploaded_file($_FILES["bukti"]["tmp_name"], $target_file)) {
    // Update tabel pesanan: simpan nama file & ubah status
    $stmt = $conn->prepare("UPDATE pesanan SET bukti = ?, status = 'verifikasi' WHERE id = ?");
    $stmt->bind_param("si", $target_file, $pesanan_id);
    $stmt->execute();

    // Tampilkan halaman sukses
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Pembayaran Diterima - Floresia</title>
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <style>
        body {
          font-family: 'Poppins', sans-serif;
          background: #fff5fa;
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
          margin: 0;
        }
        .success-box {
          background: #fff;
          padding: 40px 30px;
          border-radius: 20px;
          box-shadow: 0 5px 20px rgba(0,0,0,0.1);
          text-align: center;
          max-width: 400px;
          animation: fadeIn 0.6s ease;
        }
        .success-box i {
          font-size: 4rem;
          color: #8b5cf6;
          margin-bottom: 15px;
        }
        h2 {
          font-family: 'Playfair Display', serif;
          background: linear-gradient(135deg, #ff77b7, #b37aff);
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
          margin-bottom: 10px;
        }
        p {
          color: #555;
          font-size: 0.95rem;
          margin-bottom: 25px;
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
          transition: 0.3s;
          text-decoration: none;
          display: inline-block;
        }
        .btn-primary:hover {
          opacity: 0.9;
          transform: translateY(-2px);
        }
        @keyframes fadeIn {
          from {opacity: 0; transform: translateY(10px);}
          to {opacity: 1; transform: translateY(0);}
        }
      </style>
    </head>
    <body>

      <div class="success-box">
        <i class="fas fa-check-circle"></i>
        <h2>Pembayaran Terkirim!</h2>
        <p>Terima kasih telah mengirim bukti pembayaran 💐<br>
        Tim Floresia akan segera melakukan verifikasi pesanan Anda.</p>
        <a href="index.php" class="btn-primary"><i class="fas fa-home"></i> Kembali ke Beranda</a>
      </div>

    </body>
    </html>
    <?php
} else {
    echo "Gagal mengupload file. Coba lagi.";
}
?>
