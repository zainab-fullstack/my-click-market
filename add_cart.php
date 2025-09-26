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

$check = "SELECT * FROM cart WHERE user_id = '$user_id' AND products_id = '$product_id'";
$result = $conect->query($check);

if ($result->num_rows > 0) {

    $update = "UPDATE cart SET count = quantity + 1 WHERE user_id = '$user_id' AND products_id = '$product_id'";
    $conect->query($update);
} else {

    $insert = "INSERT INTO cart (user_id, products_id, count) VALUES ('$user_id', '$product_id', 1)";
    $conect->query($insert);
}

header("Location: cart.php");
exit;
?>
