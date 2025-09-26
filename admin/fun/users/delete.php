<?php
$id=$_GET["id"];
include("../conect.php");
$delete="DELETE FROM users where id='$id'";
$conect ->query($delete);
header("location:../../users.php");


?>