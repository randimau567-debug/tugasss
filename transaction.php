<?php
require_once 'config/database.php';
redirectIfNotLoggedIn();

$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
$message = '';

// Ambil data produk yang dipilih
$product = null;
if ($product_id > 0) {
    $query = "SELECT * FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);
}

// Prosimpan transaksi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $product) {
    $qty = (int)$_POST['qty'];
    $total = $product['harga'] * $qty;
    
    // Cek stok
    if ($qty <= $product['stok']) {
        // Simpan transaksi
        $insert_query = "INSERT INTO transactions (product_id, qty, total) 
                        VALUES ($product_id, $qty, $total)";
        
        if (mysqli_query($conn, $insert_query)) {
            // Update stok
            $update_stok = "UPDATE products SET stok = stok - $qty WHERE id = $product_id";
            mysqli_query($conn, $update_stok);
            
            $message = "✅ Transaksi berhasil disimpan! Total: Rp " . number_format($total, 0, ',', '.');
            
            // Refresh data produk
            $query = "SELECT * FROM products WHERE id = $product_id";
            $result = mysqli_query($conn, $query);
            $product = mysqli_fetch_assoc($result);
        } else {
            $message = "❌ Gagal menyimpan transaksi: " . mysqli_error($conn);
        }
    } else {
        $message = "❌ Stok tidak mencukupi! Stok tersedia: " . $product['stok'];
    }
}

if (!$product) {
    header("Location: menu.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Kantin Sehat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="app-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <span>🍏 Kantin Sehat</span>
                </div>
                <div class="user-info">
                    <span>Halo, <?php echo $_SESSION['username']; ?>!</span>
                    <a href="menu.php" class="btn-logout">Kembali ke Menu</a>
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="transaction-container">
            <div class="transaction-header">
                <h2>Transaksi Pembelian</h2>
                <p>Lengkapi data transaksi Anda</p>
            </div>

            <?php if($message): ?>
                <div class="success-message" id="message">
                    <?php echo $message; ?>
                </div>
                <script>
                    setTimeout(() => {
                        document.getElementById('message').style.display = 'none';
                    }, 5000);
                </script>
            <?php endif; ?>

            <div class="selected-product">
                <h3>Produk yang Dipilih</h3>
                <div class="product-details">
                    <div class="detail-item">
                        <span class="detail-label">Nama Produk:</span>
                        <span class="detail-value"><?php echo $product['nama']; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Jenis:</span>
                        <span class="detail-value"><?php echo $product['jenis']; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Harga:</span>
                        <span class="detail-value">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Ukuran:</span>
                        <span class="detail-value"><?php echo $product['ukuran']; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Stok Tersedia:</span>
                        <span class="detail-value"><?php echo $product['stok']; ?></span>
                    </div>
                </div>
            </div>

            <form method="POST" action="">
                <div class="quantity-input">
                    <label for="qty">Jumlah yang dibeli:</label>
                    <input type="number" id="qty" name="qty" 
                           min="1" max="<?php echo $product['stok']; ?>" 
                           value="1" required onchange="calculateTotal()">
                </div>

                <div class="total-section">
                    <div>Total Harga:</div>
                    <div class="total-amount" id="totalAmount">
                        Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?>
                    </div>
                </div>

                <button type="submit" class="btn-save">💾 Simpan Transaksi</button>
            </form>
        </div>
    </main>

    <script>
        function calculateTotal() {
            const qty = document.getElementById('qty').value;
            const price = <?php echo $product['harga']; ?>;
            const total = qty * price;
            document.getElementById('totalAmount').textContent = 
                'Rp ' + total.toLocaleString('id-ID');
        }

        // Hitung total saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('qty').addEventListener('input', calculateTotal);
        });
    </script>
</body>
</html>l;