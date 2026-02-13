<?php
include "koneksi.php";

session_start();

if (!isset($_SESSION['username']) || strlen($_SESSION['username']) != 11 || substr($_SESSION['username'], -1) != '1') {
    // Jika tidak, redirect ke halaman login
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tahun = isset($_POST['tahun']) ? $_POST['tahun'] : null;
    $semester = isset($_POST['semester']) ? $_POST['semester'] : null;
    $jenis_kegiatan = isset($_POST['jenis_kegiatan']) ? $_POST['jenis_kegiatan'] : null;
    $judul_kegiatan  = isset($_POST['judul_kegiatan']) ? $_POST['judul_kegiatan'] : null;
    $lingkup = isset($_POST['lingkup']) ? $_POST['lingkup'] : null;
    $lokasi = isset($_POST['lokasi']) ? $_POST['lokasi'] : null;
    $waktu_m = isset($_POST['waktu_m']) ? $_POST['waktu_m'] : null;
    $waktu_s = isset($_POST['waktu_s']) ? $_POST['waktu_s'] : null;

    if ($tahun !== null && $semester !== null && $jenis_kegiatan !== null && $judul_kegiatan !== null && $lingkup !== null && $lokasi !== null && $waktu_m !== null && $waktu_s !== null) {
        // Handle $lingkup based on selected radio button
        $lingkup = isset($_POST['lingkup']) ? $_POST['lingkup'] : null;

        // Validate that 'lingkup' is not null before inserting
        if ($lingkup !== null) {
            // Determine the skor based on the selected 'lingkup'
            $skor = 0; // Default value
            if ($lingkup === "tingkatinstitusi") {
                $skor = 4;
            } elseif ($lingkup === "lintasjenjang") {
                $skor = 3;
            } elseif ($lingkup === "dijenjangnya") {
                $skor = 2;
            }
            // File upload
            $uploadDirectory = 'uploadshasilpengisian/uploadsformkegiatan/';

            if ($_FILES['berkasPendukung']['error'] === UPLOAD_ERR_OK) {
                $originalFileName = $_FILES['berkasPendukung']['name'];
                $uniqueFileName = uniqid() . "_" . $originalFileName;
                $uploadedFilePath = $uploadDirectory . $uniqueFileName;

                if (move_uploaded_file($_FILES['berkasPendukung']['tmp_name'], $uploadedFilePath)) {
                    // SQL query
                    $query = "INSERT INTO tabel_kegiatan_tk (username, tahun, semester, jenis_kegiatan, judul_kegiatan, lingkup, lokasi, waktu_m, waktu_s, berkas, skor, valid) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)";
                    $stmt = $koneksi->prepare($query);

                    $valid = null;
                    $stmt->bind_param("ssssssssssii", $_SESSION['username'], $tahun, $semester, $jenis_kegiatan, $judul_kegiatan, $lingkup, $lokasi, $waktu_m, $waktu_s, $uploadedFilePath, $skor, $valid);


                    if ($stmt->execute()) {
                        // Header harus dipanggil sebelum ada output lain
                        header("Location: kegiatan.php");
                        exit(); // Pastikan untuk keluar dari skrip setelah mengarahkan pengguna
                    } else {
                        echo "Data dan berkas berhasil diunggah.";
                        echo "Error: " . $stmt->error;
                    }


                    $stmt->close();
                } else {
                    echo "Failed to move the uploaded file.";
                }
            } else {
                echo "Error uploading the file.";
            }

            $koneksi->close();
        } else {
            echo "Form data is incomplete.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon" href="logonusput.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <title>KEGIATAN</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>

<body>
    <figure class="tempatimage">
        <img src="logonusput.png" width="60" />
    </figure>

    <div class="container">
        <div class="inner-rectangle">
            <div class="top-rectangle">
                <a href="nonakademik.php">
                    <button class="rectangle-button">keikutsertaan Lomba</button>
                </a>
                <a href="perform.php">
                    <button class="rectangle-button">Perform</button>
                </a>
                <button class="rectangle-button-Kegiatan">Kegiatan</button>
                <a href="laporan.php">
                    <button class="rectangle-button">Laporan</button>
                </a>
            </div>

            <div class="bottom-rectangle">

                <div class="dividerinputkegiatan">
                    <p class="subjudulkegiatan">Input Kegiatan</p>
                </div>

                <div class="button-container">
                </div>
                <form action="kegiatan.php" method="POST" enctype="multipart/form-data">
                    <div class="select-container">
                        <h1>Tahun Akademik</h1>
                        <select id="Tahunakademik" name="tahun" class="buttontahunakademik" onchange="selectAcademicYear(this.value)">
                        </select>

                        <h1>Semester</h1>
                        <select id="selectSemester" name="semester" class="buttonsemester" onchange="selectSemester(this.value)">
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    <div class="category-section">
                        <br><br>

                        <div class="inputcontainer">
                            <label for="jenis">Jenis Kegiatan</label>
                            <input class="inputjenis" type="text" id="jenis" name="jenis_kegiatan">
                        </div>

                        <div class="inputcontainer">
                            <label for="namakegiatan">Nama Kegiatan</label>
                            <input class="inputnamakegiatan" type="text" id="namakegiatan" name="judul_kegiatan">
                        </div>

                        <div class="inputcontainer">
                            <label for="lokasi">Lokasi</label>
                            <input class="inputlokasi" type="text" id="lokasi" name="lokasi">
                        </div>


                        <div class="inputcontainer">
                            <label>Lingkup</label>
                            <div class="radio-container">
                                <input type="radio" id="tingkatinstitusi" name="lingkup" value="tingkatinstitusi">
                                <label for="tingkatinstitusi">Tingkat Institusi</label>
                                <input type="radio" id="lintasjenjang" name="lingkup" value="lintasjenjang">
                                <label for="lintasjenjang">Lintas Jenjang</label>
                                <input type="radio" id="dijenjangnya" name="lingkup" value="dijenjangnya">
                                <label for="dijenjangnya">Di Jenjangnya</label>
                            </div>
                        </div>

                        <div class="inputcontainer2">
                            <label for="waktu">Waktu</label>
                            <input class="waktu" type="date" id="waktu" name="waktu_m">

                            <div class="inputcontainer3">
                                <label for="waktusm">sampai dengan</label>
                                <input class="waktusm" type="date" id="waktusm" name="waktu_s">
                            </div>

                        </div>


                        <div class="inputcontainer4">
                            <label class="file-input-label" for="berkasPendukung">Scan Berkas Pendukung</label>
                            <input class="file-input" type="file" id="berkasPendukung" name="berkasPendukung">
                        </div>
                    </div>

                    <div class="d-flex bd-highlight mb-3">
                        <div class="me-auto p-2 bd-highlight update-delete-buttons">
                            <button class="button-back"><a href="logout.php">Logout</a></button>
                            <div class="p-2 bd-highlight update-delete-buttons">
                                <button class="update-button" type="submit" name="submit">Update</button>
                                <button class="delete-button" onclick="deleteData()">Delete</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

        </div>

    </div>
</body>
<script>
    // Mendapatkan tahun saat ini
    var currentYear = new Date().getFullYear();

    // Menghitung tahun awal dan akhir rentang tahun akademik
    var startYear = currentYear - 3; // Misalnya, kita mengambil 5 tahun sebelum tahun ini
    var endYear = currentYear + 1; // Kita tambahkan 1 tahun untuk mendapatkan akhir rentang

    // Menampilkan opsi rentang tahun akademik
    for (var year = startYear; year <= endYear; year++) {
        var nextYear = year + 1;
        var academicYear = year + '_' + nextYear;
        var option = document.createElement('option');
        option.value = academicYear;
        option.text = academicYear;
        document.getElementById('Tahunakademik').appendChild(option);
    }
</script>
</html>
