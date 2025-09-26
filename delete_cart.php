<?php
session_start();
include("admin/fun/conect.php");

if (!isset($_SESSION['user_id'])) {
    // لو المستخدم مش مسجل دخول
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_GET['id'];


$delete = "DELETE FROM cart WHERE user_id = '$user_id' AND products_id = '$product_id'";
$result = $conect->query($delete);

if ($result) {
    header("Location: cart.php");
    exit;
} else {
    echo "MySQL Error: " . $conect->error;
}

?>
