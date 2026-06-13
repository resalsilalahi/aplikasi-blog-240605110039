<?php
include 'koneksi.php';

// SQL JOIN untuk mengambil data dari 3 tabel sekaligus
$query = "SELECT artikel.*, 
                 penulis.nama_depan, penulis.nama_belakang, 
                 kategori_artikel.nama_kategori 
          FROM artikel
          JOIN penulis ON artikel.id_penulis = penulis.id
          JOIN kategori_artikel ON artikel.id_kategori = kategori_artikel.id
          ORDER BY artikel.id DESC";

$result = mysqli_query($koneksi, $query);
?>

<div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
    <h3>Data Artikel</h3>
    <button onclick="tampilFormTambahArtikel()" style="background: #28a745; color: white; border: none; padding: 10px; cursor: pointer; border-radius: 5px;">+ Tambah Artikel</button>
</div>

<table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>GAMBAR</th>
            <th>JUDUL</th>
            <th>KATEGORI</th>
            <th>PENULIS</th>
            <th>TANGGAL</th>
            <th>AKSI</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td align="center">
                <img src="uploads_artikel/<?= $row['gambar']; ?>" width="70" style="border-radius: 5px;">
            </td>
            <td><?= htmlspecialchars($row['judul']); ?></td>
            <td><span style="background:#e7f3ff; color:#007bff; padding:3px 8px; border-radius:15px; font-size:12px;"><?= htmlspecialchars($row['nama_kategori']); ?></span></td>
            <td><?= htmlspecialchars($row['nama_depan'] . ' ' . $row['nama_belakang']); ?></td>
            <td style="font-size: 12px; color: #666;"><?= $row['hari_tanggal']; ?></td>
            <td align="center">
                <button onclick="editArtikel(<?= $row['id']; ?>)" style="background: #007bff; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px;">Edit</button>
                <button onclick="konfirmasiHapusArtikel(<?= $row['id']; ?>)" style="background: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px;">Hapus</button>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>