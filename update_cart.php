<?php
include("admin/fun/conect.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];

// تأكد إن الكمية عدد صحيح
$quantity = intval($quantity);
if ($quantity < 1) $quantity = 1;

// تحديث الكمية
$update = "UPDATE cart SET count = '$quantity' WHERE user_id = '$user_id' AND products_id = '$product_id'";
$conect->query($update);

// حساب الإجمالي لهذا المنتج
$select_product = "SELECT products.price FROM products WHERE id = '$product_id'";
$res = $conect->query($select_product);
$row = $res->fetch_assoc();
$product_price = $row['price'];
$total = $product_price * $quantity;

// حساب الإجمالي النهائي للسلة
$select_total = "SELECT cart.count, products.price 
                 FROM cart 
                 JOIN products ON cart.products_id = products.id 
                 WHERE cart.user_id = '$user_id'";
$res_total = $conect->query($select_total);
$total_final = 0;

while ($row = $res_total->fetch_assoc()) {
    $total_final += $row['count'] * $row['price'];
}

// رجع البيانات لـ JavaScript
echo json_encode([
    'total' => $total,
    'total_final' => $total_final
]);
?>

