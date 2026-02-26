<?php
$host = 'localhost';  // Ganti jika perlu
$user = 'root';       // Ganti dengan username MySQL Anda
$pass = '';           // Ganti dengan password MySQL Anda
$dbname = 'sistem_warga_desa';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>