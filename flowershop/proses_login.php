<?php
require 'koneksi.php';
// Memulai session
if (session_status() === PHP_SESSION_NONE) session_start();

// Hapus variabel error lama
unset($_SESSION['login_error']);

// Pastikan request datang dari form POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. AMBIL DATA DARI FORM LOGIN
    $username_input = htmlspecialchars($_POST['username']);
    $password_input = $_POST['password']; 
    $role_pilihan   = $_POST['role'];     // Ambil peran yang dipilih (admin/customer)

    
    // 2. AMBIL DATA PENGGUNA DARI DATABASE
    // Menggunakan kolom 'nama' (sebagai pengganti username) dan 'email'
    $query = "SELECT id, nama, password, role FROM pengguna WHERE nama = ? OR email = ?";
    $stmt = $conn->prepare($query);

    if ($stmt === false) {
        // Penanganan error jika prepare gagal
        $_SESSION['login_error'] = "Kesalahan Database saat menyiapkan login. Error: " . $conn->error;
        header('Location: login.php');
        exit;
    }

    $stmt->bind_param("ss", $username_input, $username_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // 3. VERIFIKASI PASSWORD (TANPA HASHING)
        // Membandingkan password yang dimasukkan dengan password teks biasa dari database
        if ($password_input === $user['password']) {
            
            // 4. VERIFIKASI PERAN DATABASE vs PERAN PILIHAN
            $role_database = $user['role'];
            
            // Cek apakah peran di DB cocok dengan yang dipilih di form
            if ($role_database === $role_pilihan) {
                
                // --- LOGIN BERHASIL ---
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['nama'];
                $_SESSION['role'] = $role_database;
                
                // 5. PENGALIHAN BERDASARKAN PERAN
                if ($role_database === 'admin') {
                    // Arahkan ke halaman Admin
                    header('Location: admin_dashboard.php'); 
                    exit;
                } else {
                    // Arahkan ke halaman utama/customer
                    header('Location: admin_dashboard.php');
                    exit;
                }
                
            } else {
                // Peran tidak cocok
                $_SESSION['login_error'] = "Gagal: Peran yang Anda pilih tidak sesuai dengan akun ini.";
            }

        } else {
            // Password salah
            $_SESSION['login_error'] = "Username/Email atau kata sandi salah.";
        }
    } else {
        // Pengguna tidak ditemukan
        $_SESSION['login_error'] = "Username/Email atau kata sandi salah.";
    }

    $stmt->close();
    $conn->close();
}

// Jika proses gagal, kembalikan ke halaman login
header('Location: login.php');
exit;
?>