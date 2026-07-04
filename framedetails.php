<?php
session_start();
include "db.php";

// Static frame data (mirrors photoframe.php fallback)
$all_frames = [
    1 => ['name'=>'Leopard Frame',   'price'=>2199, 'image'=>'leopard.jpg',   'category'=>'Wildlife Frame',  'size'=>'12 x 16 Inch'],
    2 => ['name'=>'Elephant Frame',  'price'=>2499, 'image'=>'elephant.jpg',  'category'=>'Wildlife Frame',  'size'=>'14 x 18 Inch'],
    3 => ['name'=>'Lion Frame',      'price'=>2299, 'image'=>'lion.jpg',       'category'=>'Wildlife Frame',  'size'=>'12 x 16 Inch'],
    4 => ['name'=>'Waterfall Frame', 'price'=>1999, 'image'=>'waterfall.jpg', 'category'=>'Nature Frame',    'size'=>'10 x 14 Inch'],
    5 => ['name'=>'Zebra Frame',     'price'=>1599, 'image'=>'zebra.jpg',     'category'=>'Wildlife Frame',  'size'=>'10 x 12 Inch'],
    6 => ['name'=>'Parrot Frame',    'price'=>1599, 'image'=>'parrot.jpg',    'category'=>'Bird Frame',      'size'=>'10 x 12 Inch'],
    7 => ['name'=>'Peacock Frame',   'price'=>1599, 'image'=>'peacock.jpg',   'category'=>'Bird Frame',      'size'=>'10 x 12 Inch'],
];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$frame = null;

// Try DB first
if ($id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM frames WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $frame = [
            'name'     => $row['name'],
            'price'    => $row['price'],
            'image'    => $row['image'],
            'category' => $row['name'],
            'size'     => '12 x 16 Inch',
        ];
    }
}

// Fall back to static data
if (!$frame && isset($all_frames[$id])) {
    $frame = $all_frames[$id];
}

