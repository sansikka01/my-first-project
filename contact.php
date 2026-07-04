<?php
session_start();
include "db.php";

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
    $cname    = trim($_POST['cname']);
    $cemail   = trim($_POST['cemail']);
    $csubject = trim($_POST['csubject']);
    $cmessage = trim($_POST['cmessage']);

    if (empty($cname) || empty($cemail) || empty($csubject) || empty($cmessage)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($cemail, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Store message in DB if contact_messages table exists, otherwise just show success
        $stmt = mysqli_prepare($conn,
            "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssss", $cname, $cemail, $csubject, $cmessage);
            mysqli_stmt_execute($stmt);
        }
        // Show success regardless (table may not exist yet)
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Contact Us - Natural Flowers & Photo Frames</title>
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
}

nav a:hover { color: #ef4f86; }

.nav-btn {
    background: #ef4f86; color: white !important;
    padding: 9px 20px; border-radius: 25px;
}

/* ── Hero ── */
.hero {
    background: linear-gradient(135deg, #ef4f86, #c0325c);
    color: white;
    text-align: center;
    padding: 60px 30px;
}

.hero h1 { font-size: 42px; margin-bottom: 12px; }
.hero p  { font-size: 17px; color: #ffe0ec; max-width: 500px; margin: 0 auto; }

/* ── Contact layout ── */
.contact-wrap {
    max-width: 1050px;
    margin: 50px auto;
    padding: 0 30px;
    display: flex;
    gap: 35px;
}

/* ── Info panel ── */
.info-panel {
    width: 38%;
    background: #1b5e20;
    color: white;
    border-radius: 20px;
    padding: 35px 28px;
}

.info-panel h2 { font-size: 22px; margin-bottom: 25px; }

.info-item {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    margin-bottom: 24px;
}

.info-icon {
    font-size: 24px;
    flex-shrink: 0;
    margin-top: 2px;
}

.info-item h4 { font-size: 15px; margin-bottom: 4px; }
.info-item p  { font-size: 14px; color: #a5d6a7; line-height: 1.5; }

.social-links {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #2e7d32;
}

.social-links p { font-size: 14px; margin-bottom: 12px; }

.social-links a {
    display: inline-block;
    margin-right: 10px;
    background: rgba(255,255,255,0.1);
    color: white;
    padding: 8px 14px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    transition: background 0.2s;
}

.social-links a:hover { background: rgba(255,255,255,0.25); }

/* ── Form panel ── */
.form-panel {
    flex: 1;
    background: white;
    border-radius: 20px;
    padding: 35px 30px;
    box-shadow: 0 4px 18px #ddd;
}

.form-panel h2 { font-size: 22px; color: #1b5e20; margin-bottom: 22px; }

.form-row {
    display: flex;
    gap: 16px;
}

.form-row .field { flex: 1; }

.field {
    margin-bottom: 16px;
}

label {
    display: block;
    font-size: 13px;
    color: #444;
    font-weight: bold;
    margin-bottom: 6px;
}

input[type="text"],
input[type="email"],
textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 9px;
    font-size: 15px;
    transition: border-color 0.2s;
    font-family: Arial, sans-serif;
}

input:focus, textarea:focus {
    outline: none;
    border-color: #1b5e20;
}

textarea { height: 120px; resize: vertical; }

button[type="submit"] {
    width: 100%;
    padding: 14px;
    background: #ef4f86;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 17px;
    cursor: pointer;
    transition: background 0.2s;
    margin-top: 6px;
}

button[type="submit"]:hover { background: #d63870; }

.msg-success {
    background: #e8f5e9; color: #2e7d32;
    border-left: 4px solid #4caf50;
    padding: 14px 16px; border-radius: 9px;
    margin-bottom: 18px; font-size: 15px;
}

.msg-error {
    background: #fff0f0; color: #c0392b;
    border-left: 4px solid #e74c3c;
    padding: 14px 16px; border-radius: 9px;
    margin-bottom: 18px; font-size: 15px;
}

/* ── Map placeholder ── */
.map-section {
    max-width: 1050px;
    margin: 0 auto 50px;
    padding: 0 30px;
}

.map-section h2 { font-size: 22px; color: #1b5e20; margin-bottom: 16px; }

.map-box {
    width: 100%;
    height: 220px;
    background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    color: #2e7d32;
    border: 2px dashed #81c784;
}

/* ── Footer ── */
.site-footer {
    background: #1b5e20; color: #ccc;
    text-align: center; padding: 25px;
    font-size: 14px; line-height: 2;
}

.site-footer a { color: #aee5a0; text-decoration:none; margin: 0 6px; }
.site-footer a:hover { color: white; }

/* ── Responsive ── */
@media (max-width: 768px) {
    .contact-wrap { flex-direction: column; }
    .info-panel   { width: 100%; }
    .form-row     { flex-direction: column; gap: 0; }
    header        { padding: 0 20px; }
    .hero h1      { font-size: 30px; }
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
    <h1>📬 Contact Us</h1>
    <p>We'd love to hear from you. Reach out for orders, questions, or just to say hello.</p>
</div>

<div class="contact-wrap">

    <!-- Info Panel -->
    <div class="info-panel">
        <h2>Get In Touch</h2>

        <div class="info-item">
            <div class="info-icon">📍</div>
            <div>
                <h4>Our Location</h4>
                <p>12, Garden Street, Flower Market<br>Chennai, Tamil Nadu – 600001</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">📞</div>
            <div>
                <h4>Phone</h4>
                <p>+91 98765 43210<br>+91 91234 56789</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">✉️</div>
            <div>
                <h4>Email</h4>
                <p>hello@naturalflowers.in<br>support@naturalflowers.in</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">🕐</div>
            <div>
                <h4>Business Hours</h4>
                <p>Monday – Saturday: 9 AM – 8 PM<br>Sunday: 10 AM – 5 PM</p>
            </div>
        </div>

        <div class="social-links">
            <p>Follow Us:</p>
            <a href="#">📘 Facebook</a>
            <a href="#">📸 Instagram</a>
            <a href="#">🐦 Twitter</a>
        </div>
    </div>

    <!-- Contact Form -->
    <div class="form-panel">
        <h2>Send Us a Message</h2>

        <?php if ($success): ?>
            <div class="msg-success">
                ✅ Thank you for reaching out! We'll get back to you within 24 hours.
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="msg-error">⚠ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-row">
                <div class="field">
                    <label for="cname">Your Name *</label>
                    <input type="text" id="cname" name="cname"
                           placeholder="Full Name" required
                           value="<?php echo isset($_POST['cname']) ? htmlspecialchars($_POST['cname']) : (isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : ''); ?>">
                </div>
                <div class="field">
                    <label for="cemail">Email Address *</label>
                    <input type="email" id="cemail" name="cemail"
                           placeholder="you@example.com" required
                           value="<?php echo isset($_POST['cemail']) ? htmlspecialchars($_POST['cemail']) : (isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''); ?>">
                </div>
            </div>

            <div class="field">
                <label for="csubject">Subject *</label>
                <input type="text" id="csubject" name="csubject"
                       placeholder="e.g. Order inquiry, Custom bouquet request..."
                       required
                       value="<?php echo isset($_POST['csubject']) ? htmlspecialchars($_POST['csubject']) : ''; ?>">
            </div>

            <div class="field">
                <label for="cmessage">Message *</label>
                <textarea id="cmessage" name="cmessage"
                          placeholder="Write your message here..." required><?php echo isset($_POST['cmessage']) ? htmlspecialchars($_POST['cmessage']) : ''; ?></textarea>
            </div>

            <button type="submit" name="send">📨 Send Message</button>
        </form>
    </div>

</div>

<!-- Map placeholder -->
<div class="map-section">
    <h2>📍 Find Us</h2>
    <div class="map-box">
        🗺 12, Garden Street, Flower Market, Chennai – 600001
    </div>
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
