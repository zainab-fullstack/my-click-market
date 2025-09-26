<?php
$id=$_GET["id"];
include"../conect.php";
$delete="DELETE FROM products WHERE id='$id'";
$conect ->query($delete);
header("location:../../products.php");

?>