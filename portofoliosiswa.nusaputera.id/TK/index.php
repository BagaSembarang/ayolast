<?php
session_start();

// Fungsi untuk melakukan hash pada password
function hashPassword($password)
{
    return password_hash($password, PASSWORD_DEFAULT);
}

// Fungsi untuk memverifikasi password
function verifyPassword($password, $hashedPassword)
{
    return password_verify($password, $hashedPassword);
}

// Fungsi koneksi ke database
include "koneksi.php";

// Memeriksa apakah pengguna telah mengirimkan data login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validasi input
    if (!empty($_POST['username']) && !empty($_POST['password'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Melakukan query dengan prepared statements
        $query = "SELECT * FROM tabel_user_tk WHERE username = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $hashedPassword = $row['password'];

            // Memverifikasi password
            if (verifyPassword($password, $hashedPassword)) {
                header('Location: nama.php'); // Ganti 'nama.php' dengan halaman yang sesuai
                exit();
            } else {
                // Password tidak cocok, tampilkan pesan kesalahan
                $alert = "Password tidak cocok. Silakan coba lagi.";
            }
        } else {
            // Username tidak ditemukan, tampilkan pesan kesalahan
            $alert = "Username tidak ditemukan. Silakan coba lagi.";
        }
    } else {
        // Jika ada data POST yang tidak lengkap
        $alert = "Mohon lengkapi username dan password.";
    }
}

mysqli_close($koneksi);
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon" href="image/logonusput.png" type="image/x-icon">
    <link rel="stylesheet" href="styletk.css">
    <title>LOGIN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 100px;
            padding: 50px;
            background: linear-gradient(to bottom, #007bff, #ffffff);
            margin-top: 0;
        }
        .button-back {
            width: 100px;
            height: 50px;
            flex-shrink: 0;
            border-radius: 30px;
            padding: 10px 15px;
            font-size: 15px;
            cursor: pointer;
            background-color: grey;
            color: white;
            border: 2px;
            text-align: center;
            font-family: Inter;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            letter-spacing: 0.513px;
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="card-body">
            <img class="logonusput" src="image/logonusput.png">
            <form method="post" action="login.php">
                <div class="text-center mt-3">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username:</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password:</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <br><br>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                    <div class="text-center mt-3">
                        <p><a href="signup.php">Daftarkan Akun</a></p>
                    </div>

            </form>
            <div class="text-center mt-3">
            </div>
            <?php if (!empty($alert)) {
                echo "<p class='mt-3 text-center'>Login $alert. Silakan coba lagi.</p>";
            } ?>
        </div>
    </div>
<button class="button-back">
    <a href="../index.php">Kembali</a>
</button>

</body>

</html>