// Invalid ID
if (!$frame) {
    header("Location: photoframe.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo htmlspecialchars($frame['name']); ?> - Photo Frame Gallery</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }

body { background:#f7fff3; }

.top-bar {
    background: #174d16;
    color: white;
    padding: 18px 40px;
    font-size: 22px;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.top-bar a { color: #aee5a0; text-decoration: none; font-size: 15px; }
.top-bar a:hover { color: white; }

.breadcrumb {
    padding: 12px 40px;
    font-size: 14px;
    color: #666;
    background: white;
    border-bottom: 1px solid #eee;
}

.breadcrumb a { color: #174d16; text-decoration: none; }
.breadcrumb a:hover { text-decoration: underline; }

.container {
    max-width: 950px;
    margin: 30px auto;
    background: white;
    border-radius: 20px;
    box-shadow: 0 4px 20px #ccc;
    overflow: hidden;
}

.product-layout {
    display: flex;
}

.product-img {
    width: 48%;
    object-fit: cover;
    min-height: 420px;
}

.product-info {
    width: 52%;
    padding: 40px;
}

.product-info h1 {
    color: #174d16;
    font-size: 34px;
    margin-bottom: 12px;
}

.price {
    font-size: 32px;
    color: green;
    font-weight: bold;
    margin-bottom: 18px;
}

.product-info > p {
    font-size: 16px;
    color: #555;
    line-height: 1.7;
    margin-bottom: 22px;
}

.info-box {
    background: #eef8e8;
    padding: 18px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    font-size: 15px;
    line-height: 2.1;
    color: #333;
}

.btn-order {
    display: block;
    width: 100%;
    padding: 15px;
    background: #174d16;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    transition: background 0.2s;
    margin-bottom: 12px;
}

.btn-order:hover { background: #0b3509; }

.btn-back {
    display: block;
    text-align: center;
    color: #174d16;
    text-decoration: none;
    font-size: 15px;
    padding: 10px;
    border: 1px solid #174d16;
    border-radius: 10px;
    transition: background 0.2s, color 0.2s;
}

.btn-back:hover { background: #174d16; color: white; }

.back-link {
    display: inline-block;
    margin: 20px 35px;
    color: #174d16;
    text-decoration: none;
    font-size: 15px;
}

.back-link:hover { text-decoration: underline; }

/* Suggestions */
.suggestions {
    max-width: 950px;
    margin: 10px auto 50px;
    padding: 0 10px;
}

.suggestions h2 {
    color: #174d16;
    font-size: 22px;
    margin-bottom: 18px;
    text-align: center;
}

.sug-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}

.sug-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 3px 12px #ddd;
    text-align: center;
    padding-bottom: 12px;
    text-decoration: none;
    color: inherit;
    transition: transform 0.2s;
}

.sug-card:hover { transform: translateY(-4px); }

.sug-card img { width:100%; height:130px; object-fit:cover; }
.sug-card p   { font-size:13px; padding:8px 6px 4px; font-weight:bold; }
.sug-card span { font-size:13px; color:green; font-weight:bold; }

@media (max-width: 768px) {
    .product-layout { flex-direction: column; }
    .product-img, .product-info { width: 100%; }
    .product-img { min-height: 260px; }
    .sug-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>
</head>
<body>

<div class="top-bar">
    📷 Photo Frame Gallery
    <div>
        <a href="photoframe.php">← Frame Gallery</a> &nbsp;|&nbsp;
        <a href="home.php">Home</a>
    </div>
</div>

<div class="breadcrumb">
    <a href="home.php">Home</a> &rsaquo;
    <a href="photoframe.php">Photo Frame Gallery</a> &rsaquo;
    <span><?php echo htmlspecialchars($frame['name']); ?></span>
</div>

<div class="container">
    <div class="product-layout">
        <img class="product-img"
             src="images/<?php echo htmlspecialchars($frame['image']); ?>"
             alt="<?php echo htmlspecialchars($frame['name']); ?>">

        <div class="product-info">
            <h1><?php echo htmlspecialchars($frame['name']); ?></h1>

            <div class="price">₹<?php echo number_format($frame['price']); ?></div>

            <p>Beautiful handcrafted wooden photo frame with premium wildlife and nature design. Perfect for home decoration and gifting.</p>

            <div class="info-box">
                <p>🌿 Category : <?php echo htmlspecialchars($frame['category']); ?></p>
                <p>🪵 Material : Premium Wood</p>
                <p>📏 Size : <?php echo htmlspecialchars($frame['size']); ?></p>
                <p>📦 Availability : In Stock</p>
                <p>🚚 Delivery : 2–3 Business Days</p>
                <p>🎁 Gift Wrapping : Available</p>
            </div>

            <a class="btn-order"
               href="order.php?product=<?php echo urlencode($frame['name']); ?>&price=<?php echo (int)$frame['price']; ?>&type=frame">
                🛒 Order Now
            </a>

            <a class="btn-back" href="photoframe.php">← Back to Gallery</a>
        </div>
    </div>
</div>

<a class="back-link" href="photoframe.php">← Back to Photo Frame Gallery</a>

<!-- Suggestions -->
<div class="suggestions">
    <h2>You May Also Like</h2>
    <div class="sug-grid">
        <?php
        $shown = 0;
        foreach ($all_frames as $sid => $sf):
            if ($sid === $id || $shown >= 4) continue;
            $shown++;
        ?>
        <a class="sug-card" href="framedetails.php?id=<?php echo $sid; ?>">
            <img src="images/<?php echo htmlspecialchars($sf['image']); ?>"
                 alt="<?php echo htmlspecialchars($sf['name']); ?>">
            <p><?php echo htmlspecialchars($sf['name']); ?></p>
            <span>₹<?php echo number_format($sf['price']); ?></span>
        </a>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
