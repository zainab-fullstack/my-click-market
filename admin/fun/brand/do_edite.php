<?php
include("../conect.php");

$id =$_GET["id"];

$name=$_POST["name"];


$update="UPDATE brand SET name='$name' WHERE id='$id'";


$conect ->query($update);
header("location:../../brand.php");
?>