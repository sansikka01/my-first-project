<?php
// ================================================================
//  db_viewer.php  —  View all database tables & data
//  Visit: http://localhost/sansikka/db_viewer.php
// ================================================================

$conn = mysqli_connect("localhost", "root", "", "natural_flower");
$db_ok = (bool)$conn;
if (!$db_ok) {
    $db_error = mysqli_connect_error();
}

// All tables we expect
$expected_tables = ['users', 'flowers', 'frames', 'customer', 'contact_messages'];

// Get actual tables from DB
$existing_tables = [];
if ($db_ok) {
    $res = mysqli_query($conn, "SHOW TABLES");
    while ($row = mysqli_fetch_row($res)) {
        $existing_tables[] = $row[0];
    }
}

// Fetch data + columns for each table
$table_data = [];
if ($db_ok) {
    foreach ($existing_tables as $tbl) {
        $cols = [];
        $rows = [];
        $count = 0;

        $col_res = mysqli_query($conn, "SHOW COLUMNS FROM `$tbl`");
        while ($c = mysqli_fetch_assoc($col_res)) {
            $cols[] = $c['Field'];
        }

        $data_res = mysqli_query($conn, "SELECT * FROM `$tbl` ORDER BY id DESC LIMIT 50");
        while ($r = mysqli_fetch_assoc($data_res)) {
            $rows[] = $r;
        }

        $cnt_res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM `$tbl`");
        $count   = mysqli_fetch_assoc($cnt_res)['c'];

        $table_data[$tbl] = [
            'cols'  => $cols,
            'rows'  => $rows,
            'count' => $count,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Database Viewer — Natural Flowers</title>
<style>
/* ── Reset ── */
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f0f4f8;
    color: #222;
}

/* ── Top navbar ── */
.navbar {
    background: linear-gradient(135deg, #0b3d2e, #063b24);
    color: white;
    padding: 0 32px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 12px rgba(0,0,0,0.3);
    position: sticky;
    top: 0;
    z-index: 100;
}

.navbar .brand {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 18px;
    font-weight: 700;
}

.navbar .brand .dot {
    width: 38px; height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #ff6b9d, #c44569);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    box-shadow: 0 3px 10px rgba(196,69,105,0.5);
}

.navbar .links { display: flex; gap: 10px; }

.navbar .links a {
    color: rgba(255,255,255,0.75);
    text-decoration: none;
    font-size: 13px;
    padding: 7px 14px;
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.2s;
}

.navbar .links a:hover {
    background: rgba(255,255,255,0.15);
    color: white;
}

.navbar .links a.active {
    background: #ff6b9d;
    color: white;
    border-color: #ff6b9d;
}

/* ── Layout ── */
.wrapper {
    display: flex;
    min-height: calc(100vh - 64px);
}

/* ── Sidebar ── */
.sidebar {
    width: 230px;
    background: white;
    border-right: 1px solid #e5e7eb;
    padding: 24px 14px;
    position: sticky;
    top: 64px;
    height: calc(100vh - 64px);
    overflow-y: auto;
    flex-shrink: 0;
}

.sidebar h3 {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #999;
    margin-bottom: 12px;
    padding: 0 10px;
}

.sidebar a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 14px;
    border-radius: 10px;
    text-decoration: none;
    color: #444;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 4px;
    transition: background 0.2s, color 0.2s;
}

.sidebar a:hover { background: #f0fdf4; color: #063b24; }
.sidebar a.active { background: #e8f5e9; color: #063b24; font-weight: 700; }

.sidebar .badge {
    background: #e8f5e9;
    color: #1b5e20;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 10px;
    min-width: 28px;
    text-align: center;
}

.sidebar .badge.zero { background: #f3f4f6; color: #999; }
.sidebar .badge.miss { background: #fff0f0; color: #e74c3c; }

/* ── Main content ── */
.main {
    flex: 1;
    padding: 28px 32px;
    overflow-x: auto;
}

/* ── Summary cards ── */
.summary {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 16px;
    margin-bottom: 32px;
}

.sum-card {
    background: white;
    border-radius: 16px;
    padding: 20px 18px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    border-top: 4px solid #e8e8e8;
    transition: transform 0.2s;
}

.sum-card:hover { transform: translateY(-2px); }
.sum-card.ok    { border-top-color: #2ecc71; }
.sum-card.warn  { border-top-color: #f39c12; }
.sum-card.miss  { border-top-color: #e74c3c; }

.sum-card h4 { font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
.sum-card .num { font-size: 32px; font-weight: 800; color: #1a1a2e; line-height: 1; margin-bottom: 4px; }
.sum-card .lbl { font-size: 13px; color: #666; }

/* ── DB error banner ── */
.db-error {
    background: #fff0f0;
    border: 2px solid #e74c3c;
    border-radius: 16px;
    padding: 30px;
    text-align: center;
    margin-bottom: 28px;
}

.db-error h2 { color: #c0392b; font-size: 22px; margin-bottom: 10px; }
.db-error p  { color: #666; font-size: 15px; margin-bottom: 16px; }
.db-error code { background: #fff0f0; padding: 4px 10px; border-radius: 6px; color: #e74c3c; }

/* ── Table section ── */
.tbl-section {
    background: white;
    border-radius: 18px;
    box-shadow: 0 2px 14px rgba(0,0,0,0.07);
    margin-bottom: 32px;
    overflow: hidden;
}

.tbl-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 24px;
    border-bottom: 1px solid #f0f0f0;
}

.tbl-header .title {
    display: flex;
    align-items: center;
    gap: 10px;
}

.tbl-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px;
}

.tbl-header h2 { font-size: 17px; color: #1a1a2e; }
.tbl-header .meta { font-size: 12px; color: #999; margin-top: 2px; }

.row-count {
    background: #e8f5e9;
    color: #1b5e20;
    font-size: 13px;
    font-weight: 700;
    padding: 5px 14px;
    border-radius: 20px;
}

.row-count.zero { background: #f3f4f6; color: #999; }

/* ── Data table ── */
.data-table-wrap { overflow-x: auto; }

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
}

thead th {
    background: #f8f9fa;
    color: #555;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px 16px;
    text-align: left;
    border-bottom: 2px solid #e9ecef;
    white-space: nowrap;
}

tbody td {
    padding: 11px 16px;
    border-bottom: 1px solid #f5f5f5;
    color: #333;
    max-width: 260px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

tbody tr:last-child td { border-bottom: none; }
tbody tr:hover td { background: #f9fff9; }

/* special cell styles */
.cell-id    { color: #999; font-family: monospace; font-size: 13px; }
.cell-role  { padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 700; display: inline-block; }
.role-admin { background: #fce4ec; color: #c2185b; }
.role-user  { background: #e8f5e9; color: #2e7d32; }

.cell-pay-cod    { background: #e8f5e9; color: #2e7d32; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 700; display: inline-block; }
.cell-pay-online { background: #e3f2fd; color: #1565c0; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 700; display: inline-block; }

.cell-pass { color: #bbb; font-style: italic; font-size: 12px; }
.cell-img  { color: #1565c0; font-family: monospace; font-size: 12px; }
.cell-date { color: #888; font-size: 12px; }

/* empty state */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #bbb;
}

.empty-state .icon { font-size: 36px; margin-bottom: 8px; }
.empty-state p { font-size: 14px; }

/* missing table banner */
.missing-banner {
    background: #fff8f0;
    border: 2px dashed #ffcc80;
    border-radius: 12px;
    padding: 24px;
    text-align: center;
    margin: 16px 24px 24px;
}

.missing-banner h3 { color: #e65100; font-size: 16px; margin-bottom: 6px; }
.missing-banner p  { color: #888; font-size: 14px; }
.missing-banner a  {
    display: inline-block;
    margin-top: 12px;
    background: #ff6b9d;
    color: white;
    padding: 9px 22px;
    border-radius: 20px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: opacity 0.2s;
}
.missing-banner a:hover { opacity: 0.85; }

/* scroll hint */
.scroll-hint { font-size: 11px; color: #bbb; padding: 8px 16px; text-align: right; }

/* responsive */
@media (max-width: 900px) {
    .summary { grid-template-columns: repeat(2,1fr); }
    .sidebar { display: none; }
    .main    { padding: 20px 16px; }
}
</style>
</head>
<body>

<!-- ── Navbar ── -->
<div class="navbar">
    <div class="brand">
        <div class="dot">🌸</div>
        Natural Flowers &amp; Frames — DB Viewer
    </div>
    <div class="links">
        <a href="index.php">🔑 Login</a>
        <a href="home.php">🏠 Home</a>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="install.php">⚙ Setup</a>
        <a href="db_viewer.php" class="active">🗄 DB Viewer</a>
    </div>
</div>

<div class="wrapper">

<!-- ── Sidebar ── -->
<div class="sidebar">
    <h3>Tables</h3>
    <?php
    $icons = [
        'users'            => '👤',
        'flowers'          => '🌸',
        'frames'           => '🖼',
        'customer'         => '📦',
        'contact_messages' => '✉️',
    ];
    foreach ($expected_tables as $tbl):
        $exists = isset($table_data[$tbl]);
        $count  = $exists ? $table_data[$tbl]['count'] : null;
        $badgeClass = !$exists ? 'miss' : ($count == 0 ? 'zero' : '');
        $badgeText  = !$exists ? '✗' : $count;
    ?>
    <a href="#tbl-<?php echo $tbl; ?>">
        <?php echo ($icons[$tbl] ?? '📋') . ' ' . $tbl; ?>
        <span class="badge <?php echo $badgeClass; ?>"><?php echo $badgeText; ?></span>
    </a>
    <?php endforeach; ?>

    <?php
    // Extra tables not in expected list
    $extras = array_diff($existing_tables, $expected_tables);
    if ($extras):
    ?>
    <h3 style="margin-top:20px;">Other Tables</h3>
    <?php foreach ($extras as $tbl): ?>
    <a href="#tbl-<?php echo $tbl; ?>">
        📋 <?php echo $tbl; ?>
        <span class="badge"><?php echo $table_data[$tbl]['count'] ?? 0; ?></span>
    </a>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- ── Main ── -->
<div class="main">

<?php if (!$db_ok): ?>
<!-- DB connection error -->
<div class="db-error">
    <h2>❌ Cannot Connect to Database</h2>
    <p>Error: <code><?php echo htmlspecialchars($db_error); ?></code></p>
    <p>Make sure XAMPP MySQL is running, then run the installer first.</p>
    <a href="install.php" style="display:inline-block;margin-top:14px;background:#ff6b9d;color:white;padding:11px 26px;border-radius:20px;text-decoration:none;font-weight:700;">
        ⚙ Run Install.php
    </a>
</div>
<?php else: ?>

<!-- ── Summary cards ── -->
<div class="summary">
    <?php
    $card_cfg = [
        'users'            => ['label'=>'Users',            'icon'=>'👤', 'color'=>'ok'],
        'flowers'          => ['label'=>'Flowers',          'icon'=>'🌸', 'color'=>'ok'],
        'frames'           => ['label'=>'Photo Frames',     'icon'=>'🖼', 'color'=>'ok'],
        'customer'         => ['label'=>'Orders',           'icon'=>'📦', 'color'=>'ok'],
        'contact_messages' => ['label'=>'Messages',         'icon'=>'✉️', 'color'=>'ok'],
    ];
    foreach ($expected_tables as $tbl):
        $cfg    = $card_cfg[$tbl];
        $exists = isset($table_data[$tbl]);
        $count  = $exists ? $table_data[$tbl]['count'] : '–';
        $cls    = !$exists ? 'miss' : ($count == 0 ? 'warn' : 'ok');
    ?>
    <div class="sum-card <?php echo $cls; ?>">
        <h4><?php echo $cfg['icon'] . ' ' . $cfg['label']; ?></h4>
        <div class="num"><?php echo $count; ?></div>
        <div class="lbl"><?php echo $exists ? 'rows in table' : '⚠ Table missing!'; ?></div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ── Each Table ── -->
<?php
$all_display = $expected_tables;
// Add any extra tables too
foreach ($existing_tables as $t) {
    if (!in_array($t, $all_display)) $all_display[] = $t;
}

$tbl_icons = [
    'users'            => ['icon'=>'👤', 'bg'=>'#fce4ec', 'title'=>'Users Table'],
    'flowers'          => ['icon'=>'🌸', 'bg'=>'#f3e5f5', 'title'=>'Flowers Table'],
    'frames'           => ['icon'=>'🖼', 'bg'=>'#e8f5e9', 'title'=>'Photo Frames Table'],
    'customer'         => ['icon'=>'📦', 'bg'=>'#e3f2fd', 'title'=>'Customer Orders Table'],
    'contact_messages' => ['icon'=>'✉️', 'bg'=>'#fff8e1', 'title'=>'Contact Messages Table'],
];

foreach ($all_display as $tbl):
    $exists = isset($table_data[$tbl]);
    $cfg    = $tbl_icons[$tbl] ?? ['icon'=>'📋','bg'=>'#f5f5f5','title'=>ucfirst($tbl).' Table'];
    $count  = $exists ? $table_data[$tbl]['count'] : 0;
?>
<div class="tbl-section" id="tbl-<?php echo $tbl; ?>">

    <!-- Header -->
    <div class="tbl-header">
        <div class="title">
            <div class="tbl-icon" style="background:<?php echo $cfg['bg']; ?>">
                <?php echo $cfg['icon']; ?>
            </div>
            <div>
                <h2><?php echo $cfg['title']; ?></h2>
                <div class="meta">Table name: <code style="background:#f5f5f5;padding:1px 6px;border-radius:4px;font-size:11px;"><?php echo $tbl; ?></code></div>
            </div>
        </div>
        <div class="row-count <?php echo $count==0?'zero':''; ?>">
            <?php echo $count; ?> row<?php echo $count!=1?'s':''; ?>
        </div>
    </div>

    <?php if (!$exists): ?>
    <!-- Missing table -->
    <div class="missing-banner">
        <h3>⚠ Table "<b><?php echo $tbl; ?></b>" does not exist!</h3>
        <p>This table is required by the application but has not been created yet.</p>
        <a href="install.php">⚙ Run Setup to Create Tables</a>
    </div>

    <?php elseif (empty($table_data[$tbl]['rows'])): ?>
    <!-- Empty table -->
    <div class="empty-state">
        <div class="icon">📭</div>
        <p>This table exists but has no data yet.</p>
    </div>

    <?php else: ?>
    <!-- Data rows -->
    <?php if ($count > 50): ?>
    <div class="scroll-hint">Showing latest 50 of <?php echo $count; ?> rows</div>
    <?php endif; ?>

    <div class="data-table-wrap">
    <table>
        <thead>
            <tr>
                <?php foreach ($table_data[$tbl]['cols'] as $col): ?>
                <th><?php echo htmlspecialchars($col); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($table_data[$tbl]['rows'] as $row): ?>
            <tr>
                <?php foreach ($table_data[$tbl]['cols'] as $col):
                    $val = $row[$col] ?? '';
                ?>
                <td title="<?php echo htmlspecialchars($val); ?>">
                    <?php
                    // Styled cells
                    if ($col === 'id') {
                        echo '<span class="cell-id">#' . htmlspecialchars($val) . '</span>';
                    } elseif ($col === 'password') {
                        echo '<span class="cell-pass">••••••••••••</span>';
                    } elseif ($col === 'role') {
                        $cls = $val === 'admin' ? 'role-admin' : 'role-user';
                        echo '<span class="cell-role '.$cls.'">'.htmlspecialchars($val).'</span>';
                    } elseif ($col === 'payment') {
                        if ($val === 'Online Payment') {
                            echo '<span class="cell-pay-online">💳 Online</span>';
                        } else {
                            echo '<span class="cell-pay-cod">💵 COD</span>';
                        }
                    } elseif ($col === 'image') {
                        echo '<span class="cell-img">'.htmlspecialchars($val).'</span>';
                    } elseif ($col === 'created_at') {
                        echo '<span class="cell-date">'.htmlspecialchars($val).'</span>';
                    } elseif ($col === 'price') {
                        echo '<span style="color:green;font-weight:700;">₹'.number_format((float)$val).'</span>';
                    } else {
                        echo htmlspecialchars(mb_strimwidth($val, 0, 60, '…'));
                    }
                    ?>
                </td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>

    <?php endif; ?>
</div><!-- /.tbl-section -->

<?php endforeach; ?>

<?php endif; // db_ok ?>

</div><!-- /.main -->
</div><!-- /.wrapper -->

<!-- Smooth scroll -->
<script>
document.querySelectorAll('a[href^="#tbl-"]').forEach(a => {
    a.addEventListener('click', e => {
        e.preventDefault();
        const el = document.getElementById(a.getAttribute('href').slice(1));
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        document.querySelectorAll('.sidebar a').forEach(x => x.classList.remove('active'));
        a.classList.add('active');
    });
});
</script>

</body>
</html>
