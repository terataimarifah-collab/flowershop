<?php
// Pastikan tidak ada spasi atau karakter di atas tag PHP pembuka ini.
require 'koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Aktifkan reporting error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- 1. VALIDASI DAN PENGAMBILAN DATA ---

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$nama     = htmlspecialchars($_POST['nama']);
$alamat   = htmlspecialchars($_POST['alamat']);
$telepon  = htmlspecialchars($_POST['telepon']);
$metode   = htmlspecialchars($_POST['metode'] ?? 'transfer');

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['harga'] * $item['jumlah'];
}

// **Perbaikan Foreign Key:** Menggunakan ID 2 sebagai default
$pengguna_id = $_SESSION['user_id'] ?? 2; 

// --- 2. SIMPAN DATA PESANAN UTAMA (Tabel 'pesanan') ---

$tanggal_sekarang = date("Y-m-d H:i:s");
$status_pesanan = 'pending';

// Menggunakan 8 placeholders untuk 8 kolom (nama, alamat, telepon, pengguna_id, tanggal, total, metode, status)
$query_pesanan = "INSERT INTO pesanan (nama, alamat, telepon, pengguna_id, tanggal, total, metode, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)"; 

$stmt = $conn->prepare($query_pesanan);
if (!$stmt) {
    // Memberikan pesan error yang sangat detail jika prepare gagal
    die("Query gagal (pesanan): " . $conn->error . " | SQL: " . $query_pesanan);
}

// **Perbaikan Binding/Tipe Data:** Menggunakan 's' untuk semua nilai uang (total)
// Tipe Data: s s s i s s s s (Total 8)
$stmt->bind_param("sssissss", 
    $nama, 
    $alamat, 
    $telepon, 
    $pengguna_id, 
    $tanggal_sekarang, 
    $total,            // <-- Diikat sebagai string (s)
    $metode, 
    $status_pesanan    
); 

if (!$stmt->execute()) {
    // Memberikan pesan error jika eksekusi gagal
    die("Eksekusi gagal (pesanan): " . $stmt->error);
}

$pesanan_id = $stmt->insert_id;
$stmt->close();


// --- 3. SIMPAN DETAIL PESANAN (Tabel 'detail_pesanan') ---

// Query ini sekarang benar karena kolom subtotal sudah diperbaiki di phpMyAdmin
$query_detail = "INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah, subtotal) VALUES (?, ?, ?, ?)";
$stmt_detail = $conn->prepare($query_detail);

if (!$stmt_detail) {
    die("Query gagal (detail_pesanan): " . $conn->error);
}

// Bind variabel sekali di luar loop untuk efisiensi
$stmt_detail->bind_param("iiis", $pesanan_id_val, $produk_id_val, $jumlah_val, $subtotal_val);

foreach ($_SESSION['cart'] as $item) {
    $subtotal_item = $item['harga'] * $item['jumlah'];
    
    // Set variabel untuk binding (Perhatikan penggunaan referensi (&) di mysqli yang ketat)
    $pesanan_id_val = $pesanan_id;
    $produk_id_val = $item['id'];
    $jumlah_val = $item['jumlah'];
    $subtotal_val = $subtotal_item;
    
    if (!$stmt_detail->execute()) {
         die("Eksekusi gagal (detail item ID: {$item['id']}): " . $stmt_detail->error);
    }
}

$stmt_detail->close();


// --- 4. PENYELESAIAN ---

$_SESSION['cart'] = [];
$conn->close();
header("Location: pembayaran.php?order=$pesanan_id");
exit;
// Pastikan tidak ada spasi atau karakter setelah tag PHP penutup ini.
?>