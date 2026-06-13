<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Gagal: Akses ditolak.");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Mencegah menghapus diri sendiri yang sedang login (Aturan Keamanan Tambahan)
    if ($id == $_SESSION['user_id']) {
        die("Gagal: Anda tidak bisa menghapus akun Anda sendiri yang sedang digunakan.");
    }

    // A. Hitung total artikel yang ditulis oleh penulis ini (Constraint Check)
    $stmt_check = $koneksi->prepare("SELECT COUNT(*) AS total FROM artikel WHERE id_penulis = ?");
    $stmt_check->bind_param("i", $id);
    $stmt_check->execute();
    $check = $stmt_check->get_result()->fetch_assoc();
    $stmt_check->close();

    // B. Tolak penghapusan jika penulis masih mengikat data artikel (Bab 10 Langkah 16 Poin c)
    if ($check['total'] > 0) {
        die("Penulis tidak dapat dihapus karena masih memiliki artikel.");
    }

    // C. Ambil info nama file foto profil penulis sebelum datanya dihapus dari DB
    $stmt_select = $koneksi->prepare("SELECT foto FROM penulis WHERE id = ?");
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $penulis = $stmt_select->get_result()->fetch_assoc();
    $stmt_select->close();

    if ($penulis) {
        $foto_lama = $penulis['foto'];

        // D. Jalankan query hapus database
        $stmt_del = $koneksi->prepare("DELETE FROM penulis WHERE id = ?");
        $stmt_del->bind_param("i", $id);
        
        if ($stmt_del->execute()) {
            // E. Hapus file fisik foto profil, KECUALI jika fotonya adalah file default.png (Poin 10.2.5)
            if (!empty($foto_lama) && $foto_lama !== 'default.png' && file_exists("uploads_penulis/" . $foto_lama)) {
                unlink("uploads_penulis/" . $foto_lama);
            }
            echo "Data penulis berhasil dihapus.";
        } else {
            echo "Gagal menghapus data penulis di database.";
        }
        $stmt_del->close();
    } else {
        echo "Gagal: Data penulis tidak ditemukan.";
    }
} else {
    echo "Gagal: ID penulis tidak valid.";
}
?>