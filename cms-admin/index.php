<?php
session_start();
// Cek apakah session user_id sudah ada, jika belum tendang ke login.php [cite: 27, 119]
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Blog (CMS)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; display: flex; flex-direction: column; height: 100vh; }
        /* a. Bagian Atas (Header) [cite: 104] */
        header { background: #343a40; color: white; padding: 15px 20px; font-size: 1.2rem; font-weight: bold; }
        
        .main-container { display: flex; flex: 1; overflow: hidden; }
        
        /* b. Bagian Kiri (Navigasi)  */
        nav { width: 250px; background: #f8f9fa; border-right: 1px solid #dee2e6; padding: 20px; display: flex; flex-direction: column; }
        nav ul { list-style: none; padding: 0; margin: 0; }
        nav ul li { margin-bottom: 10px; }
        nav ul li a { text-decoration: none; color: #333; display: block; padding: 10px; border-radius: 5px; }
        nav ul li a:hover, nav ul li a.active { background: #e9ecef; color: #007bff; }

        /* c. Bagian Kanan (Konten)  */
        main { flex: 1; padding: 20px; overflow-y: auto; background: #fff; }
        
        /* Gaya Tambahan Komponen Profil */
        .sidebar-profile { text-align: center; padding: 15px 0; border-bottom: 1px solid #dee2e6; margin-bottom: 20px; }
        .profile-img { width: 70px; height: 70px; border-radius: 50%; object-fit: cover; border: 2px solid #007bff; }
        .profile-name { margin: 10px 0 2px 0; font-size: 14px; font-weight: bold; color: #333; }
        .login-time { color: #6c757d; font-size: 11px; display: block; margin-bottom: 12px; line-height: 1.4; }
        .btn-logout { display: inline-block; background: #dc3545; color: white; padding: 6px 16px; border-radius: 5px; text-decoration: none; font-size: 12px; font-weight: bold; transition: background 0.2s; }
        .btn-logout:hover { background: #c82333; }
    </style>
</head>
<body>

    <header>
        Sistem Manajemen Blog (CMS)
    </header>

    <div class="main-container">
        <nav>
            <div class="sidebar-profile">
                <img src="uploads_penulis/<?= htmlspecialchars($_SESSION['foto']); ?>" class="profile-img" alt="Foto Profil">
                <h4 class="profile-name"><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></h4>
                <small class="login-time">Waktu Login:<br><strong><?= htmlspecialchars($_SESSION['waktu_login']); ?></strong></small>
                <a href="logout.php" class="btn-logout">Keluar</a>
            </div>

            <ul>
                <li><a href="#" onclick="loadContent('dashboard')">Dashboard</a></li>
                <li><a href="#" onclick="loadContent('penulis')">Kelola Penulis</a></li>
                <li><a href="#" onclick="loadContent('artikel')">Kelola Artikel</a></li>
                <li><a href="#" onclick="loadContent('kategori')">Kelola Kategori Artikel</a></li>
            </ul>
        </nav>

        <main id="content-area">
            <?php include 'dashboard.php'; ?>
        </main>
    </div>

    <div id="modalPenulis" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 999; backdrop-filter: blur(2px);">
        <div style="background: white; width: 450px; margin: 60px auto; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); font-family: Arial, sans-serif;">
            <h3 id="modalTitle" style="margin-top: 0; margin-bottom: 20px; font-size: 20px; font-weight: 600; color: #212529; border-bottom: 1px solid #dee2e6; padding-bottom: 10px;">Tambah Penulis</h3>
            
            <form id="formPenulis" enctype="multipart/form-data">
                <input type="hidden" name="id" id="penulisId">
                
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 13px; font-weight: 600; color: #495057; display: block; margin-bottom: 6px;">Nama Depan</label>
                    <input type="text" name="nama_depan" id="nama_depan" required style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-size: 14px;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 13px; font-weight: 600; color: #495057; display: block; margin-bottom: 6px;">Nama Belakang</label>
                    <input type="text" name="nama_belakang" id="nama_belakang" required style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-size: 14px;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 13px; font-weight: 600; color: #495057; display: block; margin-bottom: 6px;">Username</label>
                    <input type="text" name="user_name" id="user_name" required style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-size: 14px;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 13px; font-weight: 600; color: #495057; display: block; margin-bottom: 6px;">Password</label>
                    <input type="password" name="password" id="password" required style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-size: 14px;">
                </div>
                
                <div style="margin-bottom: 25px;">
                    <label style="font-size: 13px; font-weight: 600; color: #495057; display: block; margin-bottom: 6px;">Foto Profil</label>
                    <input type="file" name="foto" id="foto" accept="image/*" style="width: 100%; font-size: 13px; color: #6c757d;">
                </div>
                
                <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #dee2e6; padding-top: 15px;">
                    <button type="button" onclick="tutupModal()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 6px; font-size: 14px; font-weight: 500;">Batal</button>
                    <button type="submit" style="background: #198754; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 6px; font-size: 14px; font-weight: 500;">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalKategori" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 1000; backdrop-filter: blur(2px);">
        <div style="background: white; width: 450px; margin: 100px auto; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); font-family: Arial, sans-serif;">
            <h3 id="titleKategori" style="margin-top: 0; margin-bottom: 20px; font-size: 20px; font-weight: 600; color: #212529; border-bottom: 1px solid #dee2e6; padding-bottom: 10px;">Tambah Kategori</h3>
            
            <form id="formKategori">
                <input type="hidden" name="id" id="kategoriId">
                
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 13px; font-weight: 600; color: #495057; display: block; margin-bottom: 6px;">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama_kategori" required style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-size: 14px;">
                </div>
                
                <div style="margin-bottom: 25px;">
                    <label style="font-size: 13px; font-weight: 600; color: #495057; display: block; margin-bottom: 6px;">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" style="width: 100%; height: 90px; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-size: 14px; resize: none; font-family: Arial, sans-serif;"></textarea>
                </div>
                
                <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #dee2e6; padding-top: 15px;">
                    <button type="button" onclick="tutupModalKategori()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 6px; font-size: 14px; font-weight: 500;">Batal</button>
                    <button type="submit" style="background: #198754; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 6px; font-size: 14px; font-weight: 500;">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalArtikel" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 998; backdrop-filter: blur(2px);">
        <div style="background: white; width: 650px; margin: 40px auto; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); font-family: Arial, sans-serif;">
            <h3 id="titleArtikel" style="margin-top: 0; margin-bottom: 20px; font-size: 20px; font-weight: 600; color: #212529; border-bottom: 1px solid #dee2e6; padding-bottom: 10px;">Tambah Artikel</h3>
            
            <form id="formArtikel" enctype="multipart/form-data">
                <input type="hidden" name="id" id="artikelId">
                
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 13px; font-weight: 600; color: #495057; display: block; margin-bottom: 6px;">Judul Artikel</label>
                    <input type="text" name="judul" id="judul_art" required style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-size: 14px;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 13px; font-weight: 600; color: #495057; display: block; margin-bottom: 6px;">Kategori</label>
                    <select name="id_kategori" id="opt_kategori" required style="width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-size: 14px; background-color: white; color: #212529;"></select>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 13px; font-weight: 600; color: #495057; display: block; margin-bottom: 6px;">Isi Artikel</label>
                    <textarea name="isi" id="isi_art" required style="width: 100%; height: 160px; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-size: 14px; font-family: Arial, sans-serif; resize: vertical;"></textarea>
                </div>
                
                <div style="margin-bottom: 25px;">
                    <label style="font-size: 13px; font-weight: 600; color: #495057; display: block; margin-bottom: 6px;">Gambar Artikel</label>
                    <input type="file" name="gambar" id="gambar_art" accept="image/*" style="width: 100%; font-size: 13px; color: #6c757d;">
                </div>
                
                <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #dee2e6; padding-top: 15px;">
                    <button type="button" onclick="tutupModalArtikel()" style="background: #6c757d; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 6px; font-size: 14px; font-weight: 500;">Batal</button>
                    <button type="submit" style="background: #198754; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 6px; font-size: 14px; font-weight: 500;">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalHapus" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 1001; backdrop-filter: blur(2px);">
        <div style="background:white; width:350px; margin:150px auto; padding:25px; border-radius:12px; text-align:center; font-family: Arial, sans-serif; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
            <img src="https://cdn-icons-png.flaticon.com/512/1214/1214428.png" width="50" style="margin-bottom:15px;">
            <h3 style="margin: 0 0 10px 0; font-size: 18px; color: #212529;">Hapus data ini?</h3> 
            <p style="color:#6c757d; font-size: 14px; margin-bottom: 20px;">Data yang dihapus tidak dapat dikembalikan.</p> 
            <input type="hidden" id="hapusId">
            <button onclick="tutupModalHapus()" style="background:#6c757d; color:white; border:none; padding:10px 20px; cursor:pointer; border-radius:6px; margin-right:10px; font-size: 14px;">Batal</button>
            <button onclick="prosesHapus()" style="background:#dc3545; color:white; border:none; padding:10px 20px; cursor:pointer; border-radius:6px; font-size: 14px;">Ya, Hapus</button>
        </div>
    </div>

    <script>
    let tipeHapus = '';

    // --- FUNGSI PENULIS ---
    function tampilFormTambahPenulis() {
        document.getElementById('formPenulis').reset();
        document.getElementById('penulisId').value = ''; 
        document.getElementById('modalPenulis').style.display = 'block';
        document.getElementById('modalTitle').innerText = 'Tambah Penulis';
        document.getElementById('password').required = true;
    }

    document.getElementById('formPenulis').onsubmit = function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const id = document.getElementById('penulisId').value;
        const url = id ? 'update_penulis.php' : 'simpan_penulis.php';

        fetch(url, { method: 'POST', body: formData })
        .then(response => response.text())
        .then(data => {
            alert(data);
            tutupModal();
            loadContent('penulis');
        });
    };

    function editPenulis(id) {
        fetch('ambil_satu_penulis.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').innerText = 'Edit Penulis';
            document.getElementById('penulisId').value = data.id;
            document.getElementById('nama_depan').value = data.nama_depan;
            document.getElementById('nama_belakang').value = data.nama_belakang;
            document.getElementById('user_name').value = data.user_name;
            document.getElementById('password').required = false; 
            document.getElementById('modalPenulis').style.display = 'block';
        });
    }

    // --- FUNGSI KATEGORI ---
    function tampilFormTambahKategori() {
        document.getElementById('formKategori').reset();
        document.getElementById('kategoriId').value = '';
        document.getElementById('modalKategori').style.display = 'block';
        document.getElementById('titleKategori').innerText = 'Tambah Kategori';
    }

    document.getElementById('formKategori').onsubmit = function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const id = document.getElementById('kategoriId').value;
        const target = id ? 'update_kategori.php' : 'simpan_kategori.php';

        fetch(target, { method: 'POST', body: formData })
        .then(res => res.text())
        .then(data => {
            alert(data);
            tutupModalKategori();
            loadContent('kategori');
        });
    };

    function editKategori(id) {
        fetch('ambil_satu_kategori.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById('titleKategori').innerText = 'Edit Kategori';
            document.getElementById('kategoriId').value = data.id;
            document.getElementById('nama_kategori').value = data.nama_kategori;
            document.getElementById('keterangan').value = data.keterangan;
            document.getElementById('modalKategori').style.display = 'block';
        });
    }

    // --- FUNGSI ARTIKEL ---
    function tampilFormTambahArtikel() {
        document.getElementById('formArtikel').reset();
        document.getElementById('artikelId').value = '';
        document.getElementById('titleArtikel').innerText = 'Tambah Artikel';
        document.getElementById('gambar_art').required = true; 
        loadDropdowns();
        document.getElementById('modalArtikel').style.display = 'block';
    }

    document.getElementById('formArtikel').onsubmit = function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const id = document.getElementById('artikelId').value;
        const target = id ? 'update_artikel.php' : 'simpan_artikel.php';

        fetch(target, { method: 'POST', body: formData })
        .then(res => res.text())
        .then(data => {
            alert(data);
            tutupModalArtikel();
            loadContent('artikel');
        });
    };

    function editArtikel(id) {
    loadDropdowns(); // Memuat daftar kategori ke select option
    
    fetch('ambil_satu_artikel.php?id=' + id)
    .then(response => response.json())
    .then(data => {
        document.getElementById('titleArtikel').innerText = 'Edit Artikel';
        document.getElementById('artikelId').value = data.id;
        
        // 🔍 Pastikan ketiga baris penugasan nilai ini menembak ID yang tepat:
        document.getElementById('judul_art').value = data.judul;
        document.getElementById('isi_art').value = data.isi;
        document.getElementById('opt_kategori').value = data.id_kategori;
        
        document.getElementById('gambar_art').required = false; 
        document.getElementById('modalArtikel').style.display = 'block';
    })
    .catch(error => console.error('Error fetching artikel:', error));
}

    function loadDropdowns() {
        
        fetch('ambil_kategori_json.php').then(res => res.json()).then(data => {
            let html = '<option value="">-- Pilih Kategori --</option>';
            data.forEach(k => html += `<option value="${k.id}">${k.nama_kategori}</option>`);
            document.getElementById('opt_kategori').innerHTML = html;
        });
    }

    // --- FUNGSI GLOBAL HAPUS ---
    function konfirmasiHapusPenulis(id) {
        tipeHapus = 'penulis';
        document.getElementById('hapusId').value = id;
        document.getElementById('modalHapus').style.display = 'block';
    }

    function konfirmasiHapusKategori(id) {
        tipeHapus = 'kategori';
        document.getElementById('hapusId').value = id;
        document.getElementById('modalHapus').style.display = 'block';
    }

    function konfirmasiHapusArtikel(id) {
        tipeHapus = 'artikel';
        document.getElementById('hapusId').value = id;
        document.getElementById('modalHapus').style.display = 'block';
    }

    function prosesHapus() {
        const id = document.getElementById('hapusId').value;
        let targetFile = '';

        if (tipeHapus === 'penulis') targetFile = 'hapus_penulis.php';
        else if (tipeHapus === 'kategori') targetFile = 'hapus_kategori.php';
        else if (tipeHapus === 'artikel') targetFile = 'hapus_artikel.php';
        
        if (targetFile) {
            fetch(targetFile + '?id=' + id)
            .then(response => response.text())
            .then(data => {
                alert(data);
                tutupModalHapus();
                loadContent(tipeHapus);
            })
            .catch(error => console.error('Error:', error));
        }
    }

    // --- FUNGSI AMBIL KONTEN ASYNC ---
    // --- FUNGSI AMBIL KONTEN ASYNC ---
// --- FUNGSI AMBIL KONTEN ASYNC (VERSI BERSIH TANPA EVAL GRAFIK) ---
function loadContent(menu) {
    const contentArea = document.getElementById('content-area');
    let url = '';

    if (menu === 'dashboard') url = 'dashboard.php';
    else if (menu === 'penulis') url = 'ambil_penulis.php';
    else if (menu === 'artikel') url = 'ambil_artikel.php';
    else if (menu === 'kategori') url = 'ambil_kategori.php';

    // Menggunakan Fetch API agar perpindahan menu tanpa reload halaman
    fetch(url)
        .then(response => response.text())
        .then(data => {
            contentArea.innerHTML = data;
        })
        .catch(error => {
            console.error('Error:', error);
            contentArea.innerHTML = '<p>Gagal memuat data.</p>';
        });
}

    // --- FUNGSI TUTUP MODAL ---
    function tutupModal() { document.getElementById('modalPenulis').style.display = 'none'; }
    function tutupModalKategori() { document.getElementById('modalKategori').style.display = 'none'; }
    function tutupModalArtikel() { document.getElementById('modalArtikel').style.display = 'none'; }
    function tutupModalHapus() { document.getElementById('modalHapus').style.display = 'none'; }
    </script>
</body>
</html>