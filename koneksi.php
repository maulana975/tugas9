<?php
$host = "localhost";
$user = "xirpl1-12"; // sesuaikan user MySQL
$pass = "0081917257";     // sesuaikan password MySQL
$db   = "db_xirpl1-12_1"; // nama database

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
