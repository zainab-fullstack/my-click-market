<?php
$name=$_POST["name"];
include("../conect.php");
$insert="INSERT INTO brand(name) VALUES ('$name')";
$conect -> query($insert);
header("location:../../brand.php");
?>