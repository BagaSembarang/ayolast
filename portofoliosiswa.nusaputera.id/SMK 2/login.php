<?php
include('koneksi.php');

session_start(); // Start the session at the beginning

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Initialize $table_name to avoid undefined variable warning
    $table_name = '';

    // Menentukan tabel berdasarkan panjang username
    if (strlen($username) == 11 && substr($username, -1) == '6') {
        $table_name = 'tabel_user_smk2';
    } else if (strlen($username) == 12 && substr($username, -2) == '06') {
        $table_name = 'tabel_admin_smk2';
    }else if (strlen($username) == 15){
        $table_name = 'tabel_admin_master';
    }

    // Perform the query based on the determined table name
    if (!empty($table_name)) {
        $query = "SELECT * FROM $table_name WHERE username = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            // Assuming the password is stored securely as a SHA-512 hash, verify the password
            $row = mysqli_fetch_assoc($result);
            $stored_password = $row['password']; // Assuming the column name is 'password'
            if (hash('sha512', $password) === $stored_password) {
                // Password verified, proceed with login
                if ($table_name == 'tabel_user_smk2') {
                    $_SESSION['username'] = $username;
                    header("Location: organisasi.php");
                    exit();
                } else if ($table_name == 'tabel_admin_smk2' || $table_name == 'tabel_admin_master') {
                    header('Location: nama.php');
                    exit();
                }
            } else {
                // Password tidak sesuai, tampilkan alert dan kembali ke halaman index
                echo "<script>alert('Login Gagal. Username atau Password yang Anda masukkan salah.'); window.location = 'index.php';</script>";
            }
        } else {
            // Username tidak ditemukan, tampilkan alert dan kembali ke halaman index
            echo "<script>alert('Login Gagal. Username atau Password yang Anda masukkan salah.'); window.location = 'index.php';</script>";
        }
    } else {
        // Tabel tidak valid, tampilkan alert dan kembali ke halaman index
        echo "<script>alert('Login Gagal. Username atau Password yang Anda masukkan salah.'); window.location = 'index.php';</script>";
    }
}
?>