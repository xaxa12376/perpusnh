<?php
// File: koneksi.php
// Fungsinya hanya satu: menghubungkan PHP ke MySQL.
// File ini akan di-'include' di setiap halaman yang butuh data.

$host = "localhost";
$user = "root";
$pass = "";
$db   = "perpustakaan_db"; // Pastikan nama database sama dengan di phpMyAdmin

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Gagal terhubung ke database: " . mysqli_connect_error());
}
?>