<?php
// setup.php — Run this ONCE to create all tables
// Visit: http://localhost/sansikka/setup.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$pass = "";

// Step 1: Connect without DB
$conn = mysqli_connect($host, $user, $pass);
$steps = [];

if (!$conn) {
    die("<div style='font-family:Arial;padding:30px;background:#fff0f0;border:2px solid red;border-radius:10px;margin:30px'>
        <h2>❌ MySQL Connection Failed</h2>
        <p><b>Error:</b> " . mysqli_connect_error() . "</p>
        <p>➡ Make sure XAMPP <b>MySQL</b> is running (green in XAMPP Control Panel)</p>
        </div>");
}
$steps[] = "✅ MySQL connected";

// Step 2: Create DB
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS natural_flower CHARACTER SET utf8mb4");
mysqli_select_db($conn, "natural_flower");
$steps[] = "✅ Database <b>natural_flower</b> ready";

// Step 3: users table
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$steps[] = "✅ Table <b>users</b> ready";

// Step 4: Admin user (password = admin123)
$admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
$safe_pass  = mysqli_real_escape_string($conn, $admin_pass);
mysqli_query($conn,
    "INSERT INTO users (username, email, password, role)
     VALUES ('admin','admin@naturalflowers.in','$safe_pass','admin')
     ON DUPLICATE KEY UPDATE username=username"
);
$steps[] = "✅ Admin account ready → <code>admin</code> / <code>admin123</code>";

// Step 5: flowers table
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS flowers (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(150)  NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(200)  NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$steps[] = "✅ Table <b>flowers</b> ready";

// Step 6: Sample flowers
$fc = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM flowers"))['c'];
if ($fc == 0) {
    mysqli_query($conn,"INSERT INTO flowers(name,price,image) VALUES
        ('Red Rose Bouquet',899,'rose.jpg'),
        ('Pink Lily Bouquet',999,'pinklily.jpg'),
        ('Sunflower Bouquet',799,'sunflower.jpg'),
        ('White Lily Bouquet',999,'lily.jpg'),
        ('Mixed Rose Bouquet',1199,'mixeds.jpg'),
        ('Carnation Basket',749,'carnation.jpg'),
        ('Lotus Bouquet',849,'lotus.jpg'),
        ('Gerbera Bouquet',899,'gerbera.jpg'),
        ('Jasmine Bouquet',500,'jasmine.jpg'),
        ('White Rose Bouquet',850,'whiterose.jpg'),
        ('Hot Pink Rose Bouquet',800,'pinkrose.jpg'),
        ('Anthurium Bouquet',900,'anthurium.jpg')");
    $steps[] = "✅ Sample flowers inserted (12 rows)";
} else {
    $steps[] = "ℹ️ Flowers already exist ($fc rows) — skipped";
}

// Step 7: frames table
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS frames (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(150)  NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(200)  NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$steps[] = "✅ Table <b>frames</b> ready";

// Step 8: Sample frames
$frc = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM frames"))['c'];
if ($frc == 0) {
    mysqli_query($conn,"INSERT INTO frames(name,price,image) VALUES
        ('Leopard Frame',2199,'leopard.jpg'),
        ('Elephant Frame',2499,'elephant.jpg'),
        ('Lion Frame',2299,'lion.jpg'),
        ('Waterfall Frame',1999,'waterfall.jpg'),
        ('Zebra Frame',1599,'zebra.jpg'),
        ('Parrot Frame',1599,'parrot.jpg'),
        ('Peacock Frame',1599,'peacock.jpg')");
    $steps[] = "✅ Sample frames inserted (7 rows)";
} else {
    $steps[] = "ℹ️ Frames already exist ($frc rows) — skipped";
}

// Step 9: customer (orders) table
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS customer (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(150) NOT NULL,
    phone      VARCHAR(20)  NOT NULL,
    email      VARCHAR(150) NOT NULL,
    address    TEXT         NOT NULL,
    city       VARCHAR(100) NOT NULL,
    payment    VARCHAR(50)  NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$steps[] = "✅ Table <b>customer</b> (orders) ready";

// Step 10: contact_messages table
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS contact_messages (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(150) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    subject    VARCHAR(255) NOT NULL,
    message    TEXT         NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$steps[] = "✅ Table <b>contact_messages</b> ready";

// Verify all tables exist
$tables_needed = ['users','flowers','frames','customer','contact_messages'];
$tables_ok = [];
$res = mysqli_query($conn, "SHOW TABLES");
while ($r = mysqli_fetch_row($res)) $tables_ok[] = $r[0];
$missing = array_diff($tables_needed, $tables_ok);

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Setup — Natural Flowers</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',Arial,sans-serif; }
body { background:#0b2e18; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; }
.card { background:white; border-radius:20px; padding:44px 50px; max-width:560px; width:100%; box-shadow:0 20px 60px rgba(0,0,0,0.4); }
.logo { text-align:center; margin-bottom:28px; }
.logo-circle { width:70px; height:70px; background:linear-gradient(135deg,#ff6b9d,#c44569); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:30px; margin-bottom:10px; box-shadow:0 6px 20px rgba(196,69,105,0.4); }
.logo h2 { font-size:19px; color:#1a1a2e; font-weight:700; }
.logo p  { font-size:12px; color:#999; margin-top:3px; }
h1 { font-size:20px; color:#1a1a2e; margin-bottom:20px; padding-bottom:12px; border-bottom:2px solid #f0f0f0; }
.step { padding:9px 14px; border-radius:8px; font-size:14px; margin-bottom:6px; line-height:1.5; }
.step.ok  { background:#f0fff4; color:#1b5e20; }
.step.inf { background:#f5f5f5; color:#666; }
.step.err { background:#fff0f0; color:#c0392b; }
code { background:#e8f5e9; padding:2px 7px; border-radius:5px; font-size:13px; }
.cred { background:#fffde7; border:1px solid #ffe082; border-radius:12px; padding:18px 20px; margin:20px 0; font-size:14px; line-height:2.2; }
.cred strong { color:#333; }
.banner { text-align:center; padding:16px; border-radius:12px; font-size:16px; font-weight:700; margin:18px 0; }
.banner.ok  { background:#e8f5e9; color:#1b5e20; }
.banner.err { background:#fff0f0; color:#c0392b; }
.btns { display:flex; gap:12px; flex-wrap:wrap; }
.btn { flex:1; display:block; padding:13px; border-radius:12px; text-decoration:none; font-size:15px; font-weight:700; text-align:center; transition:opacity 0.2s; min-width:130px; }
.btn:hover { opacity:0.85; }
.btn-pink  { background:linear-gradient(135deg,#ff6b9d,#c44569); color:white; }
.btn-green { background:linear-gradient(135deg,#2ecc71,#1a8a4a); color:white; }
.btn-dark  { border:2px solid #1a1a2e; color:#1a1a2e; }
.warn { margin-top:18px; padding:11px 16px; background:#fff3e0; border:1px solid #ffcc80; border-radius:10px; font-size:12px; color:#e65100; text-align:center; }
</style>
</head>
<body>
<div class="card">
    <div class="logo">
        <div class="logo-circle">🌸</div>
        <h2>Natural Flowers & Frames</h2>
        <p>Database Setup</p>
    </div>

    <h1>🗄 Setup Results</h1>

    <?php foreach ($steps as $s): ?>
        <div class="step <?php echo strpos($s,'ℹ️')===0?'inf':'ok'; ?>">
            <?php echo $s; ?>
        </div>
    <?php endforeach; ?>

    <?php if (!empty($missing)): ?>
        <?php foreach ($missing as $m): ?>
        <div class="step err">❌ Table <b><?php echo $m; ?></b> is MISSING!</div>
        <?php endforeach; ?>
        <div class="banner err">⚠ Setup incomplete. See errors above.</div>
    <?php else: ?>
        <div class="banner ok">🎉 All tables ready! Setup complete.</div>

        <div class="cred">
            <strong>🔐 Admin Login</strong><br>
            Username &nbsp;: <code>admin</code><br>
            Password &nbsp;: <code>admin123</code><br>
            Goes to &nbsp;&nbsp;: Dashboard<br><br>
            <strong>👤 New Customer</strong><br>
            Register on login page → auto login → Home page
        </div>

        <div class="btns">
            <a href="index.php"      class="btn btn-pink">🌸 Register Page</a>
            <a href="login_page.php" class="btn btn-green">🔑 Sign In Page</a>
            <a href="home.php"       class="btn btn-dark">🏠 Home</a>
        </div>

        <div class="warn">⚠ Delete <b>setup.php</b> after use for security.</div>
    <?php endif; ?>
</div>
</body>
</html>
