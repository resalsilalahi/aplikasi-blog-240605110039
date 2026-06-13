<?php
include 'koneksi.php';
$res = mysqli_query($koneksi, "SELECT id, nama_kategori FROM kategori_artikel");
echo json_encode(mysqli_fetch_all($res, MYSQLI_ASSOC));
?>