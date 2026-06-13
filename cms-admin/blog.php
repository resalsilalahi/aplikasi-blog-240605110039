<?php
include 'koneksi.php';

// 1. Menangkap parameter penyaringan kategori dari URL (jika ada)
$kategori_filter = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;

// 2. Query mengambil Artikel (Jika ada filter kategori, saring datanya)
$sql_artikel = "SELECT a.*, k.nama_kategori, p.nama_depan, p.nama_belakang 
                FROM artikel a
                JOIN kategori_artikel k ON a.id_kategori = k.id
                JOIN penulis p ON a.id_penulis = p.id";

if ($kategori_filter > 0) {
    $sql_artikel .= " WHERE a.id_kategori = $kategori_filter";
}

$sql_artikel .= " ORDER BY a.id DESC LIMIT 5"; // Batasi hanya 5 artikel terbaru
$query_artikel = mysqli_query($koneksi, $sql_artikel);

// 3. Query mengambil semua Kategori untuk widget samping
$query_kategori = mysqli_query($koneksi, "SELECT * FROM kategori_artikel ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Kami - Artikel Terbaru</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; color: #333; }
        
        /* Navbar / Header Atas */
        header { background-color: #212529; color: white; padding: 20px; text-align: center; }
        header h1 { margin: 0; font-size: 24px; font-weight: 600; }
        header p { margin: 5px 0 0 0; font-size: 13px; color: #adb5bd; }

        /* Kontainer Utama */
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; display: flex; gap: 30px; }
        
        /* Bagian Kiri: Daftar Artikel */
        .content-area { flex: 2; display: flex; flex-direction: column; gap: 25px; }
        
        /* Kartu Artikel Modern */
        .card-artikel { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e9ecef; }
        .card-img { width: 100%; height: 280px; object-fit: cover; }
        .card-body { padding: 25px; }
        .badge-kategori { display: inline-block; background-color: #e3f2fd; color: #0d6efd; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-bottom: 12px; text-decoration: none; }
        .artikel-title { margin: 0 0 10px 0; font-size: 20px; color: #212529; }
        .meta-info { font-size: 12px; color: #6c757d; margin-bottom: 15px; }
        .artikel-isi { font-size: 14px; color: #495057; line-height: 1.6; margin-bottom: 20px; text-align: justify; }

        /* Bagian Kanan: Sidebar Kategori */
        .sidebar { flex: 1; }
        .widget { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e9ecef; }
        .widget-title { margin: 0 0 15px 0; font-size: 16px; font-weight: 600; border-bottom: 2px solid #212529; padding-bottom: 8px; }
        .list-kategori { list-style: none; padding: 0; margin: 0; }
        .list-kategori li { margin-bottom: 10px; }
        .list-kategori a { text-decoration: none; color: #495057; font-size: 14px; display: flex; justify-content: space-between; padding: 8px 10px; border-radius: 5px; transition: background 0.2s; }
        .list-kategori a:hover, .list-kategori a.active { background-color: #f1f3f5; color: #0d6efd; font-weight: 600; }
        
        /* Footer */
        footer { background-color: #212529; color: #6c757d; text-align: center; padding: 15px; font-size: 12px; margin-top: 5px; }
    </style>
</head>
<body>

    <header>
        <h1>Blog Kami</h1>
        <p>Artikel terbaru seputar teknologi dan pemrograman</p>
    </header>

    <div class="container">
        
        <div class="content-area">
            <?php if (mysqli_num_rows($query_artikel) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($query_artikel)) { ?>
                    <div class="card-artikel">
                        <img src="uploads_artikel/<?= htmlspecialchars($row['gambar']); ?>" class="card-img" alt="Gambar Artikel">
                        
                        <div class="card-body">
                            <a href="blog.php?kategori=<?= $row['id_kategori']; ?>" class="badge-kategori">
                                <?= htmlspecialchars($row['nama_kategori']); ?>
                            </a>
                            
                            <h2 class="artikel-title"><?= htmlspecialchars($row['judul']); ?></h2>
                            
                            <div class="meta-info">
                                Oleh <b><?= htmlspecialchars($row['nama_depan'] . ' ' . $row['nama_belakang']); ?></b> &bull; <?= htmlspecialchars($row['hari_tanggal']); ?>
                            </div>
                            
                            <p class="artikel-isi">
                                <?= nl2br(htmlspecialchars($row['isi'])); ?>
                            </p>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div style="background: white; padding: 40px; text-align: center; border-radius: 10px; color: #6c757d;">
                    Belum ada artikel untuk kategori ini.
                </div>
            <?php } ?>
        </div>

        <div class="sidebar">
            <div class="widget">
                <h3 class="widget-title">Kategori Artikel</h3>
                <ul class="list-kategori">
                    <li>
                        <a href="blog.php" class="<?= $kategori_filter == 0 ? 'active' : ''; ?>">
                            <span>Semua Artikel</span>
                        </a>
                    </li>
                    <?php while ($kat = mysqli_fetch_assoc($query_kategori)) { ?>
                        <li>
                            <a href="blog.php?kategori=<?= $kat['id']; ?>" class="<?= $kategori_filter == $kat['id'] ? 'active' : ''; ?>">
                                <span><?= htmlspecialchars($kat['nama_kategori']); ?></span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>

    </div>

    <footer>
        &copy; 2026 Blog Kami. Seluruh hak cipta dilindungi.
    </footer>

</body>
</html>