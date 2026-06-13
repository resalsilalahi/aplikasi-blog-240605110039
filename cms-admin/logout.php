<?php
session_start();
session_unset();
session_destroy(); // Menghapus seluruh data session (Poin 9.2.5 nomor 3) [cite: 37, 165]

header("Location: login.php?pesan=logout");
exit;
?>