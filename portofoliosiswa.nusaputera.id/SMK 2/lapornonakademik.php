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
    <title>LAPORAN NON AKADEMIK</title>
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
            margin-right: 10px;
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

        .rectangle-button {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: none;
            /* Menghapus garis pinggir tombol jika ada */
            font-size: 20px;
        }

        .rectangle-button:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        .rectangle-button-Laporan {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: 1px solid #000;
            /* Menghapus garis pinggir tombol jika ada */
            font-size: 20px;
            border-left: 2px solid black;
        }

        .rectangle-button-Laporan:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        .rectangle-meti-organisasi {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: 0px solid #000;
            /* Menghapus garis pinggir tombol jika ada */
            font-size: 20px;
        }

        .rectangle-meti-organisasi:hover {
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
            border: none;
            /* Menghapus garis pinggir tombol jika ada */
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
            border-right: 2px solid black;
            /* Menghapus garis pinggir tombol jika ada */
            border-left: 2px solid black;
            border-top: 1px solid black;
            border-bottom: 1px solid black;
            font-size: 20px;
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

        .tabeldatalaporan {
            overflow-y: auto;
            height: auto;
            max-width: 100%x;
        }

        .bodytable {
            display: flex;
            width: 100%;
            height: 500px;
            overflow-y: auto;

        }

        .rectangle-meti-Organisasi,
        .rectangle-meti-Akademik,
        .rectangle-meti-Kegiatan,
        .rectangle-meti-Perform {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: none;
            font-size: 20px;
        }

        .rectangle-meti-Ikutserta {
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
        }

        .rectangle-meti-Organisasi:hover,
        .rectangle-meti-Akademik:hover,
        .rectangle-meti-Ikutserta:hover,
        .rectangle-meti-Kegiatan:hover,
        .rectangle-meti-Perform:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        /* */
        .rectangle-meti-Akademik:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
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

        table {

            width: 80%;
            border-collapse: collapse;
            margin: 0 auto;
            font-size: 16px;
            /* Perbesar font dalam tabel */
            border: 2px solid #000;
            /* Perbesar batas tabel */
            border-spacing: 0;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 10px;
            text-align: center;
            height: 40px;
            /* Perbesar tinggi sel dalam tabel */
        }

        tr:nth-child(odd) {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #fff;
        }

        .tabeldatalaporan {
            overflow-y: auto;
            height: auto;
            max-width: 100%x;
        }

        .bodytable {
            display: flex;
            width: 100%;
            height: 500px;
            overflow-y: auto;

        }

        #tombolbacknya {
            width: 30px;
            height: auto;
            top: 0;
            left: 0;
            margin-top: 18px;
            margin-left: 18px;
        }
    </style>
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
                    <a href="laporkegiatan.php">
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

                <div id="kegiatan-section" class="category-section">
                    <table id="kegiatan-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Kegiatan</th>
                                <th>Jenis Kegiatan</th>
                                <th>Lokasi</th>
                                <th>Lingkup</th>
                                <th>Juara</th>
                                <th>Waktu Mulai</th>
                                <th>Waktu Selesai</th>
                                <th>Berkas</th>
                            </tr>
                        </thead>
                        <tbody class="tabeldatalaporan">
                        <?php
                            function updateTable($koneksi, $username, $semester, $tahun) {
                            $query = "SELECT * FROM tabel_kejuaraan_smk2 WHERE username = '$username' AND semester = '$semester' AND tahun = '$tahun'";
                            $result = $koneksi->query($query);
                            $counter = 1;

                            if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $counter . "</td>";
                                echo "<td>" . $row['judul'] . "</td>";
                                echo "<td>" . $row['jenis'] . "</td>";
                                echo "<td>" . $row['lokasi'] . "</td>";
                                echo "<td>" . $row['lingkup'] . "</td>";
                                echo "<td>" . $row['juara'] . "</td>";
                                echo "<td>" . $row['waktu_m'] . "</td>";
                                echo "<td>" . $row['waktu_s'] . "</td>";
                                echo '<td><a href="' . $row['berkas'] . '">Berkas Pendukung</a></td>';
                                echo "</tr>";
                                $counter++;
                            }
                        } else {
                            echo "<tr><td colspan='9'>Tidak ada data yang cocok</td></tr>";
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
                        </tbody>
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