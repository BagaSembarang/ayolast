<?php
include('koneksi.php');

session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon" href="image/logonusput.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROFIL SARAH TANIA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 100px;
            padding: 50px;
            background: linear-gradient(to bottom, #007bff, #ffffff);
            margin-top: 0;
        }

        .container {
            background: white;
            height: auto;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 20px;
            padding: 20px;
        }

        h2 {
            font-size: 15px;
        }

        .header {
            text-align: left;
            padding: 10px;
        }

        .header img {
            max-width: 50px;
            height: auto;
        }

        .photo {
            text-align: center;
            padding: 20px;
        }

        .photo img {
            width: 150px;
            height: 150px;
            /* Buat foto menjadi kotak */
            border-radius: 50%;
            margin: 0 auto;
            display: block;
            background-color: white;
            object-fit: cover;
            /* Foto akan di-crop untuk mengisi kotak */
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

        th {
            font-size: 14px;
        }

        th {
            font-size: 14px;
        }

        .name {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .score {
            text-align: center;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }


        th,
        td {
            padding: 10px;
            text-align: left;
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

        .select-container {
            display: flex;
            align-items: center;
        }

        .buttontahunakademik,
        .buttonsemester {
            margin: 0;
        }

        .select-container h3 {
            margin-right: 10px;
        }

        .buttontahunakademik {
            margin-right: 450px;
        }

        .total-score {
            margin-right: 0;
            margin-left: auto;
            margin-top: 10px;
            padding-top: 10px;
            background: #52a5ff;
            width: 140px;
            height: 30px;
            text-align: center;
            border-radius: 30px;
            border: 1px solid;
        }
    </style>
</head>

<body>
    <div class="container">
        <?php
        $nisn = $_GET['nisn'];
        $query = "SELECT * FROM tabel_siswa_smk2 WHERE nisn = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("s", $nisn);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            echo '<div class="header">';
            echo '<img src="image/logonusput.png">';
            echo '</div>';
            echo '<div class="photo">';
            echo '<img src="' . $row['foto'] . '">';
            echo '</div>';
            echo '<div class="name">';
            echo $row['nama_lengkap'];
            echo '</div>';
        }

        // Tutup koneksi
        $stmt->close();
        ?>
        <?php
        $nisn = $_GET['nisn'];
        $tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';
        $semester = isset($_GET['semester']) ? $_GET['semester'] : '';

        // Query total skor dari semua kategori
        $query_total = "SELECT 
        COALESCE(SUM(CASE WHEN table_name = 'tabel_organisasi_smk2' THEN skor ELSE 0 END), 0) as total_organisasi,
        COALESCE(SUM(CASE WHEN table_name = 'tabel_akademik_smk2' THEN skor ELSE 0 END), 0) as total_akademik,
        COALESCE(SUM(CASE WHEN table_name = 'tabel_perform_smk2' THEN skor ELSE 0 END), 0) as total_perform,
        COALESCE(SUM(CASE WHEN table_name = 'tabel_kejuaraan_smk2' THEN skor ELSE 0 END), 0) as total_kejuaraan,
        COALESCE(SUM(CASE WHEN table_name = 'tabel_kepribadian_smk2' THEN skor ELSE 0 END), 0) as total_kepribadian,
        COALESCE(SUM(CASE WHEN table_name = 'tabel_kegiatan_smk2' THEN skor ELSE 0 END), 0) as total_kegiatan
    FROM (
        SELECT 'tabel_organisasi_smk2' as table_name, skor FROM tabel_organisasi_smk2 WHERE username = concat(?,6) AND valid = 'diterima' AND tahun = ? AND semester = ?
        UNION ALL
        SELECT 'tabel_akademik_smk2' as table_name, skor FROM tabel_akademik_smk2 WHERE username = concat(?,6) AND valid = 'diterima' AND tahun = ? AND semester = ?
        UNION ALL
        SELECT 'tabel_perform_smk2' as table_name, skor FROM tabel_perform_smk2 WHERE username = concat(?,6) AND valid = 'diterima' AND tahun = ? AND semester = ?
        UNION ALL
        SELECT 'tabel_kejuaraan_smk2' as table_name, skor FROM tabel_kejuaraan_smk2 WHERE username = concat(?,6) AND valid = 'diterima' AND tahun = ? AND semester = ?
        UNION ALL
        SELECT 'tabel_kepribadian_smk2' as table_name, skor FROM tabel_kepribadian_smk2 WHERE nisn = ?
        UNION ALL
        SELECT 'tabel_kegiatan_smk2' as table_name, skor FROM tabel_kegiatan_smk2 WHERE username = concat(?,6) AND valid = 'diterima' AND tahun = ? AND semester = ?
    ) AS all_scores;
    ";


        $stmt_total = $koneksi->prepare($query_total);
        $stmt_total->bind_param("ssssssssssssssss", $nisn, $tahun, $semester, $nisn, $tahun, $semester, $nisn, $tahun, $semester, $nisn, $tahun, $semester, $nisn, $nisn, $tahun, $semester);
        $stmt_total->execute();
        $result_total = $stmt_total->get_result();

        if ($result_total->num_rows > 0) {
            $row_total = $result_total->fetch_assoc();
            $total_organisasi = $row_total['total_organisasi'];
            $total_akademik = $row_total['total_akademik'];
            $total_perform = $row_total['total_perform'];
            $total_kejuaraan = $row_total['total_kejuaraan'];
            $total_kepribadian = $row_total['total_kepribadian'];
            $total_kegiatan = $row_total['total_kegiatan'];
        
            $total_skor = $total_organisasi + $total_akademik + $total_perform + $total_kejuaraan + $total_kepribadian + $total_kegiatan;
        
            // Tampilkan total skor
            echo '<div class="score">';
            echo 'Total Skor: ' . $total_skor;
            echo '</div>';
        } else {
            echo "Tidak ada hasil yang ditemukan.";
        }

        ?>

        <div class="select-container">
            <h3>Tahun Akademik</h3>
            <select id="tahun" name="tahun" class="buttontahunakademik" onchange="selectAcademicYear(this.value)">
            </select>

            <h3>Semester</h3>
            <select id="semester" name="semester" class="buttonsemester" onchange="selectSemester(this.value)">
            <option value="Ganjil">Ganjil</option>
            <option value="Genap">Genap</option>
            </select>
        </div>

        
        <h3>Kepribadian Siswa</h3> <?php echo 'Total Skor dari Kepribadian : ' .  $total_kepribadian ?>


        <h3 class="halaman">A. Organisasi</h3>
        <div id="kegiatan-section" class="category-section">
            <table id="kegiatan-table" class="org">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Organisasi</th>
                        <th>Lokasi</th>
                        <th>Jabatan</th>
                        <th>Periode</th>
                        <th>Lingkup</th>
                        <th>Berkas Pendukung</th>
                        <th>Validasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Mendapatkan nisn dari URL
                    $nisn = $_GET['nisn'];

                    $query_siswa = "SELECT * FROM tabel_siswa_smk2 WHERE nisn = ?";
                    $stmt_siswa = $koneksi->prepare($query_siswa);
                    $stmt_siswa->bind_param("s", $nisn);

                    if ($stmt_siswa->execute()) {
                        $result_siswa = $stmt_siswa->get_result();

                        // Jika data siswa ditemukan
                        if ($result_siswa->num_rows > 0) {
                            $row_siswa = $result_siswa->fetch_assoc();

                            // Ambil nisn dari data siswa
                            $nisn = $row_siswa['nisn'];

                            // Fetch values from the URL parameters
                            $tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';
                            $semester = isset($_GET['semester']) ? $_GET['semester'] : '';

                            $query_organisasi = "SELECT * FROM tabel_organisasi_smk2 WHERE username = concat(?,6) AND tahun = ? AND semester = ? AND valid = 'diterima'";
                            $stmt_organisasi = $koneksi->prepare($query_organisasi);
                            $stmt_organisasi->bind_param("sss", $nisn, $tahun, $semester);
                            

                            if ($stmt_organisasi->execute()) {
                                $result_organisasi = $stmt_organisasi->get_result();

                                $counter = 1;

                                // Loop dan tampilkan data organisasi jika ada
                                while ($row_organisasi = $result_organisasi->fetch_assoc()) {
                                    if ($row_organisasi['valid'] != 'ditolak' && $row_organisasi['valid'] != NULL) {
                                    echo '<tr>';
                                    echo '<td>' . $counter . '</td>';
                                    echo '<td>' . $row_organisasi['nama_organisasi'] . '</td>';
                                    echo '<td>' . $row_organisasi['lokasi'] . '</td>';
                                    echo '<td>' . $row_organisasi['jabatan'] . '</td>';
                                    echo '<td>' . $row_organisasi['periode'] . '</td>';
                                    echo '<td>' . $row_organisasi['lingkup'] . '</td>';
                                    echo '<td><a href="' . $row_organisasi['berkas'] . '">Berkas Pendukung</a></td>';
                                    echo '<td>' . $row_organisasi['valid'] . '</td>';
                                    echo '</tr>';
                                    $counter++;
                                }

                            }

                                // Tutup result dan statement organisasi
                                $stmt_organisasi->close();
                            } else {
                                die("Error executing query: " . $stmt_organisasi->error);
                            }
                        }

                        // Tutup result dan statement siswa
                        $stmt_siswa->close();
                    }

                    echo 'Total Skor Poin Organisasi : ' . $total_organisasi;

                    ?>
                </tbody>
            </table>
        </div>

        <h3 class="halaman">B. Akademik</h3>
        <div id="kegiatan-section" class="category-section">
            <table id="kegiatan-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Peringkat</th>
                        <th>Kelas</th>
                        <th>Semester</th>
                        <th>Berkas Pendukung</th>
                        <th>Validasi</th>
                    </tr>
                </thead>
                <tbody class="akd">
                    <?php
                    // Mendapatkan nisn dari URL
                    $nisn = $_GET['nisn'];

                    $query_siswa = "SELECT * FROM tabel_siswa_smk2 WHERE nisn = ?";
                    $stmt_siswa = $koneksi->prepare($query_siswa);
                    $stmt_siswa->bind_param("s", $nisn);

                    if ($stmt_siswa->execute()) {
                        $result_siswa = $stmt_siswa->get_result();

                        // Jika data siswa ditemukan
                        if ($result_siswa->num_rows > 0) {
                            $row_siswa = $result_siswa->fetch_assoc();

                            // Ambil nisn dari data siswa
                            $nisn = $row_siswa['nisn'];

                            // Query untuk mengambil data organisasi berdasarkan nisn
                            $query_akademik = "SELECT * FROM tabel_akademik_smk2 WHERE username = concat(?,6) AND tahun = ? AND semester = ?";
                            $stmt_akademik = $koneksi->prepare($query_akademik);
                            $stmt_akademik->bind_param("sss", $nisn, $tahun, $semester);

                            if ($stmt_akademik->execute()) {
                                $result_akademik = $stmt_akademik->get_result();

                                $counter = 1;

                                // Loop dan tampilkan data akademik jika ada
                                while ($row_akademik = $result_akademik->fetch_assoc()) {
                                    if ($row_akademik['valid'] != 'ditolak' && $row_akademik['valid'] != NULL) {
                                    echo '<tr>';
                                    echo '<td>' . $counter . '</td>';
                                    echo '<td>' . $row_akademik['peringkat'] . '</td>';
                                    echo '<td>' . $row_akademik['kelas'] . '</td>';
                                    echo '<td>' . $row_akademik['semester'] . '</td>';
                                    echo '<td><a href="' . $row_akademik['berkas'] . '">Berkas Pendukung</a></td>';
                                    echo '<td>' . $row_akademik['valid'] . '</td>';
                                    echo '</tr>';
                                    $counter++;
                                }
                            }

                                // Tutup result dan statement akademik
                                $stmt_akademik->close();
                            }
                        }
                        // Tutup result dan statement siswa
                        $stmt_siswa->close();
                    }

                    echo 'Total Skor Poin Akademik : ' . $total_akademik;

                    ?>
                </tbody>
            </table>
        </div>

        <h3 class="halaman">C. Nonakademik</h3>
        <div id="kegiatan-section" class="category-section">
            <table id="kegiatan-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Jenis Kegiatan</th>
                        <th>Lokasi</th>
                        <th>Juara</th>
                        <th>Lingkup</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Selesai</th>
                        <th>Berkas Pendukung</th>
                        <th>Validasi</th>
                    </tr>
                </thead>
                <tbody class="nonakd">
                    <?php
                    // Mendapatkan nisn dari URL
                    $nisn = $_GET['nisn'];

                    $query_siswa = "SELECT * FROM tabel_siswa_smk2 WHERE nisn = ?";
                    $stmt_siswa = $koneksi->prepare($query_siswa);
                    $stmt_siswa->bind_param("s", $nisn);

                    if ($stmt_siswa->execute()) {
                        $result_siswa = $stmt_siswa->get_result();

                        // Jika data siswa ditemukan
                        if ($result_siswa->num_rows > 0) {
                            $row_siswa = $result_siswa->fetch_assoc();

                            // Ambil nisn dari data siswa
                            $nisn = $row_siswa['nisn'];

                            // Query untuk mengambil data organisasi berdasarkan nisn
                            $query_kejuaraan = "SELECT * FROM tabel_kejuaraan_smk2 WHERE username = concat(?,6) AND tahun = ? AND semester = ?";
                            $stmt_kejuaraan = $koneksi->prepare($query_kejuaraan);
                            $stmt_kejuaraan->bind_param("sss", $nisn, $tahun, $semester);

                            if ($stmt_kejuaraan->execute()) {
                                $result_kejuaraan = $stmt_kejuaraan->get_result();

                                $counter = 1;

                                // Loop dan tampilkan data kejuaraan jika ada
                                while ($row_kejuaraan = $result_kejuaraan->fetch_assoc()) {
                                    if ($row_kejuaraan['valid'] != 'ditolak' && $row_kejuaraan['valid'] != NULL) {
                                    echo '<tr>';
                                    echo '<td>' . $counter . '</td>';
                                    echo '<td>' . $row_kejuaraan['judul'] . '</td>';
                                    echo '<td>' . $row_kejuaraan['jenis'] . '</td>';
                                    echo '<td>' . $row_kejuaraan['lokasi'] . '</td>';
                                    echo '<td>' . $row_kejuaraan['juara'] . '</td>';
                                    echo '<td>' . $row_kejuaraan['lingkup'] . '</td>';
                                    echo '<td>' . $row_kejuaraan['waktu_m'] . '</td>';
                                    echo '<td>' . $row_kejuaraan['waktu_s'] . '</td>';
                                    echo '<td><a href="' . $row_kejuaraan['berkas'] . '">Berkas Pendukung</a></td>';
                                    echo '<td>' . $row_kejuaraan['valid'] . '</td>';
                                    echo '</tr>';
                                    $counter++;
                                }
                            }

                                // Tutup result dan statement kejuaraan
                                $stmt_kejuaraan->close();
                            }
                        }

                        // Tutup result dan statement siswa
                        $stmt_siswa->close();
                    }

                    echo 'Total Skor Poin Nonakademik : ' . $total_kejuaraan;

                    ?>
                </tbody>
            </table>
        </div>

        <h3 class="halaman">D. Perform</h3>
        <div id="kegiatan-section" class="category-section">
            <table id="kegiatan-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Perform</th>
                        <th>Jenis Perform</th>
                        <th>Lokasi</th>
                        <th>Lingkup</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Selesai</th>
                        <th>Berkas Pendukung</th>
                        <th>Validasi</th>
                    </tr>
                </thead>
                <tbody class="perf">
                    <?php
                    // Mendapatkan nisn dari URL
                    $nisn = $_GET['nisn'];

                    $query_siswa = "SELECT * FROM tabel_siswa_smk2 WHERE nisn = ?";
                    $stmt_siswa = $koneksi->prepare($query_siswa);
                    $stmt_siswa->bind_param("s", $nisn);

                    if ($stmt_siswa->execute()) {
                        $result_siswa = $stmt_siswa->get_result();

                        // Jika data siswa ditemukan
                        if ($result_siswa->num_rows > 0) {
                            $row_siswa = $result_siswa->fetch_assoc();

                            // Ambil nisn dari data siswa
                            $nisn = $row_siswa['nisn'];

                            // Query untuk mengambil data organisasi berdasarkan nisn
                            $query_perform = "SELECT * FROM tabel_perform_smk2 WHERE username = concat(?,6) AND tahun = ? AND semester = ?";
                            $stmt_perform = $koneksi->prepare($query_perform);
                            $stmt_perform->bind_param("sss", $nisn, $tahun, $semester);

                            if ($stmt_perform->execute()) {
                                $result_perform = $stmt_perform->get_result();

                                $counter = 1;

                                // Loop dan tampilkan data perform jika ada
                                while ($row_perform = $result_perform->fetch_assoc()) {
                                    if ($row_perform['valid'] != 'ditolak' && $row_perform['valid'] != NULL) {
                                    echo '<tr>';
                                    echo '<td>' . $counter . '</td>';
                                    echo '<td>' . $row_perform['judul'] . '</td>';
                                    echo '<td>' . $row_perform['jenis'] . '</td>';
                                    echo '<td>' . $row_perform['lokasi'] . '</td>';
                                    echo '<td>' . $row_perform['lingkup'] . '</td>';
                                    echo '<td>' . $row_perform['waktu_m'] . '</td>';
                                    echo '<td>' . $row_perform['waktu_s'] . '</td>';
                                    echo '<td><a href="' . $row_perform['berkas'] . '">Berkas Pendukung</a></td>';
                                    echo '<td>' . $row_perform['valid'] . '</td>';
                                    echo '</tr>';
                                    $counter++;
                                }
                            }

                                // Tutup result dan statement perform
                                $stmt_perform->close();
                            }
                        }

                        // Tutup result dan statement siswa
                        $stmt_siswa->close();
                    }

                    echo 'Total Skor Poin Perform : ' . $total_perform;

                    ?>
                </tbody>
            </table>
        </div>

        <h3 class="halaman">E. Kegiatan</h3>
        <div id="kegiatan-section" class="category-section">
            <table id="kegiatan-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Jenis Kegiatan</th>
                        <th>Lokasi</th>
                        <th>Lingkup</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Selesai</th>
                        <th>Berkas Pendukung</th>
                        <th>Validasi</th>
                    </tr>
                </thead>
                <tbody class="keg">
                    <?php
                    // Mendapatkan nisn dari URL
                    $nisn = $_GET['nisn'];

                    $query_siswa = "SELECT * FROM tabel_siswa_smk2 WHERE nisn = ?";
                    $stmt_siswa = $koneksi->prepare($query_siswa);
                    $stmt_siswa->bind_param("s", $nisn);

                    if ($stmt_siswa->execute()) {
                        $result_siswa = $stmt_siswa->get_result();

                        // Jika data siswa ditemukan
                        if ($result_siswa->num_rows > 0) {
                            $row_siswa = $result_siswa->fetch_assoc();

                            // Ambil nisn dari data siswa
                            $nisn = $row_siswa['nisn'];

                            // Query untuk mengambil data organisasi berdasarkan nisn
                            $query_kegiatan = "SELECT * FROM tabel_kegiatan_smk2 WHERE username = concat(?,6) AND tahun = ? AND semester = ?";
                            $stmt_kegiatan = $koneksi->prepare($query_kegiatan);
                            $stmt_kegiatan->bind_param("sss", $nisn, $tahun, $semester);

                            if ($stmt_kegiatan->execute()) {
                                $result_kegiatan = $stmt_kegiatan->get_result();

                                $counter = 1;

                                // Loop dan tampilkan data kegiatan jika ada
                                while ($row_kegiatan = $result_kegiatan->fetch_assoc()) {
                                    if ($row_kegiatan['valid'] != 'ditolak' && $row_kegiatan['valid'] != NULL) {
                                        echo '<tr>';
                                        echo '<td>' . $counter . '</td>';
                                        echo '<td>' . $row_kegiatan['judul_kegiatan'] . '</td>';
                                        echo '<td>' . $row_kegiatan['jenis_kegiatan'] . '</td>';
                                        echo '<td>' . $row_kegiatan['lokasi'] . '</td>';
                                        echo '<td>' . $row_kegiatan['lingkup'] . '</td>';
                                        echo '<td>' . $row_kegiatan['waktu_m'] . '</td>';
                                        echo '<td>' . $row_kegiatan['waktu_s'] . '</td>';
                                        echo '<td><a href="' . $row_kegiatan['berkas'] . '">Berkas Pendukung</a></td>';
                                        echo '<td>' . $row_kegiatan['valid'] . '</td>';
                                        echo '</tr>';
                                        $counter++;
                                    }
                                }
                                
                                // Tutup result dan statement kegiatan
                                $stmt_kegiatan->close();
                            }
                        }
                    }

                        // Tutup result dan statement siswa
                        $stmt_siswa->close();

                    echo 'Total Skor Poin Kegiatan : ' . $total_kegiatan;

                    ?>
                </tbody>
            </table>
            <div>
                <button type="button" style="background-color: grey; text-decoration:none; margin-top: 40px;margin-right: 10px; float: right;" class="button-back">
                    <a style="text-decoration:none; color: white;" href="nama.php">Kembali</a>
                </button>
                <button type="button" id="btnSearch" style="background-color: green; text-decoration:none; margin-top: 40px;margin-right: 10px; float: right;" class="button-back">
                    Pencarian
                </button>
            </div>
            </table>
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

    // Mengubah fungsi ini untuk menggunakan NISN juga
    function updateUrlParams() {
        var selectedSemester = document.getElementById('semester').value;
        var selectedTahun = document.getElementById('tahun').value.replace('/', '_');

        // Mendapatkan nilai NISN dari parameter URL
        var nisn = getParamFromUrl('nisn');

        // Membangun URL baru dengan parameter yang diupdate, termasuk NISN
        var newUrlParams = new URLSearchParams();
        newUrlParams.set('nisn', nisn);
        newUrlParams.set('tahun', selectedTahun);
        newUrlParams.set('semester', selectedSemester);
        
        // Membuat URL baru dan menetapkannya sebagai href window, menyebabkan halaman untuk reload
        window.location.href = `${window.location.pathname}?${newUrlParams.toString()}`;
    }

</script>
</html>