<?php
$host = "192.168.10.13";
$user = "teknis";   // ganti kalau pakai user lain
$pass = "rsmtuban";       // ganti kalau ada password
$db   = "asuransirs"; // ganti sesuai nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
