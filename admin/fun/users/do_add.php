<?php
$username=$_POST["username"];
$password=$_POST["password"];
$email=$_POST["email"];
$gender=$_POST["gender"];
$br=$_POST["br"];
include("../conect.php");
$insert="INSERT INTO users( username, password, email, gender, br) VALUES ('$username','$password','$email','$gender','$br')";
$conect -> query($insert);
header("location:../../users.php");
?>