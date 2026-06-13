<?php
session_start();
include 'koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    die("Gagal: Akses ditolak.");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // A. Ambil info nama file gambar artikel sebelum datanya dihapus dari DB
    $stmt_select = $koneksi->prepare("SELECT gambar FROM artikel WHERE id = ?");
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $artikel = $stmt_select->get_result()->fetch_assoc();
    $stmt_select->close();

    if ($artikel) {
        // B. Hapus data dari tabel artikel di database (Poin 10.2.2)
        $stmt_del = $koneksi->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt_del->bind_param("i", $id);
        
        if ($stmt_del->execute()) {
            // C. Setelah DB sukses terhapus, baru hapus file fisik gambar dari folder uploads (Poin 10.2.5)
            if (!empty($artikel['gambar']) && file_exists("uploads_artikel/" . $artikel['gambar'])) {
                unlink("uploads_artikel/" . $artikel['gambar']);
            }
            echo "Artikel berhasil dihapus.";
        } else {
            echo "Gagal menghapus data artikel di database.";
        }
        $stmt_del->close();
    } else {
        echo "Gagal: Data artikel tidak ditemukan.";
    }
} else {
    echo "Gagal: ID artikel tidak valid.";
}
?>