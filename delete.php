<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php?error=access_denied");
    exit;
}
include 'db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Check product exists
$check = mysqli_query($conn, "SELECT product_name FROM products WHERE product_id=$id");
if (mysqli_num_rows($check) === 0) {
    header("Location: index.php");
    exit;
}

// Delete sales first (foreign key), then product
mysqli_query($conn, "DELETE FROM sales WHERE product_id=$id");
mysqli_query($conn, "DELETE FROM products WHERE product_id=$id");

header("Location: index.php?msg=deleted");
exit;
?>
