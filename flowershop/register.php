<?php
require 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - Floresia</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
  <style>
    :root {
      --pink: #EC8FD0;
      --lilac: #C5A8F0;
      --purple: #7C3AED;
      --gradient: linear-gradient(135deg, var(--lilac), var(--pink));
      --bg: #FDF8FF;
      --radius: 20px;
      --shadow: 0 8px 20px rgba(124, 58, 237, 0.15);
      --transition: all 0.3s ease;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, var(--lilac) 0%, var(--pink) 100%);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0;
      overflow: hidden;
    }

    .register-card {
      background: white;
      width: 90%;
      max-width: 400px;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      text-align: center;
      animation: fadeUp 0.8s ease;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .register-header {
      background: var(--gradient);
      padding: 50px 20px 60px;
      color: white;
      position: relative;
    }

    .register-header::after {
      content: "";
      position: absolute;
      bottom: -25px;
      left: 50%;
      transform: translateX(-50%);
      width: 80%;
      height: 50px;
      background: white;
      border-radius: 50%;
    }

    .register-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      margin: 10px 0 5px;
    }

    .register-header p {
      font-size: 0.9rem;
      opacity: 0.9;
    }

    form {
      padding: 40px 30px 30px;
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input {
      width: 100%;
      padding: 12px 15px;
      border-radius: 50px;
      border: 1.5px solid #ddd;
      font-size: 0.95rem;
      outline: none;
      transition: var(--transition);
    }

    input:focus {
      border-color: var(--purple);
      box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
    }

    .btn {
      border: none;
      border-radius: 50px;
      padding: 12px;
      font-weight: 600;
      cursor: pointer;
      font-size: 1rem;
      transition: var(--transition);
    }

    .btn-primary {
      background: var(--gradient);
      color: white;
      box-shadow: 0 5px 15px rgba(236, 143, 208, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      opacity: 0.9;
    }

    .footer-text {
      font-size: 0.85rem;
      color: #666;
      margin-bottom: 20px;
    }

    .footer-text a {
      color: var(--purple);
      font-weight: 600;
      text-decoration: none;
    }

    .footer-text a:hover {
      color: var(--pink);
    }

    footer {
      font-size: 0.8rem;
      color: #777;
      text-align: center;
      margin-top: 15px;
      padding-bottom: 15px;
    }

    @media (max-width: 480px) {
      .register-card {
        max-width: 90%;
      }
      .register-header h2 {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>

  <div class="register-card">
    <div class="register-header">
      <img src="https://cdn-icons-png.flaticon.com/512/869/869869.png" alt="logo" width="60">
      <h2>Floresia</h2>
      <p>Buat akun baru dan mulai berbelanja bunga 🌷</p>
    </div>

    <form action="proses_register.php" method="post">
      <input type="text" name="nama" placeholder="Nama Lengkap" required>
      <input type="text" name="telepon" placeholder="Nomor Telepon / Username" required>
      <input type="text" name="alamat" placeholder="Alamat Lengkap" required>
      <input type="password" name="password" placeholder="Kata Sandi" required>
      <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
    </form>

    <div class="footer-text">
      Sudah punya akun? <a href="login.php">Masuk di sini</a>
    </div>
  </div>

  <footer>
    &copy; 2025 <strong>Floresia</strong> | Hadirkan Keindahan dalam Setiap Sentuhan
  </footer>

</body>
</html>
