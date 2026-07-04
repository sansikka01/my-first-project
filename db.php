<?php
$conn = mysqli_connect("localhost", "root", "", "natural_flower");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
