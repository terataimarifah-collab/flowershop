<?php
require 'koneksi.php';

// Jalankan session hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// --- Logika Penghapusan Produk (Menggunakan GET Action) ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    
    // Hapus produk menggunakan prepared statement untuk keamanan
    $stmt = $conn->prepare("DELETE FROM produk WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Produk berhasil dihapus!";
    } else {
        $_SESSION['error_message'] = "Gagal menghapus produk. Pastikan tidak ada data terkait di tabel lain.";
    }
    $stmt->close();
    header("Location: admin_produk.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin Floresia</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Variabel Tema */
        :root {
            --primary: #8B5CF6; /* Ungu */
            --primary-dark: #7C3AED;
            --secondary: #EC4899; /* Pink */
            --accent-green: #10B981;
            --danger: #EF4444;
            --bg-main: #FDF4FF; 
            --text-dark: #1F2937;
            --font-serif: 'Playfair Display', serif;
            --font-sans: 'Poppins', sans-serif;
            --radius: 12px;
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg-main);
            color: var(--text-dark);
        }
        
        .container {
            max-width: 1200px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
        }
        
        h1 {
            font-family: var(--font-serif);
            text-align: center;
            color: var(--primary-dark);
            margin-bottom: 25px;
            font-size: 2.2rem;
        }

        /* --- NOTIFIKASI --- */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success { background-color: #D1FAE5; color: var(--accent-green); }
        .alert-error { background-color: #FEE2E2; color: var(--danger); }
        
        /* --- ACTION BAR --- */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: var(--radius);
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-add { 
            background: linear-gradient(135deg, var(--accent-green), #059669); 
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
        }
        .btn-add:hover { 
            opacity: 0.9;
            transform: translateY(-1px);
        }
        
        .btn-back {
            background: #E5E7EB; 
            color: var(--text-dark);
            box-shadow: none;
        }
        .btn-back:hover { background: #D1D5DB; }

        /* --- TABLE STYLING --- */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: var(--radius);
            overflow: hidden; 
        }
        
        th, td {
            padding: 12px 10px;
            text-align: center;
            border-bottom: 1px solid #F3F4F6;
        }

        th {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        tr:nth-child(even) { background-color: #FAF5FF; } 
        tr:hover { background: #FEEAFF; }
        
        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        /* --- Aksi Tombol di dalam Tabel --- */
        .btn-table-group {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
        .btn-edit, .btn-delete {
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 0.8rem;
            transition: 0.3s;
        }
        .btn-edit { background-color: var(--primary); }
        .btn-delete { background-color: var(--danger); }
        
        .btn-edit:hover, .btn-delete:hover { opacity: 0.9; transform: scale(1.05); }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                margin: 20px;
                padding: 15px;
            }
            .action-bar {
                flex-direction: column;
                gap: 15px;
            }
            table {
                font-size: 0.9rem;
            }
            .product-image {
                width: 40px;
                height: 40px;
            }
            .hide-on-mobile { display: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>📦 Kelola Produk</h1>

    <?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <span><?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?></span>
    </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-triangle"></i>
        <span><?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?></span>
    </div>
    <?php endif; ?>

    <div class="action-bar">
        <a href="tambah_produk.php" class="btn-action btn-add">
            <i class="fas fa-plus-circle"></i> Tambah Produk Baru
        </a>
        <a href="admin_dashboard.php" class="btn-action btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th class="hide-on-mobile">Gambar</th>
                <th>Nama Produk</th>
                <th class="hide-on-mobile">Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // Query untuk mengambil data produk dan nama kategori
        $sql = "SELECT p.*, k.nama AS kategori FROM produk p 
                LEFT JOIN kategori k ON p.kategori_id = k.id
                ORDER BY p.id DESC";
        $res = $conn->query($sql);

        if ($res && $res->num_rows > 0):
            while ($row = $res->fetch_assoc()):
                // **PERBAIKAN SINTAKSIS DI SINI:** Menentukan warna dalam string PHP
                $stok_color = ($row['stok'] < 5) ? 'var(--danger)' : 'var(--accent-green)';
        ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td class="hide-on-mobile">
                    <img src="..flowershop/img/<?= htmlspecialchars($row['gambar'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($row['nama']) ?>" class="product-image">
                </td>
                <td style="text-align: left;"><?= htmlspecialchars($row['nama']) ?></td>
                <td class="hide-on-mobile"><?= $row['kategori'] ?? '-' ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td>
                    <span style="font-weight: 600; color: <?= $stok_color; ?>;">
                        <?= $row['stok'] ?>
                    </span>
                </td>
                <td>
                    <div class="btn-table-group">
                        <a href="edit_produk.php?id=<?= $row['id'] ?>" class="btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?action=delete&id=<?= $row['id'] ?>" class="btn-delete" title="Hapus"
                            onclick="return confirm('Yakin ingin menghapus produk <?= htmlspecialchars($row['nama']) ?>? Tindakan ini tidak dapat dibatalkan.')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </div>
                </td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="7" style="text-align: center; padding: 20px;">Belum ada produk. Tambahkan yang pertama! 🌸</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    // Hapus notifikasi setelah 5 detik
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = 0;
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
</script>

</body>
</html>