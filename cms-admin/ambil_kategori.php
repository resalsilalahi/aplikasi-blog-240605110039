<?php
include 'koneksi.php';

$query = "SELECT * FROM kategori_artikel ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
    <h3>Data Kategori Artikel</h3>
    <button onclick="tampilFormTambahKategori()" style="background: #28a745; color: white; border: none; padding: 10px; cursor: pointer; border-radius: 5px;">+ Tambah Kategori</button>
</div>

<table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>NAMA KATEGORI</th>
            <th>KETERANGAN</th>
            <th>AKSI</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
            <td><?= htmlspecialchars($row['keterangan']); ?></td>
            <td align="center">
                <button onclick="editKategori(<?= $row['id']; ?>)" style="background: #007bff; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px;">Edit</button>
                <button onclick="konfirmasiHapusKategori(<?= $row['id']; ?>)" style="background: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px;">Hapus</button>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>