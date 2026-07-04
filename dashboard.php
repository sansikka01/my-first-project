<?php
session_start();
include "db.php";

// ── Real stats from DB ──
$total_orders = 0;
$res = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM customer");
if ($res) $total_orders = mysqli_fetch_assoc($res)['cnt'];

$total_customers = $total_orders; // customer table = one row per order

$total_flowers = 0;
$res = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM flowers");
if ($res) $total_flowers = mysqli_fetch_assoc($res)['cnt'];

$total_frames = 0;
$res = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM frames");
if ($res) $total_frames = mysqli_fetch_assoc($res)['cnt'];

$total_products = $total_flowers + $total_frames;

// ── Recent 5 orders ──
$recent_orders = [];
$res = mysqli_query($conn, "SELECT * FROM customer ORDER BY id DESC LIMIT 5");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $recent_orders[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard - Admin</title>
<link rel="stylesheet" href="dashboard.css">
<style>
/* Extra styles on top of dashboard.css */
.stat-card {
    background: white;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 4px 16px #ddd;
    border-left: 5px solid #2d8f3c;
}

.stat-card h3 { font-size: 15px; color: #666; margin-bottom: 8px; }
.stat-card h1 { font-size: 36px; color: #063b24; margin-bottom: 6px; }
.stat-card p  { font-size: 13px; color: #2d8f3c; }

.stat-card:nth-child(2) { border-left-color: #ff4f8b; }
.stat-card:nth-child(2) h1 { color: #c0325c; }
.stat-card:nth-child(3) { border-left-color: #f5a623; }
.stat-card:nth-child(3) h1 { color: #a06800; }
.stat-card:nth-child(4) { border-left-color: #1e88e5; }
.stat-card:nth-child(4) h1 { color: #1255a0; }

.recent-table { width:100%; border-collapse:collapse; }
.recent-table th {
    background: #e8f5e9; color: #063b24;
    padding: 12px 14px; text-align:left;
    font-size: 13px; text-transform: uppercase;
}
.recent-table td {
    padding: 12px 14px;
    border-bottom: 1px solid #f0f0f0;
    font-size: 14px; color: #333;
}
.recent-table tr:last-child td { border-bottom: none; }
.recent-table tr:hover td { background: #f9fff9; }

.badge-cod    { background:#e8f5e9; color:#2e7d32; padding:3px 9px; border-radius:10px; font-size:12px; }
.badge-online { background:#e3f2fd; color:#1565c0; padding:3px 9px; border-radius:10px; font-size:12px; }

.quick-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px 22px;
    background: white;
    border: 1px solid #eee;
    border-radius: 14px;
    font-size: 16px;
    cursor: pointer;
    text-decoration: none;
    color: #063b24;
    transition: background 0.2s, transform 0.15s;
    box-shadow: 0 3px 10px #eee;
}

.quick-btn:hover {
    background: #063b24;
    color: white;
    transform: translateY(-2px);
}

.quick-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    margin-top: 10px;
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>📷 Wild <span>Life</span></h2>
    <p style="font-size:12px; color:#aaa; margin-bottom:20px;">Photo &amp; Flowers Shop</p>
    <a class="active">⌂ Dashboard</a>
    <a href="photoframe.php">🖼 Photo Frames</a>
    <a href="flower.php">🌸 Flower Store</a>
    <a href="view_order.php">📦 Orders</a>
    <a href="customers.php">👥 Customers</a>
    <a href="add_flower.php">🌹 Add Flower</a>
    <a href="add_frame.php">🖼 Add Frame</a>
    <a href="logout.php">◯ Logout</a>
</div>

<div class="main">

    <!-- Top bar -->
    <div class="top">
        <h1>☰ Dashboard 🌿</h1>
        <div style="text-align:right;">
            👤 <b><?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : 'Admin'; ?></b>
            <br><small style="color:#888;">Administrator</small>
        </div>
    </div>

    <!-- Stats cards -->
    <div class="cards" style="grid-template-columns:repeat(4,1fr); gap:20px; margin:25px 0;">
        <div class="stat-card">
            <h3>🛍 Total Orders</h3>
            <h1><?php echo $total_orders; ?></h1>
            <p>All time orders</p>
        </div>
        <div class="stat-card">
            <h3>👥 Total Customers</h3>
            <h1><?php echo $total_customers; ?></h1>
            <p>Registered customers</p>
        </div>
        <div class="stat-card">
            <h3>📦 Total Products</h3>
            <h1><?php echo $total_products; ?></h1>
            <p><?php echo $total_flowers; ?> flowers · <?php echo $total_frames; ?> frames</p>
        </div>
        <div class="stat-card">
            <h3>🌿 Active Listings</h3>
            <h1><?php echo $total_products; ?></h1>
            <p>In store right now</p>
        </div>
    </div>

    <!-- Two-column: recent orders + quick actions -->
    <div style="display:grid; grid-template-columns:1.6fr 1fr; gap:25px; margin-bottom:30px;">

        <!-- Recent Orders -->
        <div class="card" style="padding:0; overflow:hidden;">
            <div style="background:#063b24; color:white; padding:16px 22px; font-size:17px; font-weight:bold;">
                📦 Recent Orders
                <a href="view_order.php" style="float:right; color:#5cff54; font-size:13px; font-weight:normal; text-decoration:none;">View All →</a>
            </div>
            <?php if (empty($recent_orders)): ?>
            <p style="padding:30px; color:#aaa; text-align:center;">No orders yet.</p>
            <?php else: ?>
            <table class="recent-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>City</th>
                        <th>Payment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $o): ?>
                    <tr>
                        <td><b><?php echo htmlspecialchars($o['name']); ?></b><br>
                            <small style="color:#888;"><?php echo htmlspecialchars($o['email']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($o['city']); ?></td>
                        <td>
                            <?php if ($o['payment'] === 'Online Payment'): ?>
                                <span class="badge-online">💳 Online</span>
                            <?php else: ?>
                                <span class="badge-cod">💵 COD</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <h2 style="color:#063b24; margin-bottom:18px; font-size:18px;">⚡ Quick Actions</h2>
            <div class="quick-grid">
                <a href="add_frame.php" class="quick-btn">🖼 Add Photo Frame</a>
                <a href="add_flower.php" class="quick-btn">🌹 Add Flower</a>
                <a href="view_order.php" class="quick-btn">📦 View Orders</a>
                <a href="customers.php" class="quick-btn">👥 Customers</a>
            </div>

            <div style="margin-top:22px; background:#f0fff4; padding:16px; border-radius:12px; font-size:14px; line-height:2; color:#333;">
                <p>🌸 <b>Flowers in store:</b> <?php echo $total_flowers; ?></p>
                <p>🖼 <b>Frames in store:</b> <?php echo $total_frames; ?></p>
                <p>📦 <b>Total orders:</b> <?php echo $total_orders; ?></p>
            </div>
        </div>

    </div>

    <footer>© 2024 Wild Life Photo &amp; Flowers Shop. All rights reserved.</footer>

</div>

</body>
</html>
