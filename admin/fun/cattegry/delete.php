<?php
$id=$_GET["id"];
include"../conect.php";
$delete="DELETE FROM cat WHERE id='$id'";
$conect ->query($delete);
header("location:../../cattegry.php");

?>