<?php
include 'koneksi.php';
$res = mysqli_query($koneksi, "SELECT id, nama_depan, nama_belakang FROM penulis");
echo json_encode(mysqli_fetch_all($res, MYSQLI_ASSOC));
?>