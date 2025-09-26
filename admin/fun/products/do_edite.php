<?php
include("../conect.php");

$id = $_GET["id"];

$name = $_POST["name"];
$price = $_POST["price"];
$count = $_POST["count"];
$cat = $_POST["cat"];
$brand = $_POST["brand"];
$des = $_POST["des"];

// تحديث بيانات المنتج
$update = "UPDATE products SET name='$name', price='$price', count='$count', cat='$cat', brand='$brand', des='$des' WHERE id='$id'";
$conect->query($update);

// معالجة الصور الجديدة
$allow_img = ["jpg", "jpeg", "png", "gif", "webp"];
$upload_error = false;

if (!empty($_FILES['images']['name'][0])) {
    foreach ($_FILES['images']['name'] as $key => $img_name) {
        $img_tmp = $_FILES['images']['tmp_name'][$key];
        $img_size = $_FILES['images']['size'][$key];

        $img_exp = explode('.', $img_name);
        $img_ext = strtolower(end($img_exp));

        if (!in_array($img_ext, $allow_img)) {
            echo "Invalid image format: $img_name<br>";
            $upload_error = true;
            continue;
        }

        if ($img_size > 3 * 1024 * 1024) {
            echo "Image too large: $img_name<br>";
            $upload_error = true;
            continue;
        }

        $new_img_name = time() . rand(1000, 9999) . "." . $img_ext;

        if (move_uploaded_file($img_tmp, "../../img/" . $new_img_name)) {
            $insert_img = "INSERT INTO image (img, products_id) VALUES ('$new_img_name', '$id')";
            $conect->query($insert_img);
        } else {
            echo "Failed to upload: $img_name<br>";
            $upload_error = true;
        }
    }
}

// التوجيه للصفحة بعد التعديل
if (!$upload_error) {
    header("location:../../products.php");
} else {
    echo "Some images failed to upload. Please try again.";
}
?>