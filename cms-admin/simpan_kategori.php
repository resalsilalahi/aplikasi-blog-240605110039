<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Gagal: Akses ditolak.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kategori = trim($_POST['nama_kategori']);
    $keterangan = trim($_POST['keterangan']);

    if (empty($nama_kategori)) {
        die("Gagal: Nama Kategori wajib diisi.");
    }

    // ================== VALIDASI KEUNIKAN KATEGORI (Langkah 4) ==================
    // Memeriksa apakah nama kategori sudah terdaftar sebelumnya (Bab 10 Langkah 10 Poin c)
    $stmt_check = $koneksi->prepare("SELECT id FROM kategori_artikel WHERE nama_kategori = ?");
    $stmt_check->bind_param("s", $nama_kategori);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        die("Gagal: Nama kategori ini sudah ada.");
    }
    $stmt_check->close();
    // ============================================================================

    // Simpan data baru jika nama kategori terbukti unik
    $stmt = $koneksi->prepare("INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)");
    $stmt->bind_param("ss", $nama_kategori, $keterangan);

    if ($stmt->execute()) {
        echo "Kategori berhasil ditambahkan!";
    } else {
        echo "Gagal menambahkan kategori.";
    }
    $stmt->close();
}
?>