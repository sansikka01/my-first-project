<?php
session_start();
include "db.php";

// Static flower data (mirrors flower.php fallback)
$all_flowers = [
    1  => ['name'=>'Red Rose Bouquet',     'price'=>899,  'image'=>'rose.jpg',      'type'=>'Red Roses',    'size'=>'40–45 cm'],
    2  => ['name'=>'Pink Lily Bouquet',    'price'=>999,  'image'=>'pinklily.jpg',  'type'=>'Pink Lily',    'size'=>'50–55 cm'],
    3  => ['name'=>'Sunflower Bouquet',    'price'=>799,  'image'=>'sunflower.jpg', 'type'=>'Sunflower',    'size'=>'45–50 cm'],
    4  => ['name'=>'White Lily Bouquet',   'price'=>999,  'image'=>'lily.jpg',      'type'=>'White Lily',   'size'=>'50–55 cm'],
    5  => ['name'=>'Mixed Rose Bouquet',   'price'=>1199, 'image'=>'mixeds.jpg',    'type'=>'Mixed Roses',  'size'=>'40–45 cm'],
    6  => ['name'=>'Carnation Basket',     'price'=>749,  'image'=>'carnation.jpg', 'type'=>'Carnations',   'size'=>'35–40 cm'],
    7  => ['name'=>'Lotus Bouquet',        'price'=>849,  'image'=>'lotus.jpg',     'type'=>'Lotus',        'size'=>'30–35 cm'],
    8  => ['name'=>'Gerbera Bouquet',      'price'=>899,  'image'=>'gerbera.jpg',   'type'=>'Gerbera',      'size'=>'40–45 cm'],
    9  => ['name'=>'Jasmine Bouquet',      'price'=>500,  'image'=>'jasmine.jpg',   'type'=>'Jasmine',      'size'=>'25–30 cm'],
    10 => ['name'=>'White Rose Bouquet',   'price'=>850,  'image'=>'whiterose.jpg', 'type'=>'White Roses',  'size'=>'40–45 cm'],
    11 => ['name'=>'Hot Pink Rose Bouquet','price'=>800,  'image'=>'pinkrose.jpg',  'type'=>'Pink Roses',   'size'=>'40–45 cm'],
    12 => ['name'=>'Anthurium Bouquet',    'price'=>900,  'image'=>'anthurium.jpg', 'type'=>'Anthurium',    'size'=>'35–40 cm'],
];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$flower = null;

// Try DB first
if ($id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM flowers WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $flower = [
            'name'  => $row['name'],
            'price' => $row['price'],
            'image' => $row['image'],
            'type'  => $row['name'],
            'size'  => '40–45 cm',
        ];
    }
}

// Fall back to static data
if (!$flower && isset($all_flowers[$id])) {
    $flower = $all_flowers[$id];
}

// Invalid ID
if (!$flower) {
    header("Location: flower.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo htmlspecialchars($flower['name']); ?> - Natural Flowers</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }

body { background:#f8fff5; }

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
    max-width: 900px;
    margin: 30px auto;
    background: white;
    border-radius: 20px;
    box-shadow: 0 4px 20px #ddd;
    overflow: hidden;
}

.product-layout {
    display: flex;
    gap: 0;
}

.product-img {
    width: 45%;
    object-fit: cover;
    min-height: 400px;
}

.product-info {
    width: 55%;
    padding: 35px;
}

.product-info h1 {
    color: #174d16;
    font-size: 30px;
    margin-bottom: 12px;
}

.price {
    font-size: 32px;
    color: #27a527;
    font-weight: bold;
    margin-bottom: 18px;
}

.product-info p {
    font-size: 16px;
    color: #555;
    line-height: 1.7;
    margin-bottom: 20px;
}

.info-box {
    background: #f1f8ed;
    padding: 18px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    font-size: 15px;
    line-height: 2;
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
}

.btn-order:hover { background: #0b3509; }

.btn-back {
    display: inline-block;
    margin: 20px 35px;
    color: #174d16;
    text-decoration: none;
    font-size: 15px;
}

.btn-back:hover { text-decoration: underline; }

/* Suggestions */
.suggestions {
    max-width: 900px;
    margin: 30px auto 50px;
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

.sug-card img {
    width: 100%;
    height: 130px;
    object-fit: cover;
}

.sug-card p { font-size: 13px; padding: 8px 6px 4px; font-weight: bold; }
.sug-card span { font-size: 13px; color: green; font-weight: bold; }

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
    🌸 Natural Flowers
    <div>
        <a href="flower.php">← Flower Gallery</a> &nbsp;|&nbsp;
        <a href="home.php">Home</a>
    </div>
</div>

<div class="breadcrumb">
    <a href="home.php">Home</a> &rsaquo;
    <a href="flower.php">Flower Gallery</a> &rsaquo;
    <span><?php echo htmlspecialchars($flower['name']); ?></span>
</div>

<div class="container">
    <div class="product-layout">
        <img class="product-img"
             src="images/<?php echo htmlspecialchars($flower['image']); ?>"
             alt="<?php echo htmlspecialchars($flower['name']); ?>">

        <div class="product-info">
            <h1><?php echo htmlspecialchars($flower['name']); ?></h1>

            <div class="price">₹<?php echo number_format($flower['price']); ?></div>

            <p>A beautiful fresh bouquet with natural flowers. Perfect for birthdays, anniversaries, and all special moments.</p>

            <div class="info-box">
                <p>🌹 Flower Type : <?php echo htmlspecialchars($flower['type']); ?></p>
                <p>💐 Arrangement : Bouquet</p>
                <p>📏 Size : <?php echo htmlspecialchars($flower['size']); ?></p>
                <p>📦 Availability : In Stock</p>
                <p>🚚 Delivery : Same Day Delivery</p>
            </div>

            <a class="btn-order"
               href="order.php?product=<?php echo urlencode($flower['name']); ?>&price=<?php echo (int)$flower['price']; ?>&type=flower">
                🛒 Order Now
            </a>
        </div>
    </div>
</div>

<a class="btn-back" href="flower.php">← Back to Flower Gallery</a>

<!-- Suggestions -->
<div class="suggestions">
    <h2>You May Also Like</h2>
    <div class="sug-grid">
        <?php
        $shown = 0;
        foreach ($all_flowers as $sid => $sf):
            if ($sid === $id || $shown >= 4) continue;
            $shown++;
        ?>
        <a class="sug-card" href="details.php?id=<?php echo $sid; ?>">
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
