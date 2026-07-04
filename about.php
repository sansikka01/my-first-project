<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>About Us - Natural Flowers & Photo Frames</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }
body { background:#fff8f8; }

/* ── Navbar ── */
header {
    height: 80px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 60px;
    background: white;
    box-shadow: 0 2px 8px #eee;
    position: sticky; top:0; z-index:100;
}

.logo { font-size: 20px; color: #28551d; font-weight: bold; }

nav a {
    text-decoration: none; color: #333;
    margin: 0 12px; font-size: 14px;
    transition: color 0.2s;
}

nav a:hover { color: #ef4f86; }

.nav-btn {
    background: #ef4f86; color: white !important;
    padding: 9px 20px; border-radius: 25px;
}

/* ── Hero ── */
.hero {
    background: linear-gradient(135deg, #1b5e20, #388e3c);
    color: white;
    text-align: center;
    padding: 70px 40px;
}

.hero h1 { font-size: 46px; margin-bottom: 14px; }
.hero p  { font-size: 18px; color: #c8f5c0; max-width: 600px; margin: 0 auto; line-height: 1.7; }

/* ── Story ── */
.story {
    max-width: 1000px;
    margin: 60px auto;
    padding: 0 30px;
    display: flex;
    gap: 50px;
    align-items: center;
}

.story img {
    width: 42%;
    border-radius: 20px;
    object-fit: cover;
    max-height: 320px;
}

.story-text h2 { font-size: 30px; color: #1b5e20; margin-bottom: 14px; }
.story-text p  { font-size: 16px; color: #555; line-height: 1.8; margin-bottom: 12px; }

/* ── Values ── */
.values {
    background: #f1f8ed;
    padding: 60px 40px;
    text-align: center;
}

.values h2 { font-size: 30px; color: #1b5e20; margin-bottom: 40px; }

.values-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
    max-width: 950px;
    margin: 0 auto;
}

.value-card {
    background: white;
    padding: 30px 24px;
    border-radius: 16px;
    box-shadow: 0 4px 15px #ddd;
    transition: transform 0.2s;
}

.value-card:hover { transform: translateY(-4px); }

.value-card .icon { font-size: 40px; margin-bottom: 14px; }
.value-card h3    { font-size: 19px; color: #1b5e20; margin-bottom: 10px; }
.value-card p     { font-size: 14px; color: #666; line-height: 1.6; }

/* ── Team ── */
.team {
    max-width: 1000px;
    margin: 60px auto;
    padding: 0 30px;
    text-align: center;
}

.team h2 { font-size: 30px; color: #1b5e20; margin-bottom: 35px; }

.team-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
}

.team-card {
    background: white;
    border-radius: 16px;
    padding: 28px 20px;
    box-shadow: 0 4px 15px #ddd;
}

.team-card .avatar {
    width: 80px; height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1b5e20, #ef4f86);
    display: flex; align-items: center; justify-content: center;
    font-size: 32px; margin: 0 auto 14px;
}

.team-card h3 { font-size: 18px; color: #222; margin-bottom: 5px; }
.team-card p  { font-size: 14px; color: #888; }

/* ── CTA ── */
.cta {
    background: #ef4f86;
    color: white;
    text-align: center;
    padding: 55px 30px;
}

.cta h2 { font-size: 30px; margin-bottom: 14px; }
.cta p  { font-size: 17px; margin-bottom: 28px; color: #ffe0ec; }

.cta a {
    display: inline-block;
    background: white;
    color: #ef4f86;
    padding: 14px 36px;
    border-radius: 30px;
    text-decoration: none;
    font-size: 17px;
    font-weight: bold;
    transition: opacity 0.2s;
}

.cta a:hover { opacity: 0.85; }

/* ── Footer ── */
.site-footer {
    background: #1b5e20; color: #ccc;
    text-align: center; padding: 25px;
    font-size: 14px; line-height: 2;
}

.site-footer a { color: #aee5a0; text-decoration: none; margin: 0 6px; }
.site-footer a:hover { color: white; }

/* ── Responsive ── */
@media (max-width: 768px) {
    .story        { flex-direction: column; }
    .story img    { width: 100%; }
    .values-grid,
    .team-grid    { grid-template-columns: 1fr; }
    header        { padding: 0 20px; }
    .hero h1      { font-size: 32px; }
}
</style>
</head>
<body>

<!-- Navbar -->
<header>
    <div class="logo">🌸 Natural Flowers &amp; Photo Frames</div>
    <nav>
        <a href="home.php">Home</a>
        <a href="about.php">About</a>
        <a href="flower.php">Flowers</a>
        <a href="photoframe.php">Photo Frames</a>
        <a href="order.php">Order</a>
        <a href="contact.php">Contact</a>
        <?php if (isset($_SESSION['user'])): ?>
            <a href="logout.php" class="nav-btn">Logout</a>
        <?php else: ?>
            <a href="index.php" class="nav-btn">Login</a>
        <?php endif; ?>
    </nav>
</header>

<!-- Hero -->
<div class="hero">
    <h1>🌸 About Us</h1>
    <p>We bring the beauty of nature into your home — through fresh flowers and stunning wildlife photo frames.</p>
</div>

<!-- Our Story -->
<div class="story">
    <img src="images/gallery.jpg" alt="Our Story">
    <div class="story-text">
        <h2>Our Story</h2>
        <p>Founded with a deep love for nature, Natural Flowers &amp; Photo Frames started as a small local flower shop with a vision to bring the beauty of the natural world into every home.</p>
        <p>Over the years, we have grown into a full-service online store offering handpicked fresh flower bouquets and premium handcrafted wildlife photo frames — each piece made with care and passion.</p>
        <p>Our mission is simple: to make every moment more beautiful, whether it's a birthday, anniversary, or just a regular Tuesday that needs some colour.</p>
    </div>
</div>

<!-- Our Values -->
<div class="values">
    <h2>What We Stand For</h2>
    <div class="values-grid">
        <div class="value-card">
            <div class="icon">🌿</div>
            <h3>100% Natural</h3>
            <p>Every flower is handpicked fresh from trusted growers. No artificial fillers, ever.</p>
        </div>
        <div class="value-card">
            <div class="icon">🪵</div>
            <h3>Premium Craftsmanship</h3>
            <p>Our photo frames are made from premium wood by skilled artisans who care about every detail.</p>
        </div>
        <div class="value-card">
            <div class="icon">🚚</div>
            <h3>Reliable Delivery</h3>
            <p>We offer same-day flower delivery and quick dispatch on all photo frame orders.</p>
        </div>
        <div class="value-card">
            <div class="icon">💗</div>
            <h3>Customer First</h3>
            <p>Your satisfaction is our priority. Easy returns, 24/7 support, and genuine care.</p>
        </div>
        <div class="value-card">
            <div class="icon">🌍</div>
            <h3>Eco Friendly</h3>
            <p>We use sustainable packaging and work with environmentally responsible suppliers.</p>
        </div>
        <div class="value-card">
            <div class="icon">🎁</div>
            <h3>Perfect for Gifting</h3>
            <p>Beautifully packaged and ready to gift — flowers and frames for every occasion.</p>
        </div>
    </div>
</div>

<!-- Team -->
<div class="team">
    <h2>Meet the Team</h2>
    <div class="team-grid">
        <div class="team-card">
            <div class="avatar">🌸</div>
            <h3>Priya Sharma</h3>
            <p>Founder &amp; Head Florist</p>
        </div>
        <div class="team-card">
            <div class="avatar">🪵</div>
            <h3>Arjun Nair</h3>
            <p>Master Frame Craftsman</p>
        </div>
        <div class="team-card">
            <div class="avatar">🚚</div>
            <h3>Meena Pillai</h3>
            <p>Delivery &amp; Logistics Head</p>
        </div>
    </div>
</div>

<!-- CTA -->
<div class="cta">
    <h2>Ready to brighten someone's day?</h2>
    <p>Browse our collection of fresh flowers and wildlife photo frames.</p>
    <a href="flower.php">🌸 Shop Now</a>
</div>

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
