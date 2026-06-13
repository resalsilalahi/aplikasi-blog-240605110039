<?php
// Jika session belum aktif di sistem (misal saat dipanggil lewat Fetch/AJAX), jalankan session_start()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah session user_id sudah ada, jika belum ada baru tolak akses
if (!isset($_SESSION['user_id'])) {
    die("Akses ditolak. Silakan login terlebih dahulu.");
}
?>

<div style="display: flex; justify-content: center; align-items: center; min-height: calc(100vh - 160px); font-family: Arial, sans-serif;">
    <div style="max-width: 540px; width: 100%; background: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); text-align: center;">
        
        <div style="margin-bottom: 24px;">
            <div style="width: 64px; height: 64px; border-radius: 50%; background-color: #e8f5e9; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="#2e7d32" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3m10-11v11a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </div>
        </div>

        <h5 style="font-size: 20px; font-weight: 600; margin: 0 0 8px 0; color: #212529;">
            Selamat datang, <span style="color: #2e7d32;"><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
        </h5>
        <p style="color: #868e96; font-size: 13px; margin: 0 0 24px 0; line-height: 1.5;">
            Silakan pilih menu di sebelah kiri untuk mulai mengelola konten blog.
        </p>
        
        <hr style="border: 0; border-top: 1px solid #e9ecef; margin-bottom: 20px;">

        <div style="display: flex; gap: 16px; text-align: left;">
            
            <div style="flex: 1; background-color: #f8f9fa; padding: 16px; border-radius: 8px;">
                <div style="font-size: 10px; font-weight: 600; color: #adb5bd; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">
                    Login Sebagai
                </div>
                <div style="font-size: 13px; font-weight: 500; color: #212529;">
                    <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>
                </div>
            </div>

            <div style="flex: 1; background-color: #f8f9fa; padding: 16px; border-radius: 8px;">
                <div style="font-size: 10px; font-weight: 600; color: #adb5bd; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">
                    Waktu Login
                </div>
                <div style="font-size: 13px; font-weight: 500; color: #212529;">
                    <?= htmlspecialchars($_SESSION['waktu_login']); ?>
                </div>
            </div>

        </div>

    </div>
</div>