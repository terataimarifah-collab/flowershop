<?php
require 'koneksi.php';

$nama = $_POST['nama'];
$telepon = $_POST['telepon'];
$alamat = $_POST['alamat'];
$password = $_POST['password'];

// Enkripsi password biar aman
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Masukkan ke tabel pengguna (role default: customer)
$stmt = $conn->prepare("INSERT INTO pengguna (nama, telepon, alamat, role) VALUES (?, ?, ?, 'customer')");
$stmt->bind_param("sss", $nama, $telepon, $alamat);

if ($stmt->execute()) {
    echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
} else {
    echo "<script>alert('Gagal mendaftar! Mungkin nomor sudah terdaftar.'); window.location='register.php';</script>";
}
