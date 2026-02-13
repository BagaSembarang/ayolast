<?php
include "koneksi.php";

// Mulai session
session_start();

// Inisialisasi variabel $peringkatsiswa
$peringkatsiswa = null;
$kelas = null;
$smt = null;

if (!isset($_SESSION['username']) || strlen($_SESSION['username']) != 11 || substr($_SESSION['username'], -1) != '6') {
    // Jika tidak, redirect ke halaman login
    header("Location: index.php");
    exit();
}
// Ambil username dari session
$username = $_SESSION['username'];


// Proses pengiriman formulir
if (isset($_POST['submit'])) {

    // Handle $peringkatsiswa based on selected radio button
    $peringkatsiswa = isset($_POST['peringkatsiswa']) ? $_POST['peringkatsiswa'] : null;
    $kelas = isset($_POST['kelas']) ? $_POST['kelas'] : null;
    $tahun = isset($_POST['tahun']) ? $_POST['tahun'] : null;
    $semester = isset($_POST['semester']) ? $_POST['semester'] : null;

    // Validate that 'peringkatsiswa' is not null before inserting
    if ($peringkatsiswa !== null && $kelas !== null && $tahun !== null && $semester !== null) {
        // Determine the skor based on the selected 'peringkatsiswa'
        $skor = 0; // Default value
        if ($peringkatsiswa === "1") {
            $skor = 4;
        } elseif ($peringkatsiswa === "2") {
            $skor = 3;
        } elseif ($peringkatsiswa === "3") {
            $skor = 2;
        } elseif ($peringkatsiswa === "4/5") {
            $skor = 1;
        }
        // Proses pengunggahan berkas
        $uploadDirectory = 'uploadshasilpengisian/uploadsformprestasiakademik/';  // Directory for uploaded files

        // Check if a file was uploaded
        if ($_FILES['berkasPendukung']['error'] === UPLOAD_ERR_OK) {
            $tempFileName = $_FILES['berkasPendukung']['tmp_name'];
            $originalFileName = $_FILES['berkasPendukung']['name'];
            $uniqueFileName = uniqid() . "_" . $originalFileName;
            $uploadedFilePath = $uploadDirectory . $uniqueFileName;  // Create the full path to the uploaded file

            // Move the uploaded file to the desired directory
            if (move_uploaded_file($tempFileName, $uploadedFilePath)) {
                // File uploaded successfully

                // Insert the file location (relative path) into the database
                $query = "INSERT INTO tabel_akademik_smk2 (username, tahun, semester, peringkat, kelas, smt, berkas, skor, valid) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $koneksi->prepare($query);

                // Set 'valid' to NULL (or you can set it to a default value if needed)
                $valid = NULL;

                $stmt->bind_param("sssssssii", $_SESSION['username'], $tahun, $semester, $peringkatsiswa, $kelas, $semester, $uploadedFilePath, $skor, $valid);

                if ($stmt->execute()) {
                    // Header harus dipanggil sebelum ada output lain
                    header("Location: akademik.php");
                    exit(); // Pastikan untuk keluar dari skrip setelah mengarahkan pengguna
                } else {
                    echo "Data dan berkas berhasil diunggah.";
                    echo "Error: " . $stmt->error;
                }
            } else {
                echo "Terjadi kesalahan saat mengunggah berkas.";
            }
        } else {
            echo "Terjadi kesalahan saat mengunggah berkas.";
        }

        // Tutup koneksi ke database
        $stmt->close();
        $koneksi->close();
    } else {
        echo "Error: peringkatsiswa, kelas, tahun, atau semester belum dipilih.";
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
    <title>AKADEMIK</title>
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

        .container {
            width: 100%;
            height: 100%;
            margin: 0;
            position: relative;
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

        /* */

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

        .rectangle-button-Prestasi {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: 1px solid black;
            border-right: 2px solid black;

            font-size: 20px;
            padding: 0px 0px;
        }

        .rectangle-meti-Akademik {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: 1px solid black;
            border-right: 2px solid black;
            border-left: 1px solid black;
            font-size: 20px;
            padding: 0px 0px;
        }


        .rectangle-meti-Ikutserta {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: none;
            /* Menghapus garis pinggir tombol jika ada */
            font-size: 20px;
        }

        .rectangle-meti-Ikutserta:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        .meti {
            border: 1px solid #000;
            border-top: 0px solid black;
            border-right: 0px solid black;
            border-left: 0px solid black;
            display: flex;
        }


        .button-container {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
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

        .inputcontainer3 {
            display: flex;
            align-items: center;
            margin-bottom: 120px;
        }

        .inputcontainer3 label {
            width: 204.8px;
            /* Adjust the width as needed */
            margin-right: 10px;
            /* Add spacing between label and input */
        }

        .inputcontainer3 input,
        .inputcontainer3 select {
            flex: 1;
            padding: 5px;
            margin-bottom: 10px;
            max-width: 75%;
        }

        .inputcontainer3 select {
            margin-top: 5px;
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
            margin-left: 170px;
        }

        .outtcontainer2 {
            display: flex;
            align-items: center;
            margin-right: 50px;
            margin-bottom: 20px;
        }

        .buttonsmt2 {
            width: 100px;
            height: 37px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 10px;
            margin-left: 142px;
        }

        .tempatimage {
            margin-left: 140px;
        }

        h1 {
            font-size: 20px;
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
                <a href="organisasi.php">
                    <button class="rectangle-button">Organisasi</button>
                </a>
                <button class="rectangle-button-Prestasi">Prestasi</button>
                <a href="perform.php">
                    <button class="rectangle-button">Perform</button>
                </a>
                <a href="kegiatan.php">
                    <button class="rectangle-button">Kegiatan</button>
                </a>
                <a href="laporan.php">
                    <button class="rectangle-button">Laporan</button>
            </div>

            <div class="bottom-rectangle">

                <div class="meti">
                    <a href="#">
                        <button class="rectangle-meti-Akademik">Akademik</button>
                    </a>
                    <a href="nonakademik.php">
                        <button class="rectangle-meti-Ikutserta">Keikutsertaan Lomba</button>
                    </a>
                </div>

                <div class="button-container">
                </div>

                <form action="akademik.php" method="POST" enctype="multipart/form-data">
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
                            <label>Peringkat Siswa</label>
                            <div class="radio-container">
                                <input type="radio" id="1" name="peringkatsiswa" value="1">
                                <label for="1">1</label>
                                <input type="radio" id="2" name="peringkatsiswa" value="2">
                                <label for="2">2</label>
                                <input type="radio" id="3" name="peringkatsiswa" value="3">
                                <label for="3">3</label>
                                <input type="radio" id="4/5" name="peringkatsiswa" value="4/5">
                                <label for="4/5">4/5</label>
                            </div>
                        </div>

                        <div class="outtcontainer">
                            <br>Kelas<br>
                            <select id="kelas" name="kelas" class="buttonkelas" onchange="selectclas(this.value)">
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

                        <div class="outtcontainer2">
                            <br>Semester<br>
                            <select id="selectsmt2" name="smt" class="buttonsmt2" onchange="selectsmt2(this.value)">
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>



                        <div class="inputcontainer3">
                            <label class="file-input-label" for="berkasPendukung">Scan Berkas Pendukung</label>
                            <input class="file-input" type="file" name="berkasPendukung" id="berkasPendukung" accept=".jpeg, .jpg, .pdf, .png" max-file-size="10000000" required>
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