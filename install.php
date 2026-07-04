<?php
// ================================================================
//  install.php  —  ONE-TIME Database Setup
//  Visit: http://localhost/sansikka/install.php
// ================================================================

// Connect WITHOUT selecting a database first
$conn = mysqli_connect("localhost", "root", "");

if (!$conn) {
    die("<h2 style='color:red;font-family:Arial'>
         ❌ MySQL connection failed: " . mysqli_connect_error() . "
         <br><br>Make sure XAMPP MySQL is running.</h2>");
}

$steps  = [];   // success messages
$errors = [];   // error messages

// ── Helper ──────────────────────────────────────────────────────
function run($conn, $sql, $label, &$steps, &$errors) {
    if (mysqli_query($conn, $sql)) {
        $steps[] = "✅ $label";
    } else {
        $errors[] = "❌ $label — " . mysqli_error($conn);
    }
}

// ════════════════════════════════════════════════════════════════
//  1. DATABASE
// ════════════════════════════════════════════════════════════════
run($conn, "CREATE DATABASE IF NOT EXISTS natural_flower
            CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci",
    "Database <b>natural_flower</b> created", $steps, $errors);

run($conn, "USE natural_flower", "Using database natural_flower", $steps, $errors);

// ════════════════════════════════════════════════════════════════
//  2. USERS TABLE
// ════════════════════════════════════════════════════════════════
run($conn,
    "CREATE TABLE IF NOT EXISTS users (
        id         INT          AUTO_INCREMENT PRIMARY KEY,
        username   VARCHAR(100) NOT NULL,
        email      VARCHAR(150) NOT NULL UNIQUE,
        password   VARCHAR(255) NOT NULL,
        role       ENUM('admin','user') NOT NULL DEFAULT 'user',
        created_at DATETIME     DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "Table <b>users</b>", $steps, $errors);

// Admin account  (password = admin123)
$admin_hash = password_hash('admin123', PASSWORD_DEFAULT);
$admin_hash = mysqli_real_escape_string($conn, $admin_hash);

run($conn,
    "INSERT INTO users (username, email, password, role)
     VALUES ('admin', 'admin@naturalflowers.in', '$admin_hash', 'admin')
     ON DUPLICATE KEY UPDATE username = username",
    "Admin account &nbsp;<code>admin / admin123</code>", $steps, $errors);

// ════════════════════════════════════════════════════════════════
//  3. FLOWERS TABLE
// ════════════════════════════════════════════════════════════════
run($conn,
    "CREATE TABLE IF NOT EXISTS flowers (
        id    INT           AUTO_INCREMENT PRIMARY KEY,
        name  VARCHAR(150)  NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        image VARCHAR(200)  NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "Table <b>flowers</b>", $steps, $errors);

// Sample data — only if table is empty
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM flowers");
if ($r && mysqli_fetch_assoc($r)['c'] == 0) {
    run($conn,
        "INSERT INTO flowers (name, price, image) VALUES
            ('Red Rose Bouquet',       899,  'rose.jpg'),
            ('Pink Lily Bouquet',      999,  'pinklily.jpg'),
            ('Sunflower Bouquet',      799,  'sunflower.jpg'),
            ('White Lily Bouquet',     999,  'lily.jpg'),
            ('Mixed Rose Bouquet',     1199, 'mixeds.jpg'),
            ('Carnation Basket',       749,  'carnation.jpg'),
            ('Lotus Bouquet',          849,  'lotus.jpg'),
            ('Gerbera Bouquet',        899,  'gerbera.jpg'),
            ('Jasmine Bouquet',        500,  'jasmine.jpg'),
            ('White Rose Bouquet',     850,  'whiterose.jpg'),
            ('Hot Pink Rose Bouquet',  800,  'pinkrose.jpg'),
            ('Anthurium Bouquet',      900,  'anthurium.jpg')",
        "Sample flower data (12 rows)", $steps, $errors);
} else {
    $steps[] = "ℹ️ Flowers table already has data — skipped.";
}

// ════════════════════════════════════════════════════════════════
//  4. FRAMES TABLE
// ════════════════════════════════════════════════════════════════
run($conn,
    "CREATE TABLE IF NOT EXISTS frames (
        id    INT           AUTO_INCREMENT PRIMARY KEY,
        name  VARCHAR(150)  NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        image VARCHAR(200)  NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "Table <b>frames</b>", $steps, $errors);

$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM frames");
if ($r && mysqli_fetch_assoc($r)['c'] == 0) {
    run($conn,
        "INSERT INTO frames (name, price, image) VALUES
            ('Leopard Frame',   2199, 'leopard.jpg'),
            ('Elephant Frame',  2499, 'elephant.jpg'),
            ('Lion Frame',      2299, 'lion.jpg'),
            ('Waterfall Frame', 1999, 'waterfall.jpg'),
            ('Zebra Frame',     1599, 'zebra.jpg'),
            ('Parrot Frame',    1599, 'parrot.jpg'),
            ('Peacock Frame',   1599, 'peacock.jpg')",
        "Sample frame data (7 rows)", $steps, $errors);
} else {
    $steps[] = "ℹ️ Frames table already has data — skipped.";
}

// ════════════════════════════════════════════════════════════════
//  5. CUSTOMER (ORDERS) TABLE
// ════════════════════════════════════════════════════════════════
run($conn,
    "CREATE TABLE IF NOT EXISTS customer (
        id         INT          AUTO_INCREMENT PRIMARY KEY,
        name       VARCHAR(150) NOT NULL,
        phone      VARCHAR(20)  NOT NULL,
        email      VARCHAR(150) NOT NULL,
        address    TEXT         NOT NULL,
        city       VARCHAR(100) NOT NULL,
        payment    VARCHAR(50)  NOT NULL,
        created_at DATETIME     DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "Table <b>customer</b> (orders)", $steps, $errors);

// ════════════════════════════════════════════════════════════════
//  6. CONTACT MESSAGES TABLE
// ════════════════════════════════════════════════════════════════
run($conn,
    "CREATE TABLE IF NOT EXISTS contact_messages (
        id         INT          AUTO_INCREMENT PRIMARY KEY,
        name       VARCHAR(150) NOT NULL,
        email      VARCHAR(150) NOT NULL,
        subject    VARCHAR(255) NOT NULL,
        message    TEXT         NOT NULL,
        created_at DATETIME     DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "Table <b>contact_messages</b>", $steps, $errors);

// ════════════════════════════════════════════════════════════════
//  SUMMARY
// ════════════════════════════════════════════════════════════════
$all_ok = empty($errors);
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Database Setup — Natural Flowers</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',Arial,sans-serif; }

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #0b3d2e 0%, #0d1f3c 50%, #1a0533 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px 20px;
}

