<?php
require 'koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pesanan_id = intval($_POST['pesanan_id']);
    $metode = $_POST['metode'];

    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir);

    $filename = time() . '_' . basename($_FILES['bukti']['name']);
    $targetFile = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['bukti']['tmp_name'], $targetFile)) {
        $stmt = $conn->prepare("INSERT INTO pembayaran (pesanan_id, metode, bukti) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $pesanan_id, $metode, $targetFile);
        $stmt->execute();

        echo "<script>alert('Terima kasih! Bukti pembayaran telah dikirim. Tim kami akan memverifikasi.'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengunggah bukti pembayaran.'); history.back();</script>";
    }
}
?>
