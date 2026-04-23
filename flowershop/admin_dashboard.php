<?php
require 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah sudah login dan role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get statistics
$stats = [
    'total_produk' => 0,
    'total_pesanan' => 0,
    'total_customer' => 0,
    'revenue_bulan_ini' => 0,
    'pesanan_pending' => 0,
    'produk_stok_habis' => 0
];

// Total produk
$result = $conn->query("SELECT COUNT(*) as total FROM produk");
if ($result) {
    $stats['total_produk'] = $result->fetch_assoc()['total'];
}

// Total pesanan (jika ada tabel pesanan)
$result = $conn->query("SELECT COUNT(*) as total FROM pesanan WHERE 1");
if ($result) {
    $stats['total_pesanan'] = $result->fetch_assoc()['total'];
}

// Total customer (jika ada tabel users)
$result = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='customer'");
if ($result) {
    $stats['total_customer'] = $result->fetch_assoc()['total'];
}

// Revenue bulan ini
$result = $conn->query("SELECT SUM(total) as revenue FROM pesanan WHERE MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())");
if ($result) {
    $row = $result->fetch_assoc();
    $stats['revenue_bulan_ini'] = $row['revenue'] ?? 0;
}

// Pesanan pending
$result = $conn->query("SELECT COUNT(*) as total FROM pesanan WHERE status='pending'");
if ($result) {
    $stats['pesanan_pending'] = $result->fetch_assoc()['total'];
}

// Produk stok habis
$result = $conn->query("SELECT COUNT(*) as total FROM produk WHERE stok = 0");
if ($result) {
    $stats['produk_stok_habis'] = $result->fetch_assoc()['total'];
}

// Recent orders (5 terbaru)
$recent_orders = [];
$result = $conn->query("SELECT p.*, u.nama as nama_customer FROM pesanan p LEFT JOIN users u ON p.user_id = u.id ORDER BY p.tanggal DESC LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recent_orders[] = $row;
    }
}

