<?php
$host = "localhost"; // Alamat server database
$user = "root";      // Username database
$password = "";      // Password database (kosong jika default)
$dbname = "hubungi_kami"; // Nama database

// Membuat koneksi
$conn = new mysqli($host, $user, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
