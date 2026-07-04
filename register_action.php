<?php
session_start();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['register'])) {
    header("Location: index.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password']       ?? '';
$confirm  = $_POST['confirm']        ?? '';

// ── Validation ──
if (empty($username) || empty($password)) {
    header("Location: index.php?reg_error=" . urlencode('Username and password are required.'));
    exit();
}
if ($password !== $confirm) {
    header("Location: index.php?reg_error=" . urlencode('Passwords do not match.'));
    exit();
}
if (strlen($password) < 6) {
    header("Location: index.php?reg_error=" . urlencode('Password must be at least 6 characters.'));
    exit();
}
if (!preg_match('/^[a-zA-Z0-9_ ]+$/', $username)) {
    header("Location: index.php?reg_error=" . urlencode('Username can only contain letters, numbers, spaces and underscore.'));
    exit();
}

// ── Check if users table exists ──
$test = mysqli_query($conn, "SELECT 1 FROM users LIMIT 1");
if (!$test) {
    // Table missing — redirect to setup
    header("Location: setup.php");
    exit();
}

// ── Check duplicate username ──
$chk = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
mysqli_stmt_bind_param($chk, "s", $username);
mysqli_stmt_execute($chk);
mysqli_stmt_store_result($chk);
if (mysqli_stmt_num_rows($chk) > 0) {
    header("Location: index.php?reg_error=" . urlencode('This username is already taken. Please choose another.'));
    exit();
}

// ── Insert new user ──
$hashed = password_hash($password, PASSWORD_DEFAULT);
$email  = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $username)) . '@user.local';

$stmt = mysqli_prepare($conn,
    "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')"
);
mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashed);

if (mysqli_stmt_execute($stmt)) {
    // ── Auto-login immediately after register ──
    $new_id = mysqli_insert_id($conn);

    $_SESSION['user']       = $username;
    $_SESSION['user_id']    = (int)$new_id;
    $_SESSION['user_email'] = $email;
    $_SESSION['role']       = 'user';

    // ── Go straight to Home page ──
    header("Location: home.php");
    exit();

} else {
    $db_err = mysqli_error($conn);
    header("Location: index.php?reg_error=" . urlencode('Registration failed: ' . $db_err));
    exit();
}
?>
