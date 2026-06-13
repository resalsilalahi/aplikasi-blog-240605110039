<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Gagal: Akses ditolak.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $nama_depan = trim($_POST['nama_depan']);
    $nama_belakang = trim($_POST['nama_belakang']);
    $user_name = trim($_POST['user_name']);
    $password = $_POST['password'];

    if (empty($nama_depan) || empty($nama_belakang) || empty($user_name)) {
        die("Gagal: Nama Depan, Nama Belakang, dan Username wajib diisi.");
    }

    // Validasi Keunikan Username (Mencegah username kembar di database saat diedit)
    $stmt_uniq = $koneksi->prepare("SELECT id FROM penulis WHERE user_name = ? AND id != ?");
    $stmt_uniq->bind_param("si", $user_name, $id);
    $stmt_uniq->execute();
    if ($stmt_uniq->get_result()->num_rows > 0) {
        die("Gagal: Username sudah digunakan oleh orang lain.");
    }
    $stmt_uniq->close();

    // A. Ambil nama file foto lama dari database
    $stmt_old = $koneksi->prepare("SELECT foto, password FROM penulis WHERE id = ?");
    $stmt_old->bind_param("i", $id);
    $stmt_old->execute();
    $penulis_lama = $stmt_old->get_result()->fetch_assoc();
    $foto_lama = $penulis_lama['foto'];
    $password_lama = $penulis_lama['password'];
    $stmt_old->close();

    $foto_final = $foto_lama;

    // B. Logika pengelolaan foto profil baru
    if (!empty($_FILES['foto']['name'])) {
        $file_tmp = $_FILES['foto']['tmp_name'];
        $file_size = $_FILES['foto']['size'];
        
        if ($file_size > 2097152) { die("Gagal: Ukuran foto maksimal 2 MB."); }
        
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        if (!in_array($finfo->file($file_tmp), ['image/jpeg', 'image/png', 'image/jpg'])) {
            die("Gagal: Format foto harus JPG atau PNG.");
        }

        // PROSES PEMBERSIHAN SAMPAH FOTO (Bab 10 Langkah 15 Poin b)
        // Hapus foto lama, KECUALI jika foto lama tersebut adalah file default.png
        if (!empty($foto_lama) && $foto_lama !== 'default.png' && file_exists("uploads_penulis/" . $foto_lama)) {
            unlink("uploads_penulis/" . $foto_lama);
        }

        $foto_final = uniqid() . '.' . pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($file_tmp, "uploads_penulis/" . $foto_final);
    }

    // C. Logika Penggantian Password Opsional (Bab 10 Langkah 15 Poin a)
    // Jika input password kosong, gunakan password hash lama. Jika diisi, buat hash Bcrypt baru.
    $password_final = !empty($password) ? password_hash($password, PASSWORD_BCRYPT) : $password_lama;

    // D. Eksekusi Update ke Database
    $stmt = $koneksi->prepare("UPDATE penulis SET nama_depan = ?, nama_belakang = ?, user_name = ?, password = ?, foto = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $nama_depan, $nama_belakang, $user_name, $password_final, $foto_final, $id);
    
    if ($stmt->execute()) {
        // Jika user mengedit akun dirinya sendiri yang sedang login, perbarui data session-nya secara realtime
        if ($id == $_SESSION['user_id']) {
            $_SESSION['nama_lengkap'] = $nama_depan . ' ' . $nama_belakang;
            $_SESSION['foto'] = $foto_final;
        }
        echo "Data penulis berhasil diperbarui.";
    } else {
        echo "Gagal memperbarui data penulis.";
    }
    $stmt->close();
}
?>