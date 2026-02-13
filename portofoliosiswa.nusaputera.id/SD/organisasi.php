<?php
session_start();

// Include the database connection file
include "koneksi.php";

// Inisialisasi variabel $lingkup
$lingkup = null;

if (!isset($_SESSION['username']) || strlen($_SESSION['username']) != 11 || substr($_SESSION['username'], -1) != '2') {
    // Jika tidak, redirect ke halaman login
    header("Location: index.php");
    exit();
}

    // Ambil username dari session
    $username = $_SESSION['username'];

// Proses pengiriman formulir
if (isset($_POST['submit'])) {
    // Ambil data dari formulir
    $namaOrganisasi = $_POST['namaOrganisasi'];
    $lokasiOrganisasi = $_POST['lokasi'];
    $jabatanOrganisasi = $_POST['jabatanOrganisasi'];
    $periodeOrganisasi = $_POST['periodeOrganisasi'];
    $tahun = $_POST['tahun'];
    $semester = $_POST['semester'];

    // Handle $lingkup based on selected radio button
    $lingkup = isset($_POST['lingkup']) ? $_POST['lingkup'] : null;

    // Validate that 'lingkup' is not null before inserting
    if ($lingkup !== null) {
        // Determine the skor based on the selected 'lingkup'
        $skor = 0; // Default value
        if ($lingkup === "internasional") {
            $skor = 4;
        } elseif ($lingkup === "kota_provinsi") {
            $skor = 3;
        } elseif ($lingkup === "intra_sekolah") {
            $skor = 2;
        }
        // Proses pengunggahan berkas
        $uploadDirectory = 'uploadshasilpengisian/uploadsformorganisasi/';  // Directory for uploaded files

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
                $query = "INSERT INTO tabel_organisasi_sd (username, tahun, semester, nama_organisasi, lokasi, jabatan, periode, lingkup, berkas, skor, valid)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)";
                $stmt = $koneksi->prepare($query);

                $stmt->bind_param("sssssssssii", $username, $tahun, $semester, $namaOrganisasi, $lokasiOrganisasi, $jabatanOrganisasi, $periodeOrganisasi, $lingkup, $uploadedFilePath, $skor, $valid);
                $valid = null;

                if ($stmt->execute()) {
                    // Header harus dipanggil sebelum ada output lain
                    header("Location: organisasi.php");
                    exit(); // Pastikan untuk keluar dari skrip setelah mengarahkan pengguna
                } else {
                    $alert = "Error: " . $stmt->error;
                }
            } else {
                $alert = "Terjadi kesalahan saat mengunggah berkas.";
            }
        } else {
            $alert = "Terjadi kesalahan saat mengunggah berkas.";
        }

        // Tutup koneksi ke database
        $stmt->close();
        $koneksi->close();
    } else {
        $alert = "Error: Lingkup belum dipilih.";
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
    <title>ORGANISASI</title>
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

        .radio-container {
            display: flex;
            align-items: center;
        }

        .radio-container input[type="radio"] {
            margin-right: 10px;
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

        .subjudulorganisasi {
            margin-left: 50px;
        }

        .dividerinputorganisasi {
            border-bottom: 1px solid black;
        }

        .rectangle-button-organisasi {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: 1px solid black;
            border-right: 2px solid black;
            font-size: 20px;
            padding: 0px 0px;
        }

        .tempatimage {
            margin-left: 140px;
        }

        h1 {
            font-size: 20px;
        }

        .back {
            margin-right: 250px;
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
            margin-left:30px;
        }

        .button-back a {
            color: white;
            text-decoration: none;
        }

        .button-back:hover {
            background-color: gray;
            color: #fff;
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
                    <button class="rectangle-button-organisasi">Organisasi</button>
                </a>
                <a href="kegiatan.php">
                    <button class="rectangle-button">Kegiatan</button>
                </a>
                <a href="laporan.php">
                    <button class="rectangle-button">Laporan</button>
                </a>
            </div>

            <div class="bottom-rectangle">

                <div class="dividerinputorganisasi">
                    <p class="subjudulorganisasi">Input Organisasi</p>
                </div>
                <div class="button-container">
                </div>

                <form action="organisasi.php" method="POST" enctype="multipart/form-data">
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
                            <label for="namaOrganisasi" name="namaOrganisasi">Nama Organisasi</label>
                            <input class="inputnamaorganisasi" type="text" name="namaOrganisasi" id="namaOrganisasi">
                        </div>
                        <div class="inputcontainer">
                            <label for="lokasiOrganisasi" lokasi="lokasiOrganisasi">Lokasi</label>
                            <input class="inputlokasiorganisasi" type="text" name="lokasi" id="lokasiOrganisasi">
                        </div>
                        <div class="inputcontainer">
                            <label for="jabatanOrganisasi" jabatan="jabatanOrganisasi">Jabatan</label>
                            <input type="text" name="jabatanOrganisasi" id="jabatanOrganisasi">
                        </div>
                        <div class="inputcontainer">
                            <label for="periodeOrganisasi" name="periodeOrganisasi">Periode</label>
                            <input type="text" name="periodeOrganisasi" id="periodeOrganisasi">
                        </div>
                        <div class="inputcontainer" name="lingkup">
                            <label>Lingkup</label>
                            <div class="radio-container">
                                <input type="radio" id="internasional" name="lingkup" value="internasional">
                                <label for="internasional">Internasional</label>
                                <input type="radio" id="kota_provinsi" name="lingkup" value="kota_provinsi">
                                <label for="kota_provinsi">Kota/Provinsi</label>
                                <input type="radio" id="intra_sekolah" name="lingkup" value="intra_sekolah">
                                <label for="intra_sekolah">Intra Sekolah</label>
                            </div>
                        </div>
                        <div class="inputcontainer">
                            <label class="file-input-label" for="berkasPendukung">Scan Berkas Pendukung</label>
                            <input class="file-input" type="file" name="berkasPendukung" id="berkasPendukung" accept=".jpeg, .jpg, .pdf, .png" max-file-size="10000000" required>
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

            <?php if (!empty($alert)) : ?>
            <script>
                // Menampilkan pesan alert jika variabel $alert tidak kosong
                alert("<?php echo $alert; ?>");
            </script>
            <?php endif; ?>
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