<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "arsipku";

$koneksi = mysqli_connect($host, $user, $pass, $db);
$conn = $koneksi;

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>