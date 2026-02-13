<?php
/*
include "koneksi.php";

// Mulai session
session_start();

// Periksa apakah pengguna sudah masuk atau belum
if (!isset($_SESSION['username']) || strlen($_SESSION['username']) != 12 || substr($_SESSION['username'], -2) != '06') {
    // Jika tidak, redirect ke halaman login
    echo $_SESSION['username'];
    exit();
}
*/
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #007bff, #ffffff);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        form {
            width: 850px;
            background-color: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        img {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: row;
            align-items: center;
            margin-bottom: 16px;
            width: 100%;
        }

        .form-group label {
            width: 150px;
            margin-right: 20px;
        }

        select, input {
            padding: 8px;
            box-sizing: border-box;
            width: 100%;
        }

        button {
            background-color: #4caf50;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .delete-button {
            width: 100px;
            height: 50px;
            flex-shrink: 0;
            border-radius: 30px;
            padding: 10px 15px;
            font-size: 15px;
            cursor: pointer;
            background-color: red;
            color: white;
            border: 2px;
            color: black;
            color: #FFF;
            text-align: center;
            font-family: Inter;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            letter-spacing: 0.513px;
        }
        .button-back {
            background-color: grey;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: auto;
         }
        
    </style>
    <script>
        function showAlert() {
            alert("Pendaftaran berhasil!");
        }
    </script>
</head>

<body>
<?php
include('koneksi.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $nisn = $_POST['nisn'];
    $tahunMasuk = $_POST['tahunMasuk'];
    $kelas = $_POST['kelas'];

    // Cek apakah NISN sudah terdaftar
    $nisn_check_query = "SELECT COUNT(*) FROM tabel_siswa_smk2 WHERE nisn = ?";
    $nisn_check_stmt = $koneksi->prepare($nisn_check_query);
    if ($nisn_check_stmt) {
        $nisn_check_stmt->bind_param("s", $nisn);
        $nisn_check_stmt->execute();
        $nisn_check_stmt->bind_result($nisn_count);
        $nisn_check_stmt->fetch();
        $nisn_check_stmt->close();

        if ($nisn_count > 0) {
            echo "<script>alert('NISN sudah terdaftar.'); window.location.href='tambah.php';</script>";
            exit;
        }
    } else {
        echo "Error preparing statement: " . $koneksi->error;
    }

    // Proses upload gambar
    $uploadDirectory = "uploadshasilpengisian/uploadsdatasiswa/";
    $tempFileName = $_FILES['foto']['tmp_name'];
    $originalFileName = $_FILES['foto']['name'];
    $uniqueFileName = uniqid() . "_" . $originalFileName;
    $uploadedFilePath = $uploadDirectory . $uniqueFileName;
    if (move_uploaded_file($tempFileName, $uploadedFilePath)) {
        // Insert data ke database
        $query = "INSERT INTO tabel_siswa_smk2 (nama_lengkap, tahun_masuk, kelas, nisn, foto) VALUES ('$nama', '$tahunMasuk', '$kelas', '$nisn', '$uploadedFilePath')";
        if (mysqli_query($koneksi, $query)) {
            echo "<script>showAlert();</script>";
        } else {
            echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
        }
    } else {
        echo "<script>alert('Gagal mengupload gambar.');</script>";
    }
}
?>

    <form id="siswaForm" method="post" enctype="multipart/form-data">
        <h2>Formulir Input Data Siswa Baru</h2>
        <img src="logonusput.png" alt="Logo" />

        <div class="form-group">
            <label for="nama">Nama Siswa</label>
            <input type="text" id="nama" name="nama" required>
        </div>

        <div class="form-group">
        <label for="nisn">NISN</label>
        <input type="text" id="nisn" name="nisn" required>
        </div>

        <div class="form-group">
        <label for="tahunMasuk">Tahun Masuk</label>
        <input type="text" id="tahunMasuk" name="tahunMasuk" required>
        </div>

        <div class="form-group">
        <label for="kelas">Kelas</label>
        <select id="kelas" name="kelas" required>
                <option value="X A Farmasi">X A Farmasi</option>
                <option value="X B Farmasi">X B Farmasi</option>
                <option value="X Farmasi Industri">X Farmasi Industri</option>
                <option value="X A Hotel">X A Hotel</option>
                <option value="X B Hotel">X B Hotel</option>
                <option value="XI A Farmasi">XI A Farmasi</option>
                <option value="XI B Farmasi">XI B Farmasi</option>
                <option value="XI Farmasi Industri">XI Farmasi Industri</option>
                <option value="XI A Hotel">XI A Hotel</option>
                <option value="XI B Hotel">XI B Hotel</option>
                <option value="XII A Farmasi">XII A Farmasi</option>
                <option value="XII B Farmasi">XII B Farmasi</option>
                <option value="XII C Farmasi">XII C Farmasi</option>
                <option value="XII Farmasi Industri">XII Farmasi Industri</option>
                <option value="XII Hotel">XII Hotel</option>
            </select>
        </div>

        <div class="form-group">
        <label for="foto">Foto</label>
        <input type="file" id="foto" name="foto" accept=".jpg, .jpeg, .png" required><br>
        </div>

        <button type="submit">Submit</button>
        <button class="button-back">
        <a href="nama.php">Kembali</a>
    </form>
</body>

</html>
