<?php
session_start(); // Wajib ditambahkan di baris paling atas untuk membaca data login
include 'koneksi.php';

// Pastikan user sudah login sebelum bisa menyimpan artikel (Proteksi Keamanan)
if (!isset($_SESSION['user_id'])) {
    die("Gagal: Akses ditolak. Silakan login terlebih dahulu.");
}

// 1. Mengatur format tanggal otomatis sesuai instruksi server
date_default_timezone_set('Asia/Jakarta');
$hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulan = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];

$sekarang = new DateTime();
$nama_hari = $hari[$sekarang->format('w')];
$tanggal = $sekarang->format('j');
$nama_bulan = $bulan[(int) $sekarang->format('n')];
$tahun = $sekarang->format('Y');
$jam = $sekarang->format('H:i');
$hari_tanggal = "$nama_hari, $tanggal $nama_bulan $tahun | $jam";

// 2. Menangkap data dari form (id_penulis diambil dari SESSION, bukan POST lagi!)
$id_penulis = $_SESSION['user_id']; // Otomatis mengikat ke akun yang login (Bab 10 Langkah 18 Poin b)
$id_kategori = $_POST['id_kategori'];
$judul = trim($_POST['judul']);
$isi = trim($_POST['isi']);

// --- VALIDASI INPUT SISI SERVER (Poin 10.2.6 & Tambahan Keamanan) ---
if (empty($judul) || empty($isi) || empty($id_kategori)) {
    die("Gagal: Judul, Isi, dan Kategori artikel wajib diisi.");
}
if (strlen($judul) > 255) {
    die("Gagal: Judul artikel terlalu panjang (Maksimal 255 karakter).");
}

// 3. Logika Upload Gambar Artikel (Wajib)
$gambar_nama = "";
if (!empty($_FILES['gambar']['name'])) {
    $target_dir = "uploads_artikel/";
    
    // Menggunakan fungsi uniqid() agar nama file terenkripsi unik berbasis waktu hex (Poin 10.2.5 c)
    $file_extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $gambar_nama = uniqid() . '.' . $file_extension; 
    $target_file = $target_dir . $gambar_nama;

    // Validasi Ukuran Maks 2 MB (2 * 1024 * 1024 = 2097152 bytes)
    if ($_FILES['gambar']['size'] > 2097152) {
        die("Gagal: Ukuran gambar maksimal 2 MB.");
    }

    // Validasi Tipe File menggunakan finfo
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['gambar']['tmp_name']);
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/jpg'])) {
        die("Gagal: File harus berupa gambar (JPG/JPEG/PNG).");
    }

    move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file);
} else {
    die("Gagal: Gambar artikel wajib diunggah.");
}

// 4. Simpan ke database menggunakan Prepared Statements 
$stmt = $koneksi->prepare("INSERT INTO artikel (id_penulis, id_kategori, judul, isi, gambar, hari_tanggal) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iissss", $id_penulis, $id_kategori, $judul, $isi, $gambar_nama, $hari_tanggal);

if ($stmt->execute()) {
    echo "Artikel berhasil diterbitkan!";
} else {
    echo "Gagal menyimpan artikel: " . $stmt->error;
}

$stmt->close();
?>