<?php
$host = "localhost";   // atau 127.0.0.1
$user = "root";        // sesuaikan username MySQL
$pass = "";            // password MySQL (kosongkan kalau default)
$db   = "dadisemen"; // ganti dengan nama database kamu

$conn = new mysqli($host, $user, $pass, $db);

// cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
