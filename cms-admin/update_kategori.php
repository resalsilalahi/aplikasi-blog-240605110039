<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama_kategori = $_POST['nama_kategori'];
$keterangan = $_POST['keterangan'];

$stmt = $koneksi->prepare("UPDATE kategori_artikel SET nama_kategori = ?, keterangan = ? WHERE id = ?");
$stmt->bind_param("ssi", $nama_kategori, $keterangan, $id);

if ($stmt->execute()) {
    echo "Kategori berhasil diperbarui!";
} else {
    echo "Gagal: " . $stmt->error;
}
$stmt->close();
?>