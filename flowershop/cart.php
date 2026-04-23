<?php
require 'koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Handle add to cart (Tidak diubah)
if (isset($_POST['add'])) {
    $id = (int)$_POST['id'];
    $nama = htmlspecialchars($_POST['nama']);
    $harga = (int)$_POST['harga'];
    $gambar = isset($_POST['gambar']) ? htmlspecialchars($_POST['gambar']) : '';
    
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $id) {
            $item['jumlah']++;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $id,
            'nama' => $nama,
            'harga' => $harga,
            'gambar' => $gambar,
            'jumlah' => 1
        ];
    }
    
    $_SESSION['cart_message'] = 'Produk berhasil ditambahkan ke keranjang!';
    header("Location: cart.php");
    exit;
}

// **PERBAIKAN LOGIC UPDATE QUANTITY**
if (isset($_POST['update_qty'])) {
    $id = (int)$_POST['id'];
    // Mengambil kuantitas baru dari input tersembunyi/quantity_new
    $qty = isset($_POST['quantity_new']) ? (int)$_POST['quantity_new'] : (int)$_POST['quantity']; 
    
    // Pastikan qty tidak kurang dari 1, kecuali untuk penghapusan
    if ($qty < 1) {
         // Hapus item jika kuantitas <= 0 (opsional, untuk memastikan integritas data)
        $_SESSION['cart'] = array_values(array_filter($_SESSION['cart'], fn($x) => $x['id'] != $id));
        $_SESSION['cart_message'] = 'Produk dihapus dari keranjang';
    } else {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $id) {
                // Batas maksimal 99
                $item['jumlah'] = min($qty, 99); 
                break;
            }
        }
        $_SESSION['cart_message'] = 'Jumlah produk diperbarui';
    }
    
    header("Location: cart.php");
    exit;
}

// Handle delete (Tidak diubah)
if (isset($_GET['del'])) {
    $del = (int)$_GET['del'];
    $_SESSION['cart'] = array_values(array_filter($_SESSION['cart'], fn($x) => $x['id'] != $del));
    $_SESSION['cart_message'] = 'Produk dihapus dari keranjang';
    header("Location: cart.php");
    exit;
}

// Handle clear cart (Tidak diubah)
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    $_SESSION['cart_message'] = 'Keranjang dikosongkan';
    header("Location: cart.php");
    exit;
}

// Get message (Tidak diubah)
$message = isset($_SESSION['cart_message']) ? $_SESSION['cart_message'] : '';
unset($_SESSION['cart_message']);

