<?php
include("../conect.php");

$id =$_GET["id"];

$username=$_POST["username"];
$password=$_POST["password"];
$email=$_POST["email"];
$gender=$_POST["gender"];
$br=$_POST["br"];


$update="UPDATE users SET username='$username',password='$password',email='$email',gender='$gender',br='$br' WHERE id='$id'";


$conect ->query($update);
header("location:../../users.php");
?>