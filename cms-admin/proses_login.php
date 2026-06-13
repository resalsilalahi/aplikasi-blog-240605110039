<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_name = trim($_POST['user_name']);
    $password = $_POST['password'];

    if (empty($user_name) || empty($password)) {
        die("Gagal: Username dan Password wajib diisi.");
    }

    // 1. Cari data penulis berdasarkan username menggunakan Prepared Statements
    $stmt = $koneksi->prepare("SELECT * FROM penulis WHERE user_name = ?");
    $stmt->bind_param("s", $user_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // 2. Verifikasi komponen password hash (Bcrypt)
        if (password_verify($password, $user['password'])) {
            
            // 3. SEBELUM DIALIHKAN: Setel data Session penting untuk Dashboard & Sidebar
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['nama_lengkap']  = $user['nama_depan'] . ' ' . $user['nama_belakang'];
            $_SESSION['foto']          = $user['foto'];
            
            // Mengatur format waktu login jam menit (H:i) untuk kartu tampilan di dashboard
            date_default_timezone_set('Asia/Jakarta');
            $_SESSION['waktu_login']   = date('H:i'); 

            // 4. BAGIAN PENGALIHAN AKUN: Tendang langsung ke index.php
            // Jangan berikan output teks/echo sebelum baris header ini agar tidak error
            header("Location: index.php");
            exit();

        } else {
            echo "Gagal: Password yang Anda masukkan salah.";
        }
    } else {
        echo "Gagal: Username tidak ditemukan.";
    }
    $stmt->close();
}
?>