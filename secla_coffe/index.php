
<?php
require_once "config/koneksi.php";

$stmt = $pdo->query(
    "SELECT * FROM products
     WHERE is_available = 1
     ORDER BY id DESC"
);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Secla Coffee | Coffee & Good Mood</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
    <a href="#" class="logo">
        secla<span>.</span>coffee
    </a>

    <nav>
        <a href="#home">Home</a>
        <a href="#menu">Menu</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
    </nav>

    <a href="#menu" class="nav-button">Order Now</a>
</header>


<!-- HERO -->
<section class="hero" id="home">

    <div class="hero-content">

        <p class="subtitle">WELCOME TO SECLA COFFEE</p>

        <h1>
            Good Coffee,<br>
            <span>Good Mood.</span>
        </h1>

        <p class="hero-description">
            Temukan rasa kopi favoritmu dan nikmati
            setiap momen bersama Secla Coffee.
        </p>

        <a href="#menu" class="primary-button">
            Explore Our Menu →
        </a>

    </div>

    <div class="hero-image">
        <div class="coffee-circle">☕</div>
        <p>Freshly Brewed Every Day</p>
    </div>

</section>


<!-- MENU -->
<section class="menu-section" id="menu">

    <div class="section-heading">
        <p class="subtitle">OUR MENU</p>
        <h2>Discover Our <span>Menu</span></h2>
        <p>Pilih minuman favoritmu hari ini.</p>
    </div>

    <div class="menu-grid">

        <?php foreach ($products as $product): ?>

            <div class="menu-card">

                <div class="product-image">
                    <?= htmlspecialchars($product['emoji']) ?>
                </div>

                <div class="product-info">

                    <span class="category">
                        <?= htmlspecialchars($product['category']) ?>
                    </span>

                    <h3>
                        <?= htmlspecialchars($product['name']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($product['description']) ?>
                    </p>

                    <div class="product-bottom">

                        <strong>
                            Rp <?= number_format($product['price'], 0, ',', '.') ?>
                        </strong>

                        <button
                            class="add-button"
                            data-id="<?= (int)$product['id'] ?>"
                            data-name="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                            data-price="<?= (int)$product['price'] ?>"
                        >
                            + Add
                        </button>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>


<!-- ABOUT -->
<section class="about-section" id="about">

    <div class="about-content">

        <p class="subtitle">ABOUT US</p>

        <h2>
            More Than Coffee,<br>
            <span>It's an Experience.</span>
        </h2>

        <p>
            Secla Coffee hadir untuk memberikan pengalaman
            menikmati kopi dengan rasa berkualitas,
            suasana nyaman, dan pelayanan terbaik.
        </p>

    </div>

    <div class="about-decoration">🌿 ☕</div>

</section>


<!-- CONTACT -->
<section class="contact-section" id="contact">

    <p class="subtitle">VISIT US</p>

    <h2>Let's Have a Coffee!</h2>

    <p>
        Nikmati hari yang lebih baik bersama Secla Coffee.
    </p>

    <a href="https://wa.me/628564277873"
       target="_blank"
       class="primary-button">
        Contact Us on WhatsApp
    </a>

</section>


<!-- CART -->
<div class="cart-container">

    <div class="cart-header">
        <h3>Keranjang Belanja</h3>
        <span id="cart-count">0 item</span>
    </div>

    <div id="cart-items">
        <p class="empty-cart">Keranjang masih kosong.</p>
    </div>

    <div class="cart-footer">

        <strong id="cart-total">Total: Rp 0</strong>

        <button id="checkout-button" disabled>
            Pesan via WhatsApp
        </button>

    </div>

</div>


<!-- FOOTER -->
<footer>
    <h3>secla<span>.</span>coffee</h3>

    <p>Good Coffee, Good Mood.</p>

    <p>© 2026 Secla Coffee. All Rights Reserved.</p>
</footer>

<script src="script.js"></script>

</body>
</html>
