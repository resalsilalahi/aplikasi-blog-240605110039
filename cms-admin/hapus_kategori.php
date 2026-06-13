<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Gagal: Akses ditolak.");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // A. Hitung total artikel yang terikat pada kategori ini (Constraint Check)
    $stmt_check = $koneksi->prepare("SELECT COUNT(*) AS total FROM artikel WHERE id_kategori = ?");
    $stmt_check->bind_param("i", $id);
    $stmt_check->execute();
    $check = $stmt_check->get_result()->fetch_assoc();
    $stmt_check->close();

    // B. Tolak penghapusan jika masih ada artikel yang menggunakannya (Bab 10 Langkah 12 Poin c)
    if ($check['total'] > 0) {
        die("Kategori tidak dapat dihapus karena masih memiliki artikel.");
    }

    // C. Jika bersih dari artikel, jalankan query DELETE menggunakan Prepared Statements
    $stmt_del = $koneksi->prepare("DELETE FROM kategori_artikel WHERE id = ?");
    $stmt_del->bind_param("i", $id);

    if ($stmt_del->execute()) {
        echo "Kategori berhasil dihapus.";
    } else {
        echo "Gagal menghapus kategori.";
    }
    $stmt_del->close();
} else {
    echo "Gagal: ID kategori tidak valid.";
}
?>