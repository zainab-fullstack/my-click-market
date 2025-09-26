<?php
$server_name = "localhost";
$user_db = "root";
$password_db = "";
$name_db = "myproject";
$port = 3307;

$conect = new mysqli($server_name, $user_db, $password_db, $name_db, $port);

if ($conect->connect_error) {
    die("conect failed " . $conect->connect_error);
}
?>
