<?php
include "koneksi.php";

// Mulai session
session_start();

// Periksa apakah pengguna sudah masuk atau belum
if (!isset($_SESSION['username']) || strlen($_SESSION['username']) != 11 || substr($_SESSION['username'], -1) != '1') {
    // Jika tidak, redirect ke halaman login
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon" href="logonusput.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <title>LAPORAN KEGIATAN</title>
    <link rel="stylesheet" type="text/css" href="lapor.css">
</head>

<body>
    <figure class="tempatimage">
        <img src="logonusput.png" width="60" />
    </figure>

    <div class="container">
        <div class="inner-rectangle">
            <div class="top-rectangle">
                <a href="nonakademik.php">
                    <button class="rectangle-button">Keikutsertaan Lomba</button>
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
                    <a href="lapornonakademik.php">
                        <button class="rectangle-meti-Ikutserta">Keikutsertaan Lomba</button>
                    </a>
                    <a href="laporperform.php">
                        <button class="rectangle-meti-Perform">Perform</button>
                    </a>
                    <a href="#">
                        <button class="rectangle-meti-Kegiatan">Kegiatan</button>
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
                                $query = "SELECT * FROM tabel_kegiatan_tk WHERE username = '$username' AND semester = '$semester' AND tahun = '$tahun'";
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
                    <a style="text-decoration:none; color: white;" href="nonakademik.php">Kembali</a>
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