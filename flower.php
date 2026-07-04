<?php
session_start();
include "db.php";

// Fetch flowers from DB; fall back to static list if table is empty
$flowers = [];
$result = mysqli_query($conn, "SELECT * FROM flowers ORDER BY id ASC");
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $flowers[] = $row;
    }
}

// Static fallback data (used when DB has no rows yet)
if (empty($flowers)) {
    $flowers = [
        ['id'=>1,  'name'=>'Red Rose Bouquet',    'price'=>899,  'image'=>'rose.jpg'],
        ['id'=>2,  'name'=>'Pink Lily Bouquet',   'price'=>999,  'image'=>'pinklily.jpg'],
        ['id'=>3,  'name'=>'Sunflower Bouquet',   'price'=>799,  'image'=>'sunflower.jpg'],
        ['id'=>4,  'name'=>'White Lily Bouquet',  'price'=>999,  'image'=>'lily.jpg'],
        ['id'=>5,  'name'=>'Mixed Rose Bouquet',  'price'=>1199, 'image'=>'mixeds.jpg'],
        ['id'=>6,  'name'=>'Carnation Basket',    'price'=>749,  'image'=>'carnation.jpg'],
        ['id'=>7,  'name'=>'Lotus Bouquet',       'price'=>849,  'image'=>'lotus.jpg'],
        ['id'=>8,  'name'=>'Gerbera Bouquet',     'price'=>899,  'image'=>'gerbera.jpg'],
        ['id'=>9,  'name'=>'Jasmine Bouquet',     'price'=>500,  'image'=>'jasmine.jpg'],
        ['id'=>10, 'name'=>'White Rose Bouquet',  'price'=>850,  'image'=>'whiterose.jpg'],
        ['id'=>11, 'name'=>'Hot Pink Rose Bouquet','price'=>800, 'image'=>'pinkrose.jpg'],
        ['id'=>12, 'name'=>'Anthurium Bouquet',   'price'=>900,  'image'=>'anthurium.jpg'],
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Flower Gallery - Natural Flowers & Photo Frames</title>
<link rel="stylesheet" href="flowers.css">
</head>
<body>

<header>
    <h1>🌸 Natural Flowers Gallery</h1>
    <p>Fresh Flowers, Natural Beauty</p>
</header>

<!-- Breadcrumb nav -->
<div class="breadcrumb">
    <a href="home.php">Home</a> &rsaquo;
    <span>Flower Gallery</span>
</div>

<h2>Our Flower Collection</h2>

<div class="gallery">
    <?php foreach ($flowers as $f): ?>
    <div class="card">
        <img src="images/<?php echo htmlspecialchars($f['image']); ?>"
             alt="<?php echo htmlspecialchars($f['name']); ?>">
        <h3><?php echo htmlspecialchars($f['name']); ?></h3>
        <p>₹<?php echo number_format($f['price']); ?></p>
        <div class="card-actions">
            <button onclick="location.href='details.php?id=<?php echo (int)$f['id']; ?>'">
                View Details
            </button>
            <button class="order-btn" onclick="location.href='order.php?product=<?php echo urlencode($f['name']); ?>&price=<?php echo (int)$f['price']; ?>&type=flower'">
                Order Now
            </button>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Footer -->
<footer class="site-footer">
    <p>© 2024 Natural Flowers &amp; Photo Frames &nbsp;|&nbsp;
       <a href="home.php">Home</a> &nbsp;|&nbsp;
       <a href="photoframe.php">Photo Frames</a> &nbsp;|&nbsp;
       <a href="contact.php">Contact</a>
    </p>
</footer>

</body>
</html>
