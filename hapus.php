<?php
include "koneksi.php";
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM motor WHERE id_motor='$id'");
header("Location: index.php");
?>
