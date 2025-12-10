<?php
require_once 'config/database.php';
redirectIfNotLoggedIn();

// Ambil data produk dari database
$query = "SELECT * FROM products ORDER BY jenis, nama";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Produk - Kantin Sehat</title>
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
                    <a href="logout.php" class="btn-logout">Keluar</a>
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="page-header">
            <h1>Menu Produk Kantin Sehat</h1>
            <p>Pilih produk yang ingin Anda beli</p>
        </div>

        <div class="products-grid">
            <?php while($product = mysqli_fetch_assoc($result)): ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php 
                            $icons = ['🥤', '🥛', '🍞', '🍫', '🍜'];
                            echo $icons[$product['id'] - 1] ?? '🍽️';
                        ?>
                    </div>
                    <div class="product-info">
                        <h3><?php echo $product['nama']; ?></h3>
                        <div class="product-type"><?php echo $product['jenis']; ?></div>
                        <div class="product-price">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></div>
                        <div class="product-size">Ukuran: <?php echo $product['ukuran']; ?></div>
                        <div class="product-stock">Stok: <?php echo $product['stok']; ?></div>
                        <form action="transaction.php" method="GET" style="margin-top: 15px;">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" class="btn-select">Pilih Produk</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </main>

    <script>
        // Animasi untuk card produk
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.product-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('fade-in');
            });
        });
    </script>
</body>
</html>