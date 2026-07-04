<?php
session_start();
include "db.php";

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name  = trim($_POST['name']);
    $price = trim($_POST['price']);
    $image = trim($_POST['image']);

    if (empty($name) || empty($price) || empty($image)) {
        $error = 'All fields are required.';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Price must be a positive number.';
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO flowers (name, price, image) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sds", $name, $price, $image);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Flower \"" . htmlspecialchars($name) . "\" added successfully!";
            // Clear fields after success
            $name = $price = $image = '';
        } else {
            $error = 'Failed to add flower. Please try again.';
        }
    }
}

// Available images in /images directory for preview
$available_images = [
    'rose.jpg','pinklily.jpg','sunflower.jpg','lily.jpg','mixeds.jpg',
    'carnation.jpg','lotus.jpg','gerbera.jpg','jasmine.jpg',
    'whiterose.jpg','pinkrose.jpg','anthurium.jpg','mixed.jpg',
];
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Flower - Admin</title>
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

.sidebar a:hover, .sidebar a.active { background: #ff4f8b; color: white; }

/* ── Main ── */
.main { margin-left: 250px; padding: 35px; flex: 1; }

.card {
    background: white;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 5px 20px #ddd;
    max-width: 700px;
}

.title {
    font-size: 26px;
    color: #064d20;
    margin-bottom: 25px;
    padding-bottom: 12px;
    border-bottom: 2px solid #ffe1ec;
}

label {
    display: block;
    font-size: 14px;
    color: #444;
    font-weight: bold;
    margin: 16px 0 5px;
}

input[type="text"],
input[type="number"] {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #ddd;
    border-radius: 10px;
    font-size: 15px;
    transition: border-color 0.2s;
}

input:focus { outline: none; border-color: #064d20; }

.image-select {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-top: 8px;
}

.image-option {
    cursor: pointer;
    border: 2px solid #eee;
    border-radius: 8px;
    overflow: hidden;
    transition: border-color 0.2s;
    position: relative;
}

.image-option:hover { border-color: #f43f75; }
.image-option.selected { border-color: #064d20; }

.image-option img {
    width: 100%;
    height: 80px;
    object-fit: cover;
    display: block;
}

.image-option p {
    font-size: 10px;
    text-align: center;
    padding: 3px;
    background: #f9f9f9;
    color: #444;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

#image_preview {
    margin-top: 12px;
    display: none;
}

#image_preview img {
    width: 160px;
    height: 160px;
    object-fit: cover;
    border-radius: 12px;
    border: 3px solid #064d20;
}

button[type="submit"] {
    margin-top: 22px;
    background: #f43f75;
    color: white;
    border: none;
    padding: 14px 40px;
    border-radius: 10px;
    font-size: 17px;
    cursor: pointer;
    transition: background 0.2s;
}

button[type="submit"]:hover { background: #d92f62; }

.msg-success {
    background: #e8f5e9;
    color: #2e7d32;
    border-left: 4px solid #4caf50;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 14px;
}

.msg-error {
    background: #fff0f0;
    color: #c0392b;
    border-left: 4px solid #e74c3c;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 14px;
}
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">🌸 Nature's Bloom</div>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_flower.php" class="active">🌹 Add Flower</a>
    <a href="add_frame.php">🖼 Add Photo Frame</a>
    <a href="view_order.php">📦 View Orders</a>
    <a href="customers.php">👥 Customers</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="main">
    <div class="card">
        <div class="title">🌸 Add New Flower</div>

        <?php if ($success): ?>
            <div class="msg-success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="msg-error">⚠ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" id="flowerForm">

            <label for="fname">Flower Name *</label>
            <input type="text" id="fname" name="name"
                   placeholder="e.g. Red Rose Bouquet"
                   value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>"
                   required>

            <label for="fprice">Price (₹) *</label>
            <input type="number" id="fprice" name="price" min="1"
                   placeholder="e.g. 899"
                   value="<?php echo isset($price) ? htmlspecialchars($price) : ''; ?>"
                   required>

            <label>Image *</label>
            <p style="font-size:13px;color:#888;margin-bottom:8px;">Click an image below or type the filename:</p>

            <input type="text" id="image_input" name="image"
                   placeholder="e.g. rose.jpg"
                   value="<?php echo isset($image) ? htmlspecialchars($image) : ''; ?>"
                   oninput="updatePreview(this.value)"
                   required>

            <div class="image-select">
                <?php foreach ($available_images as $img): ?>
                <div class="image-option" onclick="selectImage('<?php echo $img; ?>')">
                    <img src="images/<?php echo $img; ?>" alt="<?php echo $img; ?>">
                    <p><?php echo $img; ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <div id="image_preview">
                <p style="font-size:13px;color:#444;margin-bottom:6px;font-weight:bold;">Preview:</p>
                <img id="preview_img" src="" alt="Preview">
            </div>

            <button type="submit" name="add">🌹 Add Flower</button>

        </form>
    </div>
</div>

<script>
function selectImage(filename) {
    document.getElementById('image_input').value = filename;
    updatePreview(filename);
    document.querySelectorAll('.image-option').forEach(el => el.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
}

function updatePreview(filename) {
    const preview = document.getElementById('image_preview');
    const img     = document.getElementById('preview_img');
    if (filename.trim()) {
        img.src = 'images/' + filename.trim();
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
}

// Restore selected state on page load if there's a value
window.addEventListener('DOMContentLoaded', () => {
    const val = document.getElementById('image_input').value;
    if (val) {
        updatePreview(val);
        document.querySelectorAll('.image-option').forEach(el => {
            if (el.querySelector('p').textContent === val) el.classList.add('selected');
        });
    }
});
</script>

</body>
</html>
