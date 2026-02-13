<?php
session_start(); // Memulai session

// Hapus semua variabel session
$_SESSION = array();

// Hapus cookie session jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Menghancurkan session
session_destroy();

echo "<script>alert('Anda Sudah Berhasil Logout.'); window.location.href='index.php';</script>";
exit;
?>
