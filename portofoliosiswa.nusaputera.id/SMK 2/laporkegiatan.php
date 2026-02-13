<?php
include "koneksi.php";

// Mulai session
session_start();

// Periksa apakah pengguna sudah masuk atau belum
if (!isset($_SESSION['username']) || strlen($_SESSION['username']) != 11 || substr($_SESSION['username'], -1) != '6') {
    // Jika tidak, redirect ke halaman login
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon" href="image/logonusput.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <title>LAPORAN KEGIATAN</title>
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

        .rectangle-meti-Akademik {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            font-size: 20px;
            border: 0px solid black;
        }

        .rectangle-meti-Akademik:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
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

        .rectangle-meti-Kegiatan {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: 2px solid #000;
            /* Menghapus garis pinggir tombol jika ada */
            font-size: 20px;
        }

        .rectangle-meti-Kegiatan:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        .meti {
            border: 1px solid #000;
            display: flex;
            border-top: 0px solid black;
            border-right: 0px solid black;
            border-left: 0px solid black;
        }

        /* */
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
            max-width: 1000px;
            margin-bottom: 20px;
            margin-left: 10px;
            margin-right: 10px;
            display: flex;
            flex-direction: column;
            display: flex;
            width: 100%;
            overflow-y: auto;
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
            margin-right: 10px;
            margin-left: 30px;
        }

        .subjudulorganisasi {
            margin-left: 50px;
        }

        .dividerinputorganisasi {
            border-bottom: 1px solid black;
        }

        .rectangle-button-Laporan {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: 1px solid black;
            border-right: 2px solid black;
            border-left: 2px solid black;
            margin-right: 10px;
            /* Untuk memberi jarak antara tombol-tombol */
            font-size: 20px;
        }

        /* Additional styles for the Kegiatan section */
        #kegiatan-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        #kegiatan-table th,
        #kegiatan-table td {
            border: 1px solid black;
            /* Border lines */
            padding: 10px;
            text-align: left;
        }

        #kegiatan-table th {
            background-color: #D9D9D9;
        }

        h1 {
            font-size: 20px;
        }

        .tabeldatalaporan {
            overflow-y: auto;
            height: auto;
            max-width: 100%x;
        }

        .rectangle-button-Laporan:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        .rectangle-meti-Organisasi {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: 0px solid #000;
            /* Menghapus garis pinggir tombol jika ada */
            font-size: 20px;
        }

        .rectangle-meti-Organisasi:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        .rectangle-meti-Akademik {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: 0px solid #000;
            /* Menghapus garis pinggir tombol jika ada */
            font-size: 20px;
        }

        .rectangle-meti-Akademik:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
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

        .rectangle-meti-Kegiatan {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border-right: 2px solid black;
            /* Menghapus garis pinggir tombol jika ada */
            border-left: 2px solid black;
            border-top: 1px solid black;
            border-bottom: 1px solid black;
            font-size: 20px;
            font-size: 20px;
        }

        .rectangle-meti-Kegiatan:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        .rectangle-meti-Perform {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: none;
            font-size: 20px;
        }

        .rectangle-meti-Perform:hover {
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

        .tempatimage {
            margin-left: 140px;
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
            background-color: grey;
            color: white;
            border: 2px;
            /* Menambahkan garis batas */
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
    <figure class="tempatimage">
        <img src="image/logonusput.png" width="60" />
    </figure>

    <div class="container">
        <div class="inner-rectangle">
            <div class="top-rectangle">
                <a href="organisasi.php">
                    <button class="rectangle-button">Organisasi</button>
                </a>
                <a href="akademik.php">
                    <button class="rectangle-button">Prestasi</button>
                </a>
                <a href="perform.php">
                    <button class="rectangle-button">Perform</button>
                </a>
                <a href="kegiatan.php">
                    <button class="rectangle-button">Kegiatan</button>
                </a>
                <a href="laporan.php"></a>
                <button class="rectangle-button-Laporan">Laporan</button>
                </a>
                </a>
            </div>

            <div class="bottom-rectangle">
                <div class="meti">
                    <a href="lapororganisasi.php">
                        <button class="rectangle-meti-Organisasi">Organisasi</button>
                    </a>
                    <a href="laporakademik.php">
                        <button class="rectangle-meti-Akademik">Akademik</button>
                    </a>
                    <a href="lapornonakademik.php">
                        <button class="rectangle-meti-Ikutserta">Keikutsertaan Lomba</button>
                    </a>
                    <a href="#">
                        <button class="rectangle-meti-Kegiatan">Kegiatan</button>
                    </a>
                    <a href="laporperform.php">
                        <button class="rectangle-meti-Perform">Perform</button>
                    </a>
                </div>

                <br><br>
                <div class="select-container">
                        <h1>Tahun Akademik</h1>
                        <select id="tahun" name="tahun" class="buttontahunakademik" onchange="selectAcademicYear(this.value)">
                        </select>

                        <h1>Semester</h1>
                        <select id="semester" name="semester" class="buttonsemester" onchange="selectSemester(this.value)">
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>

                <!-- Kegiatan Section -->
                <div id="kegiatan-section" class="category-section">
                    <table id="kegiatan-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis</th>
                                <th>Kegiatan</th>
                                <th>Lingkup</th>
                                <th>Lokasi</th>
                                <th>Waktu Mulai</th>
                                <th>Waktu Selesai</th>
                                <th>Berkas</th>
                            </tr>
                        </thead>
                        <tbody class="tabeldatalaporan">
                            <tr>
                            <?php
                                function updateTable($koneksi, $username, $semester, $tahun) {
                                $query = "SELECT * FROM tabel_kegiatan_smk2 WHERE username = '$username' AND semester = '$semester' AND tahun = '$tahun'";
                                $result = $koneksi->query($query);
                                $counter = 1;

                                if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $counter . "</td>";
                                    echo "<td>" . $row['jenis_kegiatan'] . "</td>";
                                    echo "<td>" . $row['judul_kegiatan'] . "</td>";
                                    echo "<td>" . $row['lingkup'] . "</td>";
                                    echo "<td>" . $row['lokasi'] . "</td>";
                                    echo "<td>" . $row['waktu_m'] . "</td>";
                                    echo "<td>" . $row['waktu_s'] . "</td>";
                                    echo '<td><a href="' . $row['berkas'] . '">Berkas Pendukung</a></td>';
                                    echo "</tr>";
                                    $counter++;
                                }
                            } else {
                                echo "<tr><td colspan='8'>Tidak ada data yang cocok</td></tr>";
                            }
                        }

                        if (isset($_GET['semester'])) {
                            $semester = $_GET['semester'];
                            if (isset($_GET['tahun'])) {
                                $tahun = $_GET['tahun'];
                            updateTable($koneksi, $username, $semester, $tahun);
                            }
                        }

                                ?>
                    </table>
                </div>
            </div>
            <div style="width: 1024px;">
                <button type="button" style="background-color: grey; text-decoration:none; margin-top: 10px;margin-right: 10px; float: right;" class="button-back">
                    <a style="text-decoration:none; color: white;" href="organisasi.php">Kembali</a>
                </button>
            </div>
        </div>
    </div>
    </div>

