<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<title>Natural Flowers & Photo Frames</title>
<link rel="stylesheet" href="home.css">
</head>
<body>

<!-- Navbar -->
<header>
    <div class="logo">🌸 <b>Natural Flowers & Photo Frames</b></div>
    <nav>
        <a href="home.php">Home</a>
        <a href="about.php">About</a>
        <a href="flower.php">Flower Gallery</a>
        <a href="photoframe.php">Photo Frame Gallery</a>
        <a href="order.php">Order</a>
        <a href="contact.php">Contact</a>
        <?php if (isset($_SESSION['user'])): ?>
            <a href="logout.php" class="btn">Logout (<?php echo htmlspecialchars($_SESSION['user']); ?>)</a>
        <?php else: ?>
            <a href="index.php" class="btn">Login</a>
        <?php endif; ?>
    </nav>
</header>

<!-- Hero -->
<section class="hero">
    <div class="text">
        <h3>Fresh Flowers, Beautiful Moments</h3>
        <h1>Make Every Occasion<br>Extra Special</h1>
        <p>We create stunning flower arrangements and wildlife photo frames to make your memories unforgettable.</p>
        <a href="order.php" class="order">🌸 PLACE ORDER</a>
    </div>
    <div class="image">
        <img src="images/home1.jpg" alt="Natural Flowers">
    </div>
</section>

<!-- Features -->
<section class="features">
    <div>🌸<h3>Fresh Flowers</h3><p>Handpicked &amp; Beautiful</p></div>
    <div>🚚<h3>Fast Delivery</h3><p>On Time Every Time</p></div>
    <div>💗<h3>Best Quality</h3><p>100% Satisfaction Guaranteed</p></div>
    <div>🖼️<h3>Photo Frames</h3><p>Stylish Collections</p></div>
    <div>☎️<h3>24/7 Support</h3><p>We Are Here For You</p></div>
</section>

<!-- Specialties -->
<section class="special">
    <h1>Our Specialties</h1>
    <p>Flowers and photo frames for all your special moments.</p>
</section>

<!-- Product Highlights -->
<section class="highlights">
    <h2>Popular Flowers</h2>
    <div class="highlight-grid">
        <div class="hcard">
            <img src="images/rose.jpg" alt="Red Rose Bouquet">
            <h3>Red Rose Bouquet</h3>
            <p>₹899</p>
            <a href="flower.php">Shop Now</a>
        </div>
        <div class="hcard">
            <img src="images/sunflower.jpg" alt="Sunflower Bouquet">
            <h3>Sunflower Bouquet</h3>
            <p>₹799</p>
            <a href="flower.php">Shop Now</a>
        </div>
        <div class="hcard">
            <img src="images/lotus.jpg" alt="Lotus Bouquet">
            <h3>Lotus Bouquet</h3>
            <p>₹849</p>
            <a href="flower.php">Shop Now</a>
        </div>
        <div class="hcard">
            <img src="images/lily.jpg" alt="White Lily Bouquet">
            <h3>White Lily Bouquet</h3>
            <p>₹999</p>
            <a href="flower.php">Shop Now</a>
        </div>
    </div>

    <h2 style="margin-top:50px;">Popular Photo Frames</h2>
    <div class="highlight-grid">
        <div class="hcard">
            <img src="images/leopard.jpg" alt="Leopard Frame">
            <h3>Leopard Frame</h3>
            <p>₹2199</p>
            <a href="photoframe.php">Shop Now</a>
        </div>
        <div class="hcard">
            <img src="images/peacock.jpg" alt="Peacock Frame">
            <h3>Peacock Frame</h3>
            <p>₹1599</p>
            <a href="photoframe.php">Shop Now</a>
        </div>
        <div class="hcard">
            <img src="images/lion.jpg" alt="Lion Frame">
            <h3>Lion Frame</h3>
            <p>₹2299</p>
            <a href="photoframe.php">Shop Now</a>
        </div>
        <div class="hcard">
            <img src="images/elephant.jpg" alt="Elephant Frame">
            <h3>Elephant Frame</h3>
            <p>₹2499</p>
            <a href="photoframe.php">Shop Now</a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer">
    <p>© 2024 Natural Flowers &amp; Photo Frames. All rights reserved.</p>
    <p>
        <a href="home.php">Home</a> |
        <a href="flower.php">Flowers</a> |
        <a href="photoframe.php">Photo Frames</a> |
        <a href="about.php">About</a> |
        <a href="contact.php">Contact</a>
    </p>
</footer>

</body>
</html>
