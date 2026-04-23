<?php
/**
 * koneksi.php
 * -----------------
 * File koneksi utama untuk sistem Floresia.
 * Pastikan file ini dipanggil di setiap halaman sebelum melakukan query database.
 */

// Jalankan session hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_jual_bunga";

// Buat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("❌ Koneksi ke database gagal: " . $conn->connect_error);
}

// Set charset untuk menghindari error karakter (UTF-8)
$conn->set_charset("utf8mb4");
?>
