<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Gagal: Akses ditolak.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_depan = trim($_POST['nama_depan']);
    $nama_belakang = trim($_POST['nama_belakang']);
    $user_name = trim($_POST['user_name']);
    $password = $_POST['password'];

    // Validasi input kosong (Poin 10.2.6)
    if (empty($nama_depan) || empty($nama_belakang) || empty($user_name) || empty($password)) {
        die("Gagal: Semua field wajib diisi.");
    }

    // ================== VALIDASI KEUNIKAN USERNAME (Langkah 4) ==================
    // Memeriksa apakah username sudah ada di database (Poin 10.2.6 Poin i)
    $stmt_check = $koneksi->prepare("SELECT id FROM penulis WHERE user_name = ?");
    $stmt_check->bind_param("s", $user_name);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        // Jika ditemukan baris yang kembar, hentikan proses dan kirim pesan gagal
        die("Gagal: Username sudah digunakan oleh penulis lain.");
    }
    $stmt_check->close();
    // ============================================================================

    // Logika upload gambar profil
    $namaFoto = "default.png";
    if (!empty($_FILES['foto']['name'])) {
        $file_tmp = $_FILES['foto']['tmp_name'];
        if ($_FILES['foto']['size'] > 2097152) { die("Gagal: Ukuran foto maksimal 2 MB."); }
        
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        if (!in_array($finfo->file($file_tmp), ['image/jpeg', 'image/png', 'image/jpg'])) {
            die("Gagal: Format foto harus JPG atau PNG.");
        }

        $namaFoto = uniqid() . '.' . pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($file_tmp, "uploads_penulis/" . $namaFoto);
    }

    // Hash Password dengan Bcrypt (Materi Bab 9 & 10)
    $password_hashed = password_hash($password, PASSWORD_BCRYPT);

    // Simpan ke database
    $stmt = $koneksi->prepare("INSERT INTO penulis (nama_depan, nama_belakang, user_name, password, foto) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nama_depan, $nama_belakang, $user_name, $password_hashed, $namaFoto);

    if ($stmt->execute()) {
        echo "Penulis berhasil ditambahkan!";
    } else {
        echo "Gagal menambahkan penulis: " . $koneksi->error;
    }
    $stmt->close();
}
?>