.card {
    background: white;
    border-radius: 24px;
    padding: 50px 52px 40px;
    max-width: 580px;
    width: 100%;
    box-shadow: 0 30px 80px rgba(0,0,0,0.5);
}

.logo {
    text-align: center;
    margin-bottom: 30px;
}

.logo-ring {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 70px; height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, #ff6b9d, #c44569);
    font-size: 30px;
    margin-bottom: 10px;
    box-shadow: 0 6px 20px rgba(196,69,105,0.4);
}

.logo h2 { font-size: 20px; color: #1a1a2e; }
.logo p  { font-size: 13px; color: #999; margin-top: 3px; }

h1 {
    font-size: 22px;
    color: #1a1a2e;
    margin-bottom: 22px;
    padding-bottom: 14px;
    border-bottom: 2px solid #f5f5f5;
}

.step-list { list-style: none; margin-bottom: 20px; }

.step-list li {
    padding: 9px 14px;
    border-radius: 8px;
    font-size: 14px;
    margin-bottom: 6px;
    line-height: 1.5;
}

.step-list li.ok  { background: #f0fff4; color: #1b5e20; }
.step-list li.err { background: #fff0f0; color: #c0392b; }
.step-list li.inf { background: #f5f5f5; color: #555; }

code {
    background: #e8f5e9;
    padding: 2px 7px;
    border-radius: 5px;
    font-size: 13px;
    font-family: monospace;
}

.cred-box {
    background: #fffde7;
    border: 1px solid #ffe082;
    border-radius: 12px;
    padding: 18px 20px;
    margin: 18px 0 24px;
    font-size: 14px;
    line-height: 2.2;
}

.cred-box strong { color: #333; }

.status-banner {
    text-align: center;
    padding: 18px;
    border-radius: 14px;
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 22px;
}

.status-ok  { background: #e8f5e9; color: #1b5e20; }
.status-err { background: #fff0f0; color: #c0392b; }

.btn-group {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.btn {
    flex: 1;
    display: block;
    padding: 13px 16px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 15px;
    font-weight: 700;
    text-align: center;
    transition: opacity 0.2s, transform 0.15s;
    min-width: 140px;
}

.btn:hover { opacity: 0.88; transform: translateY(-1px); }

.btn-primary { background: linear-gradient(135deg,#ff6b9d,#c44569); color: white; }
.btn-outline  { border: 2px solid #1b5e20; color: #1b5e20; }

.warn {
    margin-top: 20px;
    padding: 12px 16px;
    background: #fff3e0;
    border: 1px solid #ffcc80;
    border-radius: 10px;
    font-size: 13px;
    color: #e65100;
    text-align: center;
}
</style>
</head>
<body>
<div class="card">

    <div class="logo">
        <div class="logo-ring">🌸</div>
        <h2>Natural Flowers & Frames</h2>
        <p>Database Setup Wizard</p>
    </div>

    <h1>🗄 Setting Up Tables…</h1>

    <ul class="step-list">
        <?php foreach ($steps as $s): ?>
            <li class="<?php echo strpos($s,'ℹ️')===0 ? 'inf' : 'ok'; ?>">
                <?php echo $s; ?>
            </li>
        <?php endforeach; ?>
        <?php foreach ($errors as $e): ?>
            <li class="err"><?php echo htmlspecialchars($e); ?></li>
        <?php endforeach; ?>
    </ul>

    <?php if ($all_ok): ?>

    <!-- SUCCESS -->
    <div class="status-banner status-ok">🎉 Setup Complete! All tables are ready.</div>

    <div class="cred-box">
        <strong>🔐 Admin Login Credentials</strong><br>
        Username &nbsp;: <code>admin</code><br>
        Password &nbsp;: <code>admin123</code><br>
        Role &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <code>admin</code> → goes to Dashboard<br>
        <br>
        <strong>👤 New User</strong><br>
        Register using the <b>Register tab</b> on the login page<br>
        Role &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <code>user</code> → goes to Home page
    </div>

    <div class="btn-group">
        <a href="index.php" class="btn btn-primary">🔑 Go to Login Page</a>
        <a href="home.php"  class="btn btn-outline">🏠 Go to Home Page</a>
    </div>

    <div class="warn">
        ⚠ Delete or rename <b>install.php</b> after setup for security.
    </div>

    <?php else: ?>

    <!-- ERRORS -->
    <div class="status-banner status-err">⚠ Some steps failed. See errors above.</div>
    <p style="font-size:14px;color:#555;margin-bottom:18px;">
        Make sure XAMPP MySQL is running and the root password is empty (default XAMPP setup).
    </p>
    <div class="btn-group">
        <a href="install.php" class="btn btn-primary">🔄 Try Again</a>
    </div>

    <?php endif; ?>

</div>
</body>
</html>
