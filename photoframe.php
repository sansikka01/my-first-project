<?php
session_start();
include "db.php";

// Fetch frames from DB; fall back to static list if table is empty
$frames = [];
$result = mysqli_query($conn, "SELECT * FROM frames ORDER BY id ASC");
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $frames[] = $row;
    }
}

// Static fallback data
if (empty($frames)) {
    $frames = [
        ['id'=>1, 'name'=>'Leopard Frame',   'price'=>2199, 'image'=>'leopard.jpg'],
        ['id'=>2, 'name'=>'Elephant Frame',  'price'=>2499, 'image'=>'elephant.jpg'],
        ['id'=>3, 'name'=>'Lion Frame',      'price'=>2299, 'image'=>'lion.jpg'],
        ['id'=>4, 'name'=>'Waterfall Frame', 'price'=>1999, 'image'=>'waterfall.jpg'],
        ['id'=>5, 'name'=>'Zebra Frame',     'price'=>1599, 'image'=>'zebra.jpg'],
        ['id'=>6, 'name'=>'Parrot Frame',    'price'=>1599, 'image'=>'parrot.jpg'],
        ['id'=>7, 'name'=>'Peacock Frame',   'price'=>1599, 'image'=>'peacock.jpg'],
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Photo Frame Gallery - Natural Flowers & Photo Frames</title>
<link rel="stylesheet" href="photoframe.css">
</head>
<body>

<header>
    <h1>📷 PHOTO FRAME</h1>
    <h2>GALLERY</h2>
    <p>Nature in Frames, Memories Forever</p>
</header>

<!-- Breadcrumb nav -->
<div class="breadcrumb">
    <a href="home.php">Home</a> &rsaquo;
    <span>Photo Frame Gallery</span>
</div>

<div class="gallery">
    <?php foreach ($frames as $f): ?>
    <div class="card">
        <img src="images/<?php echo htmlspecialchars($f['image']); ?>"
             alt="<?php echo htmlspecialchars($f['name']); ?>">
        <h3><?php echo htmlspecialchars($f['name']); ?></h3>
        <h4>₹<?php echo number_format($f['price']); ?></h4>
        <div class="card-actions">
            <a href="framedetails.php?id=<?php echo (int)$f['id']; ?>">View Details</a>
            <a href="order.php?product=<?php echo urlencode($f['name']); ?>&price=<?php echo (int)$f['price']; ?>&type=frame" class="order-link">Order Now</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Footer -->
<footer class="site-footer">
    <p>© 2024 Natural Flowers &amp; Photo Frames &nbsp;|&nbsp;
       <a href="home.php">Home</a> &nbsp;|&nbsp;
       <a href="flower.php">Flowers</a> &nbsp;|&nbsp;
       <a href="contact.php">Contact</a>
    </p>
</footer>

</body>
</html>
