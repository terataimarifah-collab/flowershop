<?php
require 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Get error message from session if exists
$error = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Floresia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #8B5CF6;
      --primary-dark: #7C3AED;
      --secondary: #EC4899;
      --accent: #10B981;
      --danger: #EF4444;
      --text-dark: #1F2937;
      --text-light: #6B7280;
      --bg-main: #FDF4FF;
      --shadow-sm: 0 2px 8px rgba(139, 92, 246, 0.08);
      --shadow-md: 0 4px 16px rgba(139, 92, 246, 0.12);
      --shadow-lg: 0 10px 30px rgba(139, 92, 246, 0.15);
      --radius: 16px;
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
      position: relative;
      overflow: hidden;
    }

    /* Decorative elements */
    body::before,
    body::after {
      content: "";
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      animation: float 20s infinite ease-in-out;
    }

    body::before {
      width: 300px;
      height: 300px;
      top: -100px;
      right: -100px;
      animation-delay: 0s;
    }

    body::after {
      width: 200px;
      height: 200px;
      bottom: -50px;
      left: -50px;
      animation-delay: 3s;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(180deg); }
    }

    .login-container {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 440px;
      animation: fadeUp 0.6s ease;
    }

    @keyframes fadeUp {
      from { 
        opacity: 0; 
        transform: translateY(30px);
      }
      to { 
        opacity: 1; 
        transform: translateY(0);
      }
    }

    .login-card {
      background: white;
      border-radius: var(--radius);
      box-shadow: var(--shadow-lg);
      overflow: hidden;
    }

    .login-header {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      padding: 40px 30px;
      text-align: center;
      color: white;
      position: relative;
    }

    .logo-icon {
      width: 70px;
      height: 70px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 2rem;
      backdrop-filter: blur(10px);
    }

    .login-header h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      margin-bottom: 8px;
      font-weight: 700;
    }

    .login-header p {
      font-size: 0.95rem;
      opacity: 0.95;
    }

    .login-form {
      padding: 40px 30px;
    }

    .alert {
      padding: 12px 16px;
      border-radius: 12px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 0.9rem;
      animation: shake 0.5s;
    }

    .alert-danger {
      background: #FEE2E2;
      color: var(--danger);
      border: 1px solid #FECACA;
    }

    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-10px); }
      75% { transform: translateX(10px); }
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: var(--text-dark);
      font-size: 0.95rem;
    }

    .form-label i {
      margin-right: 6px;
      color: var(--primary);
    }

    .input-group {
      position: relative;
    }

    .input-icon {
      position: absolute;
      left: 16px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-light);
      font-size: 1.1rem;
    }

    .form-input {
      width: 100%;
      padding: 14px 16px 14px 45px;
      border: 2px solid #E5E7EB;
      border-radius: 12px;
      font-size: 0.95rem;
      font-family: 'Poppins', sans-serif;
      transition: var(--transition);
      outline: none;
      background: white;
    }

    select.form-input {
      cursor: pointer;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236B7280' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 16px center;
      padding-right: 45px;
    }

    .form-input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
    }

    .form-input.error {
      border-color: var(--danger);
    }

    .password-toggle {
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--text-light);
      cursor: pointer;
      font-size: 1.1rem;
      padding: 5px;
      transition: var(--transition);
    }

    .password-toggle:hover {
      color: var(--primary);
    }

    .form-options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
      font-size: 0.9rem;
    }

    .checkbox-group {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
    }

    .checkbox-group input[type="checkbox"] {
      width: 18px;
      height: 18px;
      cursor: pointer;
      accent-color: var(--primary);
    }

    .checkbox-group label {
      cursor: pointer;
      color: var(--text-dark);
    }

    .forgot-link {
      color: var(--primary);
      text-decoration: none;
      font-weight: 500;
      transition: var(--transition);
    }

    .forgot-link:hover {
      color: var(--primary-dark);
    }

    .btn-submit {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      font-family: 'Poppins', sans-serif;
      box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
    }

    .btn-submit:hover:not(:disabled) {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(139, 92, 246, 0.4);
    }

    .btn-submit:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    .btn-submit .spinner {
      display: none;
      width: 18px;
      height: 18px;
      border: 2px solid rgba(255, 255, 255, 0.3);
      border-top-color: white;
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
    }

    .btn-submit.loading .spinner {
      display: block;
    }

    .btn-submit.loading .btn-text {
      display: none;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    .divider {
      display: flex;
      align-items: center;
      gap: 15px;
      margin: 30px 0;
      color: var(--text-light);
      font-size: 0.9rem;
    }

    .divider::before,
    .divider::after {
      content: "";
      flex: 1;
      height: 1px;
      background: #E5E7EB;
    }

    .social-login {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-bottom: 25px;
    }

    .social-btn {
      padding: 12px;
      border: 2px solid #E5E7EB;
      border-radius: 12px;
      background: white;
      cursor: pointer;
      font-size: 0.9rem;
      font-weight: 500;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: var(--transition);
      font-family: 'Poppins', sans-serif;
    }

    .social-btn:hover {
      border-color: var(--primary);
      background: var(--bg-main);
    }

    .social-btn i {
      font-size: 1.2rem;
    }

    .register-link {
      text-align: center;
      padding-top: 20px;
      border-top: 1px solid #E5E7EB;
      font-size: 0.95rem;
      color: var(--text-light);
    }

    .register-link a {
      color: var(--primary);
      font-weight: 600;
      text-decoration: none;
      transition: var(--transition);
    }

    .register-link a:hover {
      color: var(--primary-dark);
    }

    .back-home {
      text-align: center;
      margin-top: 20px;
    }

    .back-home a {
      color: white;
      text-decoration: none;
      font-size: 0.9rem;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
      transition: var(--transition);
    }

    .back-home a:hover {
      background: rgba(255, 255, 255, 0.3);
    }

    /* RESPONSIVE */
    @media (max-width: 480px) {
      body {
        padding: 15px;
      }

      .login-header {
        padding: 30px 20px;
      }

      .logo-icon {
        width: 60px;
        height: 60px;
        font-size: 1.8rem;
      }

      .login-header h1 {
        font-size: 1.75rem;
      }

      .login-header p {
        font-size: 0.9rem;
      }

      .login-form {
        padding: 30px 20px;
      }

      .form-options {
        flex-direction: column;
        gap: 12px;
        align-items: flex-start;
      }

      .social-login {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <div class="login-container">
    <div class="login-card">
      <div class="login-header">
        <div class="logo-icon">
          <i class="fas fa-flower-tulip"></i>
        </div>
        <h1>Floresia</h1>
        <p>Selamat datang kembali! 🌸</p>
      </div>

      <form class="login-form" action="proses_login.php" method="post" id="loginForm">
        <?php if ($error): ?>
        <div class="alert alert-danger">
          <i class="fas fa-exclamation-circle"></i>
          <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <div class="form-group">
          <label class="form-label" for="username">
            <i class="fas fa-user"></i> Username atau Email
          </label>
          <div class="input-group">
            <i class="input-icon fas fa-user"></i>
            <input 
              type="text" 
              id="username" 
              name="username" 
              class="form-input" 
              placeholder="Masukkan username atau email" 
              required
              autocomplete="username"
            >
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="password">
            <i class="fas fa-lock"></i> Kata Sandi
          </label>
          <div class="input-group">
            <i class="input-icon fas fa-lock"></i>
            <input 
              type="password" 
              id="password" 
              name="password" 
              class="form-input" 
              placeholder="Masukkan kata sandi" 
              required
              autocomplete="current-password"
            >
            <button type="button" class="password-toggle" onclick="togglePassword()">
              <i class="fas fa-eye" id="toggleIcon"></i>
            </button>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="role">
            <i class="fas fa-user-tag"></i> Masuk Sebagai
          </label>
          <div class="input-group">
            <i class="input-icon fas fa-user-tag"></i>
            <select id="role" name="role" class="form-input" required>
              <option value="customer">Customer</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>

        <div class="form-options">
          <div class="checkbox-group">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Ingat saya</label>
          </div>
          <a href="forgot_password.php" class="forgot-link">Lupa password?</a>
        </div>

        <button type="submit" class="btn-submit" id="submitBtn">
          <div class="spinner"></div>
          <span class="btn-text">
            <i class="fas fa-sign-in-alt"></i> Masuk
          </span>
        </button>

        <div class="divider">atau masuk dengan</div>

        <div class="social-login">
          <button type="button" class="social-btn" onclick="alert('Fitur Google Login segera hadir!')">
            <i class="fab fa-google" style="color: #DB4437;"></i>
            Google
          </button>
          <button type="button" class="social-btn" onclick="alert('Fitur Facebook Login segera hadir!')">
            <i class="fab fa-facebook" style="color: #1877F2;"></i>
            Facebook
          </button>
        </div>

        <div class="register-link">
          Belum punya akun? <a href="register.php">Daftar Sekarang</a>
        </div>
      </form>
    </div>

    <div class="back-home">
      <a href="index.php">
        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
      </a>
    </div>
  </div>

  <script>
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const toggleIcon = document.getElementById('toggleIcon');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
      }
    }

    // Form submission with loading state
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      const submitBtn = document.getElementById('submitBtn');
      submitBtn.disabled = true;
      submitBtn.classList.add('loading');
    });

    // Auto-hide error message after 5 seconds
    const alertElement = document.querySelector('.alert');
    if (alertElement) {
      setTimeout(() => {
        alertElement.style.transition = 'opacity 0.5s';
        alertElement.style.opacity = '0';
        setTimeout(() => alertElement.remove(), 500);
      }, 5000);
    }
  </script>

</body>
</html>