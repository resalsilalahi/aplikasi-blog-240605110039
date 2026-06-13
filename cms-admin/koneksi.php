<?php
// Konfigurasi database
$host     = "localhost"; // Server database
$username = "root";      // Username default phpMyAdmin
$password = "";          // Password default (kosongkan jika menggunakan XAMPP)
$database = "db_blog";   // Nama database sesuai yang kamu buat [cite: 7]

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $username, $password, $database);

// Memeriksa koneksi
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Opsional: Mengatur charset ke utf8mb4 agar sesuai dengan database [cite: 11]
mysqli_set_charset($koneksi, "utf8mb4");
?>