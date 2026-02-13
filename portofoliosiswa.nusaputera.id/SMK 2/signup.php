<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $hashed_password = hash('sha512', $password);

    // Tentukan nama tabel berdasarkan panjang username
    $table_name = null;
    if (strlen($username) == 11 && substr($username, -1) == '6') {
        $nisn = substr($username, 0, 10); // Ambil 10 angka pertama untuk NISN

        // Cek apakah NISN terdaftar di tabel_siswa_smk2
        $nisn_check_query = "SELECT COUNT(*) FROM tabel_siswa_smk2 WHERE nisn = ?";
        $nisn_check_stmt = $koneksi->prepare($nisn_check_query);
        if ($nisn_check_stmt) {
            $nisn_check_stmt->bind_param("s", $nisn);
            $nisn_check_stmt->execute();
            $nisn_check_stmt->bind_result($nisn_count);
            $nisn_check_stmt->fetch();
            if ($nisn_count == 0) {
                echo "<script>alert('NISN tidak terdaftar.'); window.location.href='index.php';</script>";
                exit;
            }
            $nisn_check_stmt->close();
            $table_name = "tabel_user_smk2";
        } else {
            echo "<script>alert('Prepare statement failed: " . $koneksi->error . "'); window.location.href='index.php';</script>";
            exit;
        }
    } elseif (strlen($username) == 12 && substr($username, -2) == '06') {
        $table_name = "tabel_admin_smk2";
    }

    // Cek apakah username sudah digunakan
    if ($table_name) {
        $check_user_query = "SELECT COUNT(*) FROM $table_name WHERE username = ?";
        $check_user_stmt = $koneksi->prepare($check_user_query);
        if ($check_user_stmt) {
            $check_user_stmt->bind_param("s", $username);
            $check_user_stmt->execute();
            $check_user_stmt->bind_result($user_count);
            $check_user_stmt->fetch();
            if ($user_count > 0) {
                echo "<script>alert('Username sudah digunakan.'); window.location.href='index.php';</script>";
                exit;
            }
            $check_user_stmt->close();

            // Jika semua cek lulus, masukkan data ke database
            $insert_query = "INSERT INTO $table_name (username, password) VALUES (?, ?)";
            $stmt = $koneksi->prepare($insert_query);
            if ($stmt) {
                $stmt->bind_param("ss", $username, $hashed_password);
                if ($stmt->execute()) {
                    header('Location: index.php'); // Mengarahkan kembali ke index.php
                    exit;
                } else {
                    echo "<script>alert('Terjadi kesalahan saat mendaftar akun: " . $stmt->error . "'); window.location.href='index.php';</script>";
                }
                $stmt->close();
            } else {
                echo "<script>alert('Prepare statement failed: " . $koneksi->error . "');window.location.href='index.php';</script>";
            }
        } else {
            echo "<script>alert('Prepare statement failed: " . $koneksi->error . "');window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Panjang username tidak valid atau NISN tidak terdaftar.');window.location.href='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="shortcut icon" href="image/logonusput.png" type="image/x-icon">
    <title>REGISTRASI AKUN</title>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(to bottom, #007bff, #ffffff);
            /* Kombinasi warna biru dan putih */
        }

        .card {
            width: 350px;
            margin: 0 auto;
            text-align: center;
            padding: 20px;
            background-color: #f6f8f96b;
            /* Warna latar belakang halaman */
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(173, 17, 17, 0.1);
        }

        .logonusput {
            max-width: 50%;
            height: 120px;
            /* Maintain aspect ratio */
            display: block;
            /* Center the image horizontally */
            margin: 0 auto;
        }

        #username,
        #password {
            width: 80%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
            font-size: 14px;
        }

        .inputdaftar {
            width: 60%;
            padding: 10px;
            background-color: #007bff;
            /* Warna latar belakang tombol */
            color: #fff;
            /* Warna teks tombol */
            border: none;
            border-radius: 20px;
            font-size: 16px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="card">
        <img class="logonusput" src="image/logonusput.png">
        <h2>Registrasi Akun</h2>
        <form method="post" action="signup.php">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" required>
            </div>
            <br><br>
            <div class="form-group">
                <input class="inputdaftar" type="submit" value="Daftar">
            </div>
        </form>
    </div>
</body>

</html>