// Calculate totals (Tidak diubah)
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['harga'] * $item['jumlah'];
}
// Gratis ongkir jika subtotal >= 500.000
$ongkir = $subtotal >= 500000 ? 0 : 25000; 
$total = $subtotal + $ongkir;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Floresia</title>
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
            --warning: #F59E0B;
            --text-dark: #1F2937;
            --text-light: #6B7280;
            --bg-main: #FDF4FF;
            --bg-card: #FFFFFF;
            --border: #E5E7EB;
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
            background: var(--bg-main);
            color: var(--text-dark);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 20px 60px;
            box-shadow: var(--shadow-md);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-title i {
            font-size: 1.8rem;
        }

        .header-title h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .back-link {
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            transition: var(--transition);
            font-weight: 500;
        }

        .back-link:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateX(-5px);
        }

        /* NOTIFICATION */
        .notification {
            max-width: 1400px;
            margin: 20px auto;
            padding: 0 60px;
        }

        .alert {
            padding: 14px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #D1FAE5;
            color: var(--accent);
            border: 1px solid #A7F3D0;
            animation: slideDown 0.4s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* MAIN CONTAINER */
        main {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 60px;
            flex: 1;
            width: 100%;
        }

        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
        }

        /* EMPTY STATE */
        .empty-cart {
            grid-column: 1 / -1;
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        .empty-cart i {
            font-size: 5rem;
            color: var(--primary);
            opacity: 0.3;
            margin-bottom: 20px;
        }

        .empty-cart h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--text-dark);
            margin-bottom: 12px;
        }

        .empty-cart p {
            color: var(--text-light);
            margin-bottom: 30px;
            font-size: 1.05rem;
        }

        /* CART ITEMS */
        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .cart-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--text-dark);
        }

        .clear-cart-btn {
            color: var(--danger);
            background: none;
            border: 2px solid var(--danger);
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.9rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .clear-cart-btn:hover {
            background: var(--danger);
            color: white;
        }

        .cart-item {
            background: white;
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow-sm);
            /* Layout default desktop */
            grid-template-columns: 100px 1fr auto; 
            gap: 20px;
            align-items: center;
            transition: var(--transition);
            display: grid; /* Tambahkan display: grid agar layoutnya konsisten */
            position: relative; /* Penting untuk posisi tombol hapus di mobile */
        }

        .cart-item:hover {
            box-shadow: var(--shadow-md);
        }

        .item-image {
            width: 100px;
            height: 100px;
            border-radius: 12px;
            overflow: hidden;
            background: var(--bg-main);
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-details {
            display: flex;
            flex-direction: column;
        }

        .item-details h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .item-price {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 12px;
            max-width: 250px; 
            margin-bottom: 10px;
        }

        .quantity-control label {
            font-size: 0.9rem;
            color: var(--text-light);
            font-weight: 500;
        }

        .qty-buttons {
            display: flex;
            align-items: center;
            gap: 6px;
            background: var(--bg-main);
            padding: 4px;
            border-radius: 8px;
        }

        .qty-btn {
            width: 30px; 
            height: 30px; 
            border: none;
            background: white;
            color: var(--primary);
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem; 
            font-weight: 600;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qty-btn:hover {
            background: var(--primary);
            color: white;
        }

        .qty-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        .qty-input {
            width: 35px; 
            text-align: center;
            border: none;
            background: transparent;
            font-size: 0.9rem; 
            font-weight: 600;
            color: var(--text-dark);
            /* Pastikan input quantity tidak bisa diubah manual di mobile */
            -moz-appearance: textfield; 
            appearance: textfield;
        }
        .qty-input::-webkit-outer-spin-button,
        .qty-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .item-subtotal {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-top: 8px;
            /* Layout desktop */
            grid-column: 3; 
            text-align: right;
            border-top: none; 
            padding-top: 0;
            align-self: flex-start;
        }

        .item-subtotal strong {
            color: var(--text-dark);
            font-size: 1.1rem; 
            font-weight: 700;
        }

        .item-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            /* Layout desktop */
            grid-column: 3; 
            grid-row: 1 / span 2; 
        }

        .delete-btn {
            width: 40px;
            height: 40px;
            border: none;
            background: #FEE2E2;
            color: var(--danger);
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .delete-btn:hover {
            background: var(--danger);
            color: white;
            transform: scale(1.05);
        }

        /* CART SUMMARY */
        .cart-summary {
            background: white;
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 100px;
            height: fit-content;
        }

        .summary-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--text-dark);
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            font-size: 0.95rem;
        }

        .summary-row.shipping {
            color: var(--text-light);
        }

        .summary-row.total {
            border-top: 2px solid var(--border);
            margin-top: 10px;
            padding-top: 15px;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .summary-row.total .amount {
            color: var(--primary);
            font-size: 1.5rem;
        }

        .shipping-note {
            background: #DBEAFE;
            border: 1px solid #93C5FD;
            border-radius: 8px;
            padding: 12px;
            margin: 15px 0;
            font-size: 0.85rem;
            color: #1E40AF;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .shipping-note i {
            margin-top: 2px;
        }

        .promo-section {
            margin: 20px 0;
        }

        .promo-input {
            display: flex;
            gap: 8px;
        }

        .promo-input input {
            flex: 1;
            padding: 10px 14px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 0.9rem;
            outline: none;
            transition: var(--transition);
        }

        .promo-input input:focus {
            border-color: var(--primary);
        }

        .promo-btn {
            padding: 10px 18px;
            background: var(--bg-main);
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .promo-btn:hover {
            background: var(--primary);
            color: white;
        }

        .checkout-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
            text-decoration: none;
        }

        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.4);
        }

        .continue-shopping {
            width: 100%;
            padding: 14px;
            background: white;
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 12px;
            text-decoration: none;
        }

        .continue-shopping:hover {
            background: var(--bg-main);
        }

        /* FOOTER */
        footer {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: white;
            padding: 30px 60px;
            text-align: center;
            margin-top: auto;
        }

        footer p {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        /* RESPONSIVE - Perbaikan Mobile */
        @media (max-width: 1024px) {
            header, main, footer {
                padding-left: 30px; 
                padding-right: 30px; 
            }

            .notification {
                padding: 0 30px;
            }

            .cart-layout {
                grid-template-columns: 1fr; /* Stacked columns */
            }

            .cart-summary {
                position: static; /* Summary tidak lagi sticky */
            }
        }

        @media (max-width: 768px) {
            header, .notification, main, footer {
                padding-left: 15px;
                padding-right: 15px;
            }

            .header-title h1 {
                font-size: 1.4rem;
            }

            .header-title i {
                font-size: 1.5rem;
            }

            main {
                padding-top: 20px;
                padding-bottom: 20px;
            }

            /* Perubahan utama: Item Keranjang untuk Mobile */
            .cart-item {
                /* Layout 3 kolom: Gambar | Detail | Hapus/Subtotal */
                grid-template-columns: 80px 1fr auto;
                gap: 15px;
                padding: 15px;
            }
            
            .item-image {
                width: 80px;
                height: 80px;
            }

            .item-details {
                /* Mengambil baris 1, Kolom 2 */
                grid-column: 2;
                grid-row: 1;
            }

            .item-price {
                margin-bottom: 5px; /* Kurangi margin */
            }

            .item-actions {
                /* Mengambil baris 1, Kolom 3 (Hapus) */
                grid-column: 3;
                grid-row: 1;
                flex-direction: row; 
                gap: 0;
            }
            
            .delete-btn {
                width: 30px; 
                height: 30px; 
                font-size: 0.9rem;
            }
            
            .quantity-control {
                /* Mengambil baris 2, Kolom 2 */
                grid-column: 2;
                grid-row: 2;
                margin-bottom: 0; 
                justify-content: flex-start;
            }

            .item-subtotal {
                 /* Mengambil baris 2, Kolom 3 */
                grid-column: 3; 
                grid-row: 2;
                text-align: right;
                align-self: flex-end;
                padding-top: 0;
            }
            
            .item-subtotal strong {
                font-size: 1rem; 
            }

            .cart-header {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
            }

            .cart-header h2 {
                font-size: 1.5rem;
            }

            .summary-title {
                font-size: 1.3rem;
            }
            
             .summary-row.total .amount {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 480px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            .back-link {
                padding: 8px 15px;
                font-size: 0.9rem;
                align-self: flex-start; 
            }

            .item-details h3 {
                font-size: 1rem;
            }

            .item-price {
                font-size: 0.95rem;
            }
            
            .cart-item {
                /* Layout 2 kolom untuk ponsel sangat kecil: Gambar | Detail + Kontrol */
                grid-template-columns: 70px 1fr; 
                grid-template-rows: auto auto auto;
            }
            
            .item-image {
                width: 70px;
                height: 70px;
                grid-column: 1;
                grid-row: 1 / span 2;
            }

            .item-details {
                grid-column: 2;
                grid-row: 1;
            }
            
            .item-actions {
                /* Pindahkan tombol hapus ke dalam item-details atau gunakan posisi absolut */
                position: absolute;
                top: 10px;
                right: 10px;
            }
            
            .quantity-control {
                grid-column: 2;
                grid-row: 2;
            }

            .item-subtotal {
                grid-column: 1 / -1; /* Ambil seluruh lebar */
                grid-row: 3;
                text-align: right;
                border-top: 1px solid var(--border);
                padding-top: 10px;
                margin-top: 10px;
            }
            
            .empty-cart {
                padding: 60px 20px;
            }

            .empty-cart i {
                font-size: 4rem;
            }

            .empty-cart h2 {
                font-size: 1.5rem;
            }
            
            footer p {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="header-content">
            <div class="header-title">
                <i class="fas fa-shopping-cart"></i>
                <h1>Keranjang Belanja</h1>
            </div>
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i>
                Lanjut Belanja
            </a>
        </div>
    </header>

    <?php if ($message): ?>
    <div class="notification">
        <div class="alert">
            <i class="fas fa-check-circle"></i>
            <span><?= htmlspecialchars($message) ?></span>
        </div>
    </div>
    <?php endif; ?>

    <main>
        <?php if (empty($_SESSION['cart'])): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-basket"></i>
                <h2>Keranjang Belanja Kosong</h2>
                <p>Yuk, mulai belanja dan temukan bunga impian Anda!</p>
                <a href="kategori.php" class="checkout-btn" style="max-width: 300px; margin: 0 auto;">
                    <i class="fas fa-shopping-bag"></i>
                    Mulai Belanja
                </a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="cart-items">
                    <div class="cart-header">
                        <h2>Produk (<?= count($_SESSION['cart']) ?>)</h2>
                        <form method="post" onsubmit="return confirm('Yakin ingin mengosongkan keranjang?')">
                            <button type="submit" name="clear_cart" class="clear-cart-btn">
                                <i class="fas fa-trash"></i>
                                Kosongkan Keranjang
                            </button>
                        </form>
                    </div>

                    <?php foreach ($_SESSION['cart'] as $item): 
                        $itemSubtotal = $item['harga'] * $item['jumlah'];
                    ?>
                    <div class="cart-item">
                        
                        <?php
                            // GANTI 'flowershop' di bawah ini sesuai nama folder project Anda!
                            $basePath = 'http://localhost/flowershop/'; 
                            $gambarPathUrl = $basePath . ltrim($item['gambar'], '/');
                            
                            // Path absolut di server untuk cek file (asumsi gambar ada di root/subfolder)
                            $gambarPathLocal = __DIR__ . '/' . $item['gambar'];

                            // Jika file gambar tidak ditemukan di server atau path-nya kosong, gunakan placeholder
                            if (!file_exists($gambarPathLocal) || empty($item['gambar'])) {
                                $gambarPathUrl = 'https://via.placeholder.com/100/8B5CF6/fff?text=' . urlencode($item['nama']);
                            }
                        ?>
                        <div class="item-image">
                            <img src="<?= htmlspecialchars($gambarPathUrl) ?>" alt="<?= htmlspecialchars($item['nama']) ?>">
                        </div>
                        <div class="item-details">
                            <h3><?= htmlspecialchars($item['nama']) ?></h3>
                            <div class="item-price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
                        </div>
                        
                        <form method="post" class="quantity-control">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="quantity_new" id="quantity_new_<?= $item['id'] ?>" value="<?= $item['jumlah'] ?>">
                            <label>Jumlah:</label>
                            <div class="qty-buttons">
                                <button type="button" class="qty-btn" onclick="
                                    let input = document.getElementById('quantity_display_<?= $item['id'] ?>');
                                    let newQty = Math.max(1, parseInt(input.value) - 1);
                                    input.value = newQty;
                                    document.getElementById('quantity_new_<?= $item['id'] ?>').value = newQty;
                                    this.form.submit();
                                " <?= $item['jumlah'] <= 1 ? 'disabled' : '' ?>>
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" id="quantity_display_<?= $item['id'] ?>" name="quantity" class="qty-input" value="<?= $item['jumlah'] ?>" min="1" max="99" readonly>
                                <button type="button" class="qty-btn" onclick="
                                    let input = document.getElementById('quantity_display_<?= $item['id'] ?>');
                                    let newQty = Math.min(99, parseInt(input.value) + 1);
                                    input.value = newQty;
                                    document.getElementById('quantity_new_<?= $item['id'] ?>').value = newQty;
                                    this.form.submit();
                                " <?= $item['jumlah'] >= 99 ? 'disabled' : '' ?>>
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <button type="submit" name="update_qty" style="display: none;"></button>
                        </form>
                        
                         <div class="item-subtotal">
                            Subtotal: <strong>Rp <?= number_format($itemSubtotal, 0, ',', '.') ?></strong>
                        </div>

                        <div class="item-actions">
                            <button onclick="if(confirm('Hapus produk ini dari keranjang?')) window.location.href='?del=<?= $item['id'] ?>'" class="delete-btn" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <h3 class="summary-title">Ringkasan Belanja</h3>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                    </div>

                    <div class="summary-row shipping">
                        <span>Ongkos Kirim</span>
                        <span><?= $ongkir == 0 ? 'GRATIS' : 'Rp ' . number_format($ongkir, 0, ',', '.') ?></span>
                    </div>

                    <?php if ($subtotal < 500000): ?>
                    <div class="shipping-note">
                        <i class="fas fa-info-circle"></i>
                        <span>Belanja Rp <?= number_format(500000 - $subtotal, 0, ',', '.') ?> lagi untuk gratis ongkir!</span>
                    </div>
                    <?php else: ?>
                    <div class="shipping-note" style="background: #D1FAE5; border-color: #A7F3D0; color: #047857;">
                        <i class="fas fa-check-circle"></i>
                        <span>Selamat! Anda mendapat gratis ongkir</span>
                    </div>
                    <?php endif; ?>

                    <div class="promo-section">
                        <div class="promo-input">
                            <input type="text" placeholder="Kode promo / voucher" id="promoCode">
                            <button class="promo-btn" onclick="alert('Fitur promo code segera hadir!')">
                                <i class="fas fa-tag"></i>
                            </button>
                        </div>
                    </div>

                    <div class="summary-row total">
                        <span>Total</span>
                        <span class="amount">Rp <?= number_format($total, 0, ',', '.') ?></span>
                    </div>

                    <a href="checkout.php" class="checkout-btn">
                        <i class="fas fa-credit-card"></i>
                        Lanjut ke Pembayaran
                    </a>

                    <a href="kategori.php" class="continue-shopping">
                        <i class="fas fa-arrow-left"></i>
                        Lanjut Belanja
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p><i class="fas fa-phone"></i> Hubungi: 0812-3456-7890 | © 2025 <strong>Floresia</strong> - Hadirkan Keindahan yang Bermakna</p>
    </footer>

    <script>
        // Auto-hide notification
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s, transform 0.5s';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 500);
            }, 3000);
        }
    </script>
</body>
</html>