<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "polres_bengkayang"; // ✅ nama database kamu

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
