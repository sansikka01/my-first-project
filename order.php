<?php
session_start();
include "db.php";

$success = false;
$error   = '';

// Pre-fill product from query string (coming from detail pages)
$prefill_product = isset($_GET['product']) ? htmlspecialchars($_GET['product']) : '';
$prefill_price   = isset($_GET['price'])   ? (int)$_GET['price']               : '';
$prefill_type    = isset($_GET['type'])    ? htmlspecialchars($_GET['type'])    : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $name    = trim($_POST['name']);
    $phone   = trim($_POST['phone']);
    $email   = trim($_POST['email']);
    $address = trim($_POST['address']);
    $city    = trim($_POST['city']);
    $product = trim($_POST['product']);
    $payment = $_POST['payment'];

    if (empty($name) || empty($phone) || empty($email) || empty($address) || empty($city)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = 'Please enter a valid 10-digit phone number.';
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO customer (name, phone, email, address, city, payment)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssssss", $name, $phone, $email, $address, $city, $payment);

        if (mysqli_stmt_execute($stmt)) {
            $success = true;
        } else {
            $error = 'Failed to place order. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Place Order - Natural Flowers & Photo Frames</title>
<link rel="stylesheet" href="order.css">
</head>
<body>

<div class="header">
    🛒 Place Your Order
</div>

<div class="breadcrumb">
    <a href="home.php">Home</a> &rsaquo;
    <?php if ($prefill_type === 'flower'): ?>
        <a href="flower.php">Flower Gallery</a> &rsaquo;
    <?php elseif ($prefill_type === 'frame'): ?>
        <a href="photoframe.php">Photo Frame Gallery</a> &rsaquo;
    <?php endif; ?>
    <span>Place Order</span>
</div>

<?php if ($success): ?>
<div class="success-box">
    <div class="success-icon">✅</div>
    <h2>Order Placed Successfully!</h2>
    <p>Thank you for your order. We will contact you shortly to confirm delivery.</p>
    <div class="success-actions">
        <a href="home.php">🏠 Back to Home</a>
        <a href="<?php echo $prefill_type === 'frame' ? 'photoframe.php' : 'flower.php'; ?>">🛍 Continue Shopping</a>
    </div>
</div>
<?php else: ?>

<div class="container">

    <!-- Left: Order Form -->
    <div class="box left">
        <h2>Delivery Details</h2>

        <?php if ($error): ?>
            <p class="msg-error">⚠ <?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text"  name="name"    placeholder="Full Name *"         required
                   value="<?php echo isset($_POST['name'])  ? htmlspecialchars($_POST['name'])  : (isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : ''); ?>">

            <input type="text"  name="phone"   placeholder="Phone Number (10 digits) *" required
                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">

            <input type="email" name="email"   placeholder="Email Address *"     required
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : (isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''); ?>">

            <textarea name="address" placeholder="Full Address *" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>

            <input type="text"  name="city"    placeholder="City *"              required
                   value="<?php echo isset($_POST['city'])  ? htmlspecialchars($_POST['city'])  : ''; ?>">

            <input type="text"  name="product" placeholder="Product / Item"
                   value="<?php echo isset($_POST['product']) ? htmlspecialchars($_POST['product']) : $prefill_product; ?>">

            <div class="payment">
                <h3>Payment Method</h3>
                <label>
                    <input type="radio" name="payment" value="Cash On Delivery"
                        <?php echo (!isset($_POST['payment']) || $_POST['payment'] === 'Cash On Delivery') ? 'checked' : ''; ?>>
                    💵 Cash On Delivery
                </label>
                <br><br>
                <label>
                    <input type="radio" name="payment" value="Online Payment"
                        <?php echo (isset($_POST['payment']) && $_POST['payment'] === 'Online Payment') ? 'checked' : ''; ?>>
                    💳 Online Payment
                </label>
            </div>

            <button type="submit" name="place_order">✅ PLACE ORDER</button>
        </form>
    </div>

    <!-- Right: Order Summary -->
    <div class="box right">
        <h2>Order Summary</h2>

        <?php if ($prefill_product): ?>
        <div class="product">
            <div>
                <h3><?php echo htmlspecialchars($prefill_product); ?></h3>
                <p><?php echo $prefill_type === 'frame' ? '🖼 Photo Frame' : '🌸 Fresh Flowers'; ?></p>
                <?php if ($prefill_price): ?>
                    <div class="price">₹<?php echo number_format($prefill_price); ?></div>
                <?php endif; ?>
            </div>
        </div>
        <hr style="margin:15px 0; border-color:#eee;">
        <?php if ($prefill_price): ?>
        <p style="display:flex;justify-content:space-between;font-size:16px;"><span>Subtotal</span><span>₹<?php echo number_format($prefill_price); ?></span></p>
        <p style="display:flex;justify-content:space-between;font-size:14px;color:#888;margin:8px 0;"><span>Delivery</span><span>Free</span></p>
        <hr style="margin:10px 0; border-color:#eee;">
        <p style="display:flex;justify-content:space-between;font-size:18px;font-weight:bold;color:green;"><span>Total</span><span>₹<?php echo number_format($prefill_price); ?></span></p>
        <?php endif; ?>
        <?php else: ?>
        <p style="color:#888;font-size:15px;">Add products to your cart from the <a href="flower.php" style="color:green;">Flower Gallery</a> or <a href="photoframe.php" style="color:green;">Photo Frame Gallery</a>.</p>
        <?php endif; ?>

        <div style="margin-top:25px; background:#eef8e8; padding:15px; border-radius:10px; font-size:14px; line-height:2;">
            <p>🚚 <b>Delivery:</b> Same day / 2–3 days</p>
            <p>📦 <b>Packaging:</b> Safe &amp; secure</p>
            <p>🔄 <b>Returns:</b> Easy 7-day return</p>
            <p>☎ <b>Support:</b> 24/7 available</p>
        </div>
    </div>

</div>

<?php endif; ?>

<!-- Footer -->
<footer class="site-footer">
    <p>© 2024 Natural Flowers &amp; Photo Frames &nbsp;|&nbsp;
       <a href="home.php">Home</a> &nbsp;|&nbsp;
       <a href="flower.php">Flowers</a> &nbsp;|&nbsp;
       <a href="photoframe.php">Photo Frames</a>
    </p>
</footer>

</body>
</html>
