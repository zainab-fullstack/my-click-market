<?php
session_start();

$name=$_POST["name"];


$images =[];
$allow_img = ["jpg", "jpeg", "png", "gif", "webp"];

foreach ($_FILES['images']['name'] as $key => $img_name) {

// echo "<pre>";
// print_r($_FILES);
// echo "</pre>";
// exit;

    $img_tmp = $_FILES['images']['tmp_name'][$key];
    $img_size = $_FILES['images']['size'][$key];

    $img_exp = explode('.', $img_name);
    $img_ext =strtolower(end($img_exp));

    if (!in_array($img_ext, $allow_img)) {
        continue;
    }

    if ($img_size > 3 * 1024 * 1024) {
        continue; 
    }

    $new_img_name = time() . rand(1000, 9999) . "." . $img_ext;

    if (move_uploaded_file($img_tmp, "../../img/" . $new_img_name)) {
        $images[] = $new_img_name;
    } else {
        echo "failed to upload: " . $img_name;
    }


}

$errors = [];
if(empty($_POST['name'])){
    $errors['name'] = "product name required";
}if(empty($_FILES['images']['name'][0])){
    $errors['img'] = "At least one image is required";
}

// echo "<pre>";
// print_r($errors);
// echo"</pre>";

if(!empty($errors)){
    $_SESSION['errors'] = $errors;

    header("location:../../cattegry.php?action=add");

    exit();

}

include("../conect.php");
$insert="INSERT INTO cat( name,img) VALUES ('$name','')";
$conect -> query($insert);
$cat_id = $conect->insert_id;

foreach($images as $img){
$insert_img = "INSERT INTO image ( img, cat_id) VALUES ('$img','$cat_id')";
$conect->query($insert_img);
}
header("location:../../cattegry.php");
exit();

?>
