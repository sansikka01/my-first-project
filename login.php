<?php
session_start();

// Turn on errors so we can see what goes wrong
error_reporting(E_ALL);
ini_set('display_errors', 0); // Keep 0 in production; errors go to redirect

include "db.php";

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login_page.php");
    exit();
}

$input    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($input) || empty($password)) {
    header("Location: login_page.php?error=empty");
    exit();
}

// Find user by username OR email
$stmt = mysqli_prepare($conn,
    "SELECT id, username, email, password, role FROM users
     WHERE username = ? OR email = ? LIMIT 1"
);

if (!$stmt) {
    // Table doesn't exist → run setup first
    header("Location: setup.php");
    exit();
}

mysqli_stmt_bind_param($stmt, "ss", $input, $input);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: login_page.php?error=notfound");
    exit();
}

$row = mysqli_fetch_assoc($result);

if (!password_verify($password, $row['password'])) {
    header("Location: login_page.php?error=wrongpass");
    exit();
}

// ── Set session ──
$_SESSION['user']       = $row['username'];
$_SESSION['user_id']    = (int)$row['id'];
$_SESSION['user_email'] = $row['email'];
$_SESSION['role']       = $row['role'];

// ── Route by role ──
if ($row['role'] === 'admin') {
    $_SESSION['admin'] = true;
    header("Location: dashboard.php");
} else {
    header("Location: home.php");
}
exit();
?>
