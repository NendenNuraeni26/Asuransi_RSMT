<?php
$host = "192.168.x x";
$user = "aku";   // ganti kalau pakai user lain
$pass = "yasudah";       // ganti kalau ada password
$db   = "dbmu"; // ganti sesuai nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