// Top products
$top_products = [];
$result = $conn->query("SELECT p.nama, COUNT(dp.id) as total_terjual FROM detail_pesanan dp JOIN produk p ON dp.produk_id = p.id GROUP BY dp.produk_id ORDER BY total_terjual DESC LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $top_products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Floresia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #8B5CF6;
      --primary-dark: #7C3AED;
      --secondary: #EC4899;
      --success: #10B981;
      --warning: #F59E0B;
      --danger: #EF4444;
      --info: #3B82F6;
      --text-dark: #1F2937;
      --text-light: #6B7280;
      --bg-main: #F9FAFB;
      --bg-card: #FFFFFF;
      --border: #E5E7EB;
      --shadow-sm: 0 2px 8px rgba(139, 92, 246, 0.08);
      --shadow-md: 0 4px 16px rgba(139, 92, 246, 0.12);
      --shadow-lg: 0 10px 30px rgba(139, 92, 246, 0.15);
      --radius: 16px;
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      --sidebar-width: 260px;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--bg-main);
      color: var(--text-dark);
      line-height: 1.6;
    }

    .dashboard-layout {
      display: flex;
      min-height: 100vh;
    }

    /* SIDEBAR */
    .sidebar {
      width: var(--sidebar-width);
      background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white;
      position: fixed;
      left: 0;
      top: 0;
      bottom: 0;
      overflow-y: auto;
      transition: var(--transition);
      z-index: 1000;
      box-shadow: var(--shadow-lg);
    }

    .sidebar-header {
      padding: 25px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .sidebar-header i {
      font-size: 2rem;
    }

    .sidebar-header h1 {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      font-weight: 700;
    }

    .sidebar-menu {
      padding: 20px 0;
    }

    .menu-section {
      margin-bottom: 25px;
    }

    .menu-label {
      padding: 0 20px;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: rgba(255, 255, 255, 0.5);
      margin-bottom: 8px;
    }

    .menu-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 20px;
      color: rgba(255, 255, 255, 0.9);
      text-decoration: none;
      transition: var(--transition);
      position: relative;
    }

    .menu-item:hover,
    .menu-item.active {
      background: rgba(255, 255, 255, 0.1);
      color: white;
    }

    .menu-item.active::before {
      content: "";
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 4px;
      background: white;
    }

    .menu-item i {
      width: 24px;
      font-size: 1.1rem;
    }

    .menu-item .badge {
      margin-left: auto;
      background: var(--danger);
      color: white;
      font-size: 0.75rem;
      padding: 2px 8px;
      border-radius: 12px;
      font-weight: 600;
    }

    .sidebar-footer {
      padding: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      margin-top: auto;
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 12px;
      margin-bottom: 12px;
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
    }

    .user-details {
      flex: 1;
    }

    .user-details .name {
      font-weight: 600;
      font-size: 0.95rem;
    }

    .user-details .role {
      font-size: 0.8rem;
      opacity: 0.8;
    }

    .logout-btn {
      width: 100%;
      padding: 10px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: white;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
      transition: var(--transition);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
    }

    .logout-btn:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    /* MAIN CONTENT */
    .main-content {
      flex: 1;
      margin-left: var(--sidebar-width);
      padding: 30px;
      transition: var(--transition);
    }

    /* HEADER */
    .page-header {
      margin-bottom: 35px;
    }

    .page-title {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      color: var(--text-dark);
      margin-bottom: 8px;
    }

    .page-subtitle {
      color: var(--text-light);
      font-size: 1rem;
    }

    /* STATS CARDS */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card {
      background: white;
      border-radius: var(--radius);
      padding: 25px;
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
      position: relative;
      overflow: hidden;
    }

    .stat-card::before {
      content: "";
      position: absolute;
      top: 0;
      right: 0;
      width: 100px;
      height: 100px;
      background: var(--primary);
      opacity: 0.05;
      border-radius: 50%;
      transform: translate(30%, -30%);
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-md);
    }

    .stat-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 15px;
    }

    .stat-icon {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: white;
    }

    .stat-icon.primary { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); }
    .stat-icon.success { background: linear-gradient(135deg, #10B981, #059669); }
    .stat-icon.warning { background: linear-gradient(135deg, #F59E0B, #D97706); }
    .stat-icon.danger { background: linear-gradient(135deg, #EF4444, #DC2626); }
    .stat-icon.info { background: linear-gradient(135deg, #3B82F6, #2563EB); }
    .stat-icon.secondary { background: linear-gradient(135deg, var(--secondary), #DB2777); }

    .stat-value {
      font-size: 2rem;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 5px;
    }

    .stat-label {
      color: var(--text-light);
      font-size: 0.9rem;
    }

    .stat-trend {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-size: 0.85rem;
      margin-top: 8px;
      padding: 4px 8px;
      border-radius: 6px;
    }

    .stat-trend.up {
      background: #D1FAE5;
      color: #059669;
    }

    .stat-trend.down {
      background: #FEE2E2;
      color: #DC2626;
    }

    /* CONTENT GRID */
    .content-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 25px;
      margin-bottom: 30px;
    }

    .card {
      background: white;
      border-radius: var(--radius);
      padding: 25px;
      box-shadow: var(--shadow-sm);
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid var(--border);
    }

    .card-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.3rem;
      color: var(--text-dark);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .card-title i {
      color: var(--primary);
    }

    .view-all {
      color: var(--primary);
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 500;
      transition: var(--transition);
    }

    .view-all:hover {
      color: var(--primary-dark);
    }

    /* TABLE */
    .table-container {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      text-align: left;
      padding: 12px;
      background: var(--bg-main);
      color: var(--text-dark);
      font-weight: 600;
      font-size: 0.9rem;
    }

    td {
      padding: 12px;
      border-bottom: 1px solid var(--border);
      font-size: 0.9rem;
    }

    tr:hover {
      background: var(--bg-main);
    }

    .status-badge {
      padding: 4px 12px;
      border-radius: 12px;
      font-size: 0.8rem;
      font-weight: 500;
      display: inline-block;
    }

    .status-badge.pending {
      background: #FEF3C7;
      color: #92400E;
    }

    .status-badge.processing {
      background: #DBEAFE;
      color: #1E40AF;
    }

    .status-badge.completed {
      background: #D1FAE5;
      color: #065F46;
    }

    .status-badge.cancelled {
      background: #FEE2E2;
      color: #991B1B;
    }

    /* EMPTY STATE */
    .empty-state {
      text-align: center;
      padding: 40px 20px;
      color: var(--text-light);
    }

    .empty-state i {
      font-size: 3rem;
      opacity: 0.3;
      margin-bottom: 15px;
    }

    /* QUICK ACTIONS */
    .quick-actions {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
    }

    .action-btn {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 15px 20px;
      background: var(--bg-main);
      border: 2px solid var(--border);
      border-radius: 12px;
      text-decoration: none;
      color: var(--text-dark);
      font-weight: 500;
      transition: var(--transition);
    }

    .action-btn:hover {
      border-color: var(--primary);
      background: white;
      transform: translateY(-2px);
      box-shadow: var(--shadow-sm);
    }

    .action-btn i {
      font-size: 1.3rem;
      color: var(--primary);
    }

    /* MOBILE TOGGLE */
    .mobile-toggle {
      display: none;
      position: fixed;
      top: 20px;
      left: 20px;
      width: 45px;
      height: 45px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      z-index: 1001;
      box-shadow: var(--shadow-md);
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
    }

    /* RESPONSIVE */
    @media (max-width: 1024px) {
      .content-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }

      .sidebar.active {
        transform: translateX(0);
      }

      .main-content {
        margin-left: 0;
        padding: 80px 20px 20px;
      }

      .mobile-toggle {
        display: flex;
      }

      .stats-grid {
        grid-template-columns: 1fr;
      }

      .page-title {
        font-size: 1.5rem;
      }

      .quick-actions {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <div class="dashboard-layout">
    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <i class="fas fa-flower-tulip"></i>
        <h1>Floresia</h1>
      </div>

      <nav class="sidebar-menu">
        <div class="menu-section">
          <div class="menu-label">Main Menu</div>
          <a href="admin_dashboard.php" class="menu-item active">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
          </a>
          <a href="kelola_produk.php" class="menu-item">
            <i class="fas fa-box"></i>
            <span>Kelola Produk</span>
            <?php if ($stats['produk_stok_habis'] > 0): ?>
            <span class="badge"><?= $stats['produk_stok_habis'] ?></span>
            <?php endif; ?>
          </a>
          <a href="pesanan_admin.php" class="menu-item">
            <i class="fas fa-shopping-cart"></i>
            <span>Pesanan</span>
            <?php if ($stats['pesanan_pending'] > 0): ?>
            <span class="badge"><?= $stats['pesanan_pending'] ?></span>
            <?php endif; ?>
          </a>
          <a href="kelola_customer.php" class="menu-item">
            <i class="fas fa-users"></i>
            <span>Customer</span>
          </a>
        </div>

        <div class="menu-section">
          <div class="menu-label">Reports</div>
          <a href="laporan.php" class="menu-item">
            <i class="fas fa-chart-line"></i>
            <span>Laporan Penjualan</span>
          </a>
          <a href="analytics.php" class="menu-item">
            <i class="fas fa-chart-pie"></i>
            <span>Analytics</span>
          </a>
        </div>

        <div class="menu-section">
          <div class="menu-label">Settings</div>
          <a href="pengaturan.php" class="menu-item">
            <i class="fas fa-cog"></i>
            <span>Pengaturan</span>
          </a>
        </div>
      </nav>

      <div class="sidebar-footer">
        <div class="user-info">
          <div class="user-avatar">
            <i class="fas fa-user-shield"></i>
          </div>
          <div class="user-details">
            <div class="name"><?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?></div>
            <div class="role">Administrator</div>
          </div>
        </div>
        <a href="logout.php" class="logout-btn">
          <i class="fas fa-sign-out-alt"></i>
          Logout
        </a>
      </div>
    </aside>

    <!-- MOBILE TOGGLE -->
    <button class="mobile-toggle" onclick="toggleSidebar()">
      <i class="fas fa-bars"></i>
    </button>

    <!-- MAIN CONTENT -->
    <main class="main-content">
      <!-- PAGE HEADER -->
      <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang kembali! Berikut ringkasan bisnis Anda hari ini.</p>
      </div>

      <!-- STATS CARDS -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-header">
            <div>
              <div class="stat-value"><?= number_format($stats['total_produk']) ?></div>
              <div class="stat-label">Total Produk</div>
            </div>
            <div class="stat-icon primary">
              <i class="fas fa-box"></i>
            </div>
          </div>
          <?php if ($stats['produk_stok_habis'] > 0): ?>
          <div class="stat-trend down">
            <i class="fas fa-exclamation-triangle"></i>
            <?= $stats['produk_stok_habis'] ?> stok habis
          </div>
          <?php endif; ?>
        </div>

        <div class="stat-card">
          <div class="stat-header">
            <div>
              <div class="stat-value"><?= number_format($stats['total_pesanan']) ?></div>
              <div class="stat-label">Total Pesanan</div>
            </div>
            <div class="stat-icon success">
              <i class="fas fa-shopping-cart"></i>
            </div>
          </div>
          <div class="stat-trend up">
            <i class="fas fa-arrow-up"></i>
            <?= $stats['pesanan_pending'] ?> pending
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-header">
            <div>
              <div class="stat-value"><?= number_format($stats['total_customer']) ?></div>
              <div class="stat-label">Total Customer</div>
            </div>
            <div class="stat-icon info">
              <i class="fas fa-users"></i>
            </div>
          </div>
          <div class="stat-trend up">
            <i class="fas fa-arrow-up"></i>
            +12% bulan ini
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-header">
            <div>
              <div class="stat-value">Rp <?= number_format($stats['revenue_bulan_ini'], 0, ',', '.') ?></div>
              <div class="stat-label">Revenue Bulan Ini</div>
            </div>
            <div class="stat-icon secondary">
              <i class="fas fa-chart-line"></i>
            </div>
          </div>
          <div class="stat-trend up">
            <i class="fas fa-arrow-up"></i>
            +8.5% vs bulan lalu
          </div>
        </div>
      </div>

      <!-- QUICK ACTIONS -->
      <div class="card" style="margin-bottom: 30px;">
        <div class="card-header">
          <h2 class="card-title">
            <i class="fas fa-bolt"></i>
            Quick Actions
          </h2>
        </div>
        <div class="quick-actions">
          <a href="kelola_produk.php?action=add" class="action-btn">
            <i class="fas fa-plus-circle"></i>
            <span>Tambah Produk Baru</span>
          </a>
          <a href="pesanan_admin.php?status=pending" class="action-btn">
            <i class="fas fa-clock"></i>
            <span>Proses Pesanan</span>
          </a>
          <a href="laporan.php" class="action-btn">
            <i class="fas fa-file-download"></i>
            <span>Download Laporan</span>
          </a>
          <a href="pengaturan.php" class="action-btn">
            <i class="fas fa-cog"></i>
            <span>Pengaturan Toko</span>
          </a>
        </div>
      </div>

      <!-- CONTENT GRID -->
      <div class="content-grid">
        <!-- RECENT ORDERS -->
        <div class="card">
          <div class="card-header">
            <h2 class="card-title">
              <i class="fas fa-shopping-bag"></i>
              Pesanan Terbaru
            </h2>
            <a href="pesanan_admin.php" class="view-all">Lihat Semua →</a>
          </div>
          <div class="table-container">
            <?php if (empty($recent_orders)): ?>
            <div class="empty-state">
              <i class="fas fa-inbox"></i>
              <p>Belum ada pesanan</p>
            </div>
            <?php else: ?>
            <table>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Customer</th>
                  <th>Total</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recent_orders as $order): ?>
                <tr>
                  <td>#<?= $order['id'] ?></td>
                  <td><?= htmlspecialchars($order['nama_customer'] ?? 'Guest') ?></td>
                  <td>Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                  <td><span class="status-badge <?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <?php endif; ?>
          </div>
        </div>

        <!-- TOP PRODUCTS -->
        <div class="card">
          <div class="card-header">
            <h2 class="card-title">
              <i class="fas fa-star"></i>
              Produk Terlaris
            </h2>
          </div>
          <?php if (empty($top_products)): ?>
          <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <p>Belum ada data penjualan</p>
          </div>
          <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>Produk</th>
                <th>Terjual</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($top_products as $product): ?>
              <tr>
                <td><?= htmlspecialchars($product['nama']) ?></td>
                <td><strong><?= $product['total_terjual'] ?></strong></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <?php endif; ?>
        </div>
      </div>
    </main>
  </div>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('active');
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event)) {
      const sidebar = document.getElementById('sidebar');}
      const toggle = document.querySelector('.mobile-toggle');
      
      if (window.innerWidth <= 768) {
        if (!sidebar.contains(event.target) && !toggle.contains(event.target)) }