<?php
session_start();
include 'koneksi.php';

// Proteksi Keamanan: Pastikan yang mengakses adalah user yang sah
if (!isset($_SESSION['user_id'])) {
    die("Gagal: Akses ditolak.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $judul = trim($_POST['judul']);
    $id_kategori = $_POST['id_kategori'];
    $isi = trim($_POST['isi']);

    // Validasi input sisi server (Poin 10.2.6)
    if (empty($judul) || empty($isi) || empty($id_kategori)) {
        die("Gagal: Judul, Isi, dan Kategori wajib diisi.");
    }

    // A. Ambil nama file gambar lama dari database terlebih dahulu
    $stmt_old = $koneksi->prepare("SELECT gambar FROM artikel WHERE id = ?");
    $stmt_old->bind_param("i", $id);
    $stmt_old->execute();
    $result_old = $stmt_old->get_result()->fetch_assoc();
    $gambar_lama = $result_old['gambar'];
    $stmt_old->close();

    $gambar_final = $gambar_lama; // Default tetap pakai gambar lama jika tidak ada upload baru

    // B. Logika jika user mengunggah gambar baru (Poin 10.2.5)
    if (!empty($_FILES['gambar']['name'])) {
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $file_size = $_FILES['gambar']['size'];
        
        // Validasi ukuran (Maksimal 2 MB)
        if ($file_size > 2097152) { 
            die("Gagal: Ukuran file gambar maksimal 2 MB."); 
        }
        
        // Validasi tipe file dengan finfo
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file_tmp);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/jpg'])) {
            die("Gagal: Format gambar harus JPG, JPEG, atau PNG.");
        }

        // PROSES PEMBERSIHAN SAMPAH MEDIA (Bab 10 Langkah 19 Poin e)
        // Jika file lama ada di folder uploads_artikel, hapus secara permanen dari hardisk
        if (!empty($gambar_lama) && file_exists("uploads_artikel/" . $gambar_lama)) {
            unlink("uploads_artikel/" . $gambar_lama);
        }

        // Berikan nama unik baru untuk gambar yang lolos validasi
        $gambar_final = uniqid() . '.' . pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($file_tmp, "uploads_artikel/" . $gambar_final);
    }

    // C. Update data ke database menggunakan Prepared Statements
    // (Sesuai Poin 10.1 f & 19 b, id_penulis dan hari_tanggal tidak boleh berubah saat edit)
    $stmt = $koneksi->prepare("UPDATE artikel SET judul = ?, id_kategori = ?, isi = ?, gambar = ? WHERE id = ?");
    $stmt->bind_param("sissi", $judul, $id_kategori, $isi, $gambar_final, $id);
    
    if ($stmt->execute()) {
        echo "Artikel berhasil diperbarui.";
    } else {
        echo "Gagal memperbarui artikel: " . $koneksi->error;
    }
    $stmt->close();
}
?>