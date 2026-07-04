<?php
session_start();
include "db.php";

$sql    = "SELECT * FROM customer ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$customers = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $customers[] = $row;
    }
}
$total = count($customers);
?>
<!DOCTYPE html>
<html>
<head>
<title>Customers - Admin</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }
body { display:flex; background:#fff5f8; }

/* ── Sidebar ── */
.sidebar {
    width: 250px;
    min-height: 100vh;
    background: #064d20;
    color: white;
    padding: 25px 20px;
    position: fixed;
    top: 0; left: 0;
}

.sidebar .logo {
    font-size: 22px;
    font-weight: bold;
    color: #ff4f8b;
    margin-bottom: 35px;
    padding-bottom: 15px;
    border-bottom: 1px solid #1a7a3c;
}

.sidebar a {
    display: block;
    color: #cce8d4;
    text-decoration: none;
    padding: 13px 15px;
    margin: 5px 0;
    border-radius: 10px;
    font-size: 15px;
    transition: background 0.2s;
}

.sidebar a:hover, .sidebar a.active {
    background: #ff4f8b;
    color: white;
}

/* ── Main ── */
.main {
    margin-left: 250px;
    padding: 30px;
    flex: 1;
}

.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.top-bar h1 { color: #064d20; font-size: 26px; }

.stat-badge {
    background: #064d20;
    color: white;
    padding: 8px 18px;
    border-radius: 20px;
    font-size: 14px;
}

/* ── Card ── */
.card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 18px #ddd;
    overflow: hidden;
}

.card-header {
    background: #064d20;
    color: white;
    padding: 16px 25px;
    font-size: 18px;
    font-weight: bold;
}

/* ── Table ── */
table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #ffe1ec;
    color: #064d20;
    padding: 14px 16px;
    text-align: left;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

td {
    padding: 13px 16px;
    border-bottom: 1px solid #f5f5f5;
    font-size: 14px;
    color: #333;
}

tr:last-child td { border-bottom: none; }
tr:hover td { background: #fff8fb; }

.badge-cod {
    background: #e8f5e9; color: #2e7d32;
    padding: 4px 10px; border-radius: 12px;
    font-size: 12px; font-weight: bold;
}

.badge-online {
    background: #e3f2fd; color: #1565c0;
    padding: 4px 10px; border-radius: 12px;
    font-size: 12px; font-weight: bold;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #aaa;
}

.empty-state p { font-size: 18px; margin-top: 10px; }

footer {
    margin-top: 35px;
    text-align: center;
    color: #aaa;
    font-size: 13px;
}
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">🌸 Nature's Bloom</div>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_flower.php">🌹 Add Flower</a>
    <a href="add_frame.php">🖼 Add Photo Frame</a>
    <a href="view_order.php">📦 View Orders</a>
    <a href="customers.php" class="active">👥 Customers</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

    <div class="top-bar">
        <h1>👥 Customers</h1>
        <span class="stat-badge">Total: <?php echo $total; ?> Customers</span>
    </div>

    <div class="card">
        <div class="card-header">Customer List</div>

        <?php if (empty($customers)): ?>
        <div class="empty-state">
            <p style="font-size:40px;">👤</p>
            <p>No customers found yet.</p>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>Payment</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $i => $row): ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><b><?php echo htmlspecialchars($row['name']); ?></b></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                    <td><?php echo htmlspecialchars($row['city']); ?></td>
                    <td>
                        <?php if ($row['payment'] === 'Online Payment'): ?>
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

    <footer>© 2024 Natural Flowers &amp; Photo Frames. All rights reserved.</footer>

</div>

</body>
</html>
