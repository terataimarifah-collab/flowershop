<?php
require 'koneksi.php';

// Jalankan session hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login dan role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Logika pemrosesan status (jika ada)
// Biasanya ini akan mengarahkan ke update_status.php
if (isset($_GET['action']) && isset($_GET['id'])) {
    $pesanan_id = (int)$_GET['id'];
    $new_status = $_GET['action'];

    if (in_array($new_status, ['diproses', 'dikirim', 'selesai'])) {
        $stmt = $conn->prepare("UPDATE pesanan SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $pesanan_id);
        $stmt->execute();
        $stmt->close();
        // Redirect untuk menghilangkan parameter GET dari URL
        header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Pelanggan - Admin Floresia</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Variabel Tema */
        :root {
            --primary: #8B5CF6; /* Ungu */
            --secondary: #EC4899; /* Pink */
            --bg-main: #FDF4FF; /* Latar belakang sangat muda */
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
            color: var(--primary);
            margin-bottom: 25px;
            font-size: 2.2rem;
            border-bottom: 2px solid #EEE;
            padding-bottom: 10px;
        }

        /* --- TABLE STYLING --- */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
            border-radius: var(--radius);
            overflow: hidden; /* Penting untuk border-radius */
        }
        
        th, td {
            padding: 12px 10px;
            text-align: left;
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
        
        tr:nth-child(even) {
            background-color: #FAF5FF; /* Warna lembut selang-seling */
        }
        
        tr:hover { 
            background: #FEEAFF; 
            cursor: pointer;
        }
        
        /* --- BUTTONS & STATUS --- */
        .btn-group {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
        .btn-action {
            display: inline-block;
            color: white;
            text-decoration: none;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            transition: 0.3s;
        }
        .btn-action:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .btn-detail { background-color: var(--primary-dark); }
        .btn-process { background-color: #10B981; /* Accent Hijau */ }
        .btn-send { background-color: #3B82F6; /* Biru */ }
        .btn-done { background-color: #F59E0B; /* Kuning */ }
        
        .btn-back {
            background: #E5E7EB; 
            color: #333;
            padding: 8px 15px;
            border-radius: var(--radius);
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        .btn-back:hover { background: #D1D5DB; }

        /* STATUS BADGE */
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending { background-color: #FEF3C7; color: #D97706; }
        .status-diproses { background-color: #D1FAE5; color: #059669; }
        .status-dikirim { background-color: #DBEAFE; color: #2563EB; }
        .status-selesai { background-color: #FCE7F6; color: var(--secondary); }
        
        /* Responsive */
        @media (max-width: 900px) {
            .container {
                margin: 20px;
                padding: 15px;
            }
            table {
                font-size: 0.9rem;
            }
            th, td {
                padding: 8px 5px;
            }
            /* Menyembunyikan beberapa kolom pada layar kecil */
            .hide-on-mobile { display: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <a href="admin_dashboard.php" class="btn-back">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
    <h1>🛍️ Daftar Pesanan Pelanggan</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Tanggal</th>
            <th>Nama Pemesan</th>
            <th class="hide-on-mobile">Telepon</th>
            <th class="hide-on-mobile">Alamat</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        // Query untuk mengambil semua pesanan, digabung dengan nama pengguna (jika Anda memiliki FK ke tabel pengguna)
        // Jika Anda hanya mengandalkan kolom 'nama' di tabel 'pesanan', gunakan:
        $sql = "SELECT * FROM pesanan ORDER BY id DESC";
        $res = $conn->query($sql);

        if ($res && $res->num_rows > 0):
            while ($row = $res->fetch_assoc()):
                // Menentukan kelas CSS untuk status
                $status_class = 'status-' . strtolower($row['status']);
        ?>
        <tr onclick="window.location='admin_detail_pesanan.php?id=<?= $row['id'] ?>'">
            <td><?= $row['id'] ?></td>
            <td><?= date('d M y', strtotime($row['tanggal'])) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td class="hide-on-mobile"><?= htmlspecialchars($row['telepon']) ?></td>
            <td class="hide-on-mobile"><?= substr(htmlspecialchars($row['alamat']), 0, 30) . '...' ?></td>
            <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
            
            <td>
                <span class="status-badge <?= $status_class ?>">
                    <?= ucfirst($row['status']) ?>
                </span>
            </td>
            
            <td>
                <div class="btn-group">
                    <a href="admin_detail_pesanan.php?id=<?= $row['id'] ?>" class="btn-action btn-detail" title="Lihat Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                    
                    <?php if ($row['status'] == 'pending'): ?>
                        <a href="?action=diproses&id=<?= $row['id'] ?>" class="btn-action btn-process" title="Ubah ke Diproses">
                            <i class="fas fa-cog"></i>
                        </a>
                    <?php elseif ($row['status'] == 'diproses'): ?>
                        <a href="?action=dikirim&id=<?= $row['id'] ?>" class="btn-action btn-send" title="Ubah ke Dikirim">
                            <i class="fas fa-shipping-fast"></i>
                        </a>
                    <?php elseif ($row['status'] == 'dikirim'): ?>
                         <a href="?action=selesai&id=<?= $row['id'] ?>" class="btn-action btn-done" title="Ubah ke Selesai">
                            <i class="fas fa-check-circle"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="8" style="text-align: center; padding: 20px;">Belum ada pesanan masuk saat ini 😔</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>