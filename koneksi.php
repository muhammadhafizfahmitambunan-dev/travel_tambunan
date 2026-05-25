<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dbtravel_29";

// Pastikan nama variabelnya adalah $koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>