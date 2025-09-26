<?php
$id = $_GET["id"];
include("../conect.php");
$delete = "DELETE FROM brand WHERE id = '$id'";
$conect -> query($delete);
header("location:../../brand.php");
?>