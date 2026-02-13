<?php
include "koneksi.php";

session_start();

if (!isset($_SESSION['username']) || strlen($_SESSION['username']) != 13 || substr($_SESSION['username'], -1) != '3') {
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
                    $query = "INSERT INTO tabel_kegiatan_smp (username, tahun, semester, jenis_kegiatan, judul_kegiatan, lingkup, lokasi, waktu_m, waktu_s, berkas, skor, valid) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)";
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
    <link rel="shortcut icon" href="image/logonusput.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <title>KEGIATAN</title>
    <style>
        html {
            align-items: center;
            justify-content: center;
            background: linear-gradient(to bottom, #007bff, #ffffff);
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        .select-container {
            display: flex;
            align-items: center;
            margin-left: 50px;
            margin-right: auto;
        }

        .buttontahunakademik {
            padding: 10px 15px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 500px;
            margin-left: 30px;
        }

        .buttonsemester {
            padding: 10px 15px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 50px;
            margin-left: 30px;
        }


        .inner-rectangle {
            width: 1024px;
            background: #F7F7F7;
            margin: 50px auto;
            margin-top: 0;
        }

        .top-rectangle {
            width: 1024px;
            height: 78px;
            background: #D9D9D9;
            border: 1px solid #000;
            display: flex;
        }

        .bottom-rectangle {
            width: 1024px;
            height: 600px;
            flex-shrink: 0;
            border: 1px solid #000;
            background: rgba(217, 217, 217, 0.00);
            position: relative;
        }

        .rectangle-button {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: none;
            font-size: 20px;
            padding: 0px 0px;
        }

        .rectangle-button:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        .rectangle-button-Kegiatan {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: 1px solid black;
            border-right: 2px solid black;
            border-left: 2px solid black;
            font-size: 20px;
            padding: 0px 0px;
        }

        .button-container {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .container {
            width: 100%;
            height: 100%;
            margin: 0;
            position: relative;
        }

        .button {
            padding: 10px 15px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 10px;
        }

        .button-selected {
            background-color: #3498db;
            color: #fff;
        }

        .category-section {
            max-width: 1204.8px;
            margin-bottom: 20px;
            margin-left: 50px;
            display: flex;
            flex-direction: column;
        }

        .inputcontainer {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .inputcontainer label {
            width: 204.8px;
            /* Adjust the width as needed */
            margin-right: 10px;
            /* Add spacing between label and input */
        }

        .inputcontainer input,
        .inputcontainer select {
            flex: 1;
            padding: 5px;
            margin-bottom: 10px;
            max-width: 75%;
        }

        .inputcontainer select {
            margin-top: 5px;
        }

        .category-section .file-input-label {
            display: block;
            margin-top: 5px;
        }

        .category-section .file-input {
            margin-top: 5px;
            border: 1px solid black;
        }


        .update-delete-buttons {
            display: flex;
            justify-content: flex-end;
            margin-top: 10px;
            margin: 0 auto;
            margin-right: 12px;
        }

        .update-button {
            width: 100px;
            height: 50px;
            flex-shrink: 0;
            border-radius: 30px;
            padding: 10px 15px;
            font-size: 15px;
            cursor: pointer;
            background-color: #3498db;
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
            margin-right: 10px;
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

        .inputcontainer2 {
            display: flex;
            align-items: center;
            margin-bottom: 10px;

        }

        .inputcontainer2 label {
            width: 204.8px;
            /* Adjust the width as needed */
            margin-right: 10px;
            /* Add spacing between label and input */
        }

        .inputcontainer3 {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            margin-left: 40px;
        }

        .inputcontainer3 label {
            width: 140px;
            /* Adjust the width as needed */
            margin-right: 10px;
            /* Add spacing between label and input */
        }

        .outtcontainer {
            display: flex;
            align-items: center;
            margin-right: 50px;
            margin-bottom: 20px;
        }

        .buttonkelas {
            width: 100px;
            height: 37px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 70px;
            margin-left: 175px;
        }

        .outtcontainer2 {
            display: flex;
            align-items: center;
            margin-right: 50px;
            margin-bottom: 20px;
        }

        .buttonsemester2 {
            width: 100px;
            height: 37px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 10px;
            margin-left: 152px;
        }

        .tempatimage {
            margin-left: 140px;
        }

        .subjudulkegiatan {
            margin-left: 50px;
        }

        .dividerinputkegiatan {
            border-bottom: 1px solid black;
        }

        h1 {
            font-size: 20px;
        }

        #tombolbacknya {
            width: 30px;
            height: auto;
            top: 0;
            left: 0;
            margin-top: 18px;
            margin-left: 18px;
        }

        .button-back {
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
            /* Menambahkan garis batas */
            text-align: center;
            font-family: Inter;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            letter-spacing: 0.513px;
        }

        .button-back a {
            color: white;
            text-decoration: none;
        }

        .button-back:hover {
            background-color: gray;
            color: #fff;
        }

        .inputcontainer4 {
            display: flex;
            align-items: center;
            margin-bottom: 50px;
        }

        .inputcontainer4 label {
            width: 204.8px;
            /* Adjust the width as needed */
            margin-right: 10px;
            /* Add spacing between label and input */
        }

        .inputcontainer4 input,
        .inputcontainer4 select {
            flex: 1;
            padding: 5px;
            margin-bottom: 10px;
            max-width: 75%;
        }

        .inputcontainer4 select {
            margin-top: 5px;
        }

    </style>
</head>


<body>
    <figure class="tempatimage">
        <img src="image/logonusput.png" width="60" />
    </figure>

    <div class="container">
        <div class="inner-rectangle">
            <div class="top-rectangle">
                <a href="akademik.php">
                    <button class="rectangle-button">Prestasi</button>
                </a>
                <a href="perform.php">
                    <button class="rectangle-button">Perform</button>
                </a>
                <a href="organisasi.php">
                    <button class="rectangle-button">Organisasi</button>
                </a>
                <a href="kegiatan.php">
                    <button class="rectangle-button-Kegiatan">Kegiatan</button>
                </a>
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