<?php
// Memulai session agar bisa mengakses data session yang ada
session_start();

// Menghapus semua variabel session
$_SESSION = array();

// Menghancurkan session secara total dari server
session_destroy();

// Menghapus cookie session jika ada (opsional tapi disarankan untuk keamanan)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Mengalihkan pengguna kembali ke halaman login atau utama
header("Location: login.php"); 
exit();
?>