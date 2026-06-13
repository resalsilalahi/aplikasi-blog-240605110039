<?php
include 'koneksi.php';

// Query untuk mengambil semua data penulis 
$query = "SELECT * FROM penulis ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
    <h3>Data Penulis</h3>
    <button onclick="tampilFormTambahPenulis()" style="background: #28a745; color: white; border: none; padding: 10px; cursor: pointer; border-radius: 5px;">+ Tambah Penulis</button>
</div>

<table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>FOTO</th> <th>NAMA</th> <th>USERNAME</th> <th>PASSWORD</th> <th>AKSI</th> </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) : 
            // Menampilkan foto profil atau siluet default (default.png) [cite: 251]
            $foto = !empty($row['foto']) ? 'uploads_penulis/' . $row['foto'] : 'uploads_penulis/default.png';
        ?>
        <tr>
            <td align="center">
    <?php 
    // Jika kolom foto di database tidak kosong, gunakan foto tersebut.
    // Jika kosong, gunakan default.png.
    $foto_profil = !empty($row['foto']) ? $row['foto'] : 'default.png';
    ?>
    <img src="uploads_penulis/<?= htmlspecialchars($foto_profil); ?>" 
         width="50" height="50" 
         style="border-radius: 50%; object-fit: cover; border: 1px solid #ddd;">
</td>
            <td><?= htmlspecialchars($row['nama_depan'] . ' ' . $row['nama_belakang']); ?></td>
            <td><?= htmlspecialchars($row['user_name']); ?></td>
            <td>********</td> 
            <td align="center">
                <button onclick="editPenulis(<?= $row['id']; ?>)" style="background: #007bff; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px;">Edit</button>
                <button onclick="konfirmasiHapusPenulis(<?= $row['id']; ?>)" style="background: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px;">Hapus</button>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>