</body>

<script>
    // Fungsi untuk mendapatkan nilai parameter dari URL
    function getParamFromUrl(paramName) {
        var urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(paramName);
    }

    // Fungsi untuk menyiapkan dropdown tahun dan semester
    function setupDropdowns() {
        var currentYear = new Date().getFullYear();
        var startYear = currentYear - 3;
        var endYear = currentYear + 1;

        for (var year = startYear; year <= endYear; year++) {
            var nextYear = year + 1;
            var academicYear = year + '/' + nextYear;
            var option = document.createElement('option');
            option.value = academicYear;
            option.text = academicYear;
            document.getElementById('tahun').appendChild(option);
        }

        // Mengatur dropdown untuk menampilkan tahun dan semester dari URL
        var selectedTahun = getParamFromUrl('tahun');
        var selectedSemester = getParamFromUrl('semester');
        
        if (selectedTahun) {
            document.getElementById('tahun').value = selectedTahun.replace('_', '/');
        }

        if (selectedSemester) {
            document.getElementById('semester').value = selectedSemester;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        setupDropdowns();
        
        document.getElementById('semester').addEventListener('change', function() {
            updateUrlParams();
        });

        document.getElementById('tahun').addEventListener('change', function() {
            updateUrlParams();
        });
    });

    function updateUrlParams() {
        var selectedSemester = document.getElementById('semester').value;
        var selectedTahun = document.getElementById('tahun').value.replace('/', '_');

        // Membangun URL baru dengan parameter yang diupdate
        var newUrlParams = new URLSearchParams();
        newUrlParams.set('tahun', selectedTahun);
        newUrlParams.set('semester', selectedSemester);
        
        // Membuat URL baru dan menetapkannya sebagai href window, menyebabkan halaman untuk reload
        window.location.href = `${window.location.pathname}?${newUrlParams.toString()}`;
    }
</script>
</html>