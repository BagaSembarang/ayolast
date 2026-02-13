<?php
include "koneksi.php";

// Mulai session
session_start();

// Fetch data from the database
$query = "SELECT nisn, nama_lengkap FROM tabel_siswa_smk2";
$result = $koneksi->query($query);

$names = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $nisn = $row['nisn'];
        $name = $row['nama_lengkap'];
        $names[] = array('nisn' => $nisn, 'name' => $name);
    }
}

// Proses tolak organisasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_organisasi'])) {
    $id_organisasi = $_POST['id_organisasi'];
    $query = "UPDATE tabel_organisasi_smk2 SET valid = 'ditolak' WHERE id_organisasi = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_organisasi);

    if ($stmt->execute()) {
        echo "Tindakan Tolak berhasil!";
    } else {
        echo "Tindakan Tolak gagal!";
    }
    $stmt->close();
}

// Proses terima organisasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_organisasi'])) {
    $id_organisasi = $_POST['id_organisasi'];
    $query = "UPDATE tabel_organisasi_smk2 SET valid = 'diterima' WHERE id_organisasi = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_organisasi);

    if ($stmt->execute()) {
        echo "Tindakan Terima berhasil!";
    } else {
        echo "Tindakan Terima gagal!";
    }
    $stmt->close();
}

// Proses tolak akademik
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_akademik'])) {
    $id_akademik = $_POST['id_akademik'];
    $query = "UPDATE tabel_akademik_smk2 SET valid = 'ditolak' WHERE id_akademik = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_akademik);

    if ($stmt->execute()) {
        echo "Tindakan Tolak berhasil!";
    } else {
        echo "Tindakan Tolak gagal!";
    }
    $stmt->close();
}

// Proses terima akademik
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_akademik'])) {
    $id_akademik = $_POST['id_akademik'];
    $query = "UPDATE tabel_akademik_smk2 SET valid = 'diterima' WHERE id_akademik = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_akademik);

    if ($stmt->execute()) {
        echo "Tindakan Terima berhasil!";
    } else {
        echo "Tindakan Terima gagal!";
    }
    $stmt->close();
}

// Proses tolak kejuaraan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_kejuaraan'])) {
    $id_kejuaraam = $_POST['id_kejuaraan'];
    $query = "UPDATE tabel_kejuaraan_smk2 SET valid = 'ditolak' WHERE id_kejuaraan = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_kejuaraan);

    if ($stmt->execute()) {
        echo "Tindakan Tolak berhasil!";
    } else {
        echo "Tindakan Tolak gagal!";
    }
    $stmt->close();
}

// Proses terima kejuaraan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_kejuaraan'])) {
    $id_kejuaraan = $_POST['id_kejuaraan'];
    $query = "UPDATE tabel_kejuaraan_smk2 SET valid = 'diterima' WHERE id_kejuaraan = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_kejuaraan);

    if ($stmt->execute()) {
        echo "Tindakan Terima berhasil!";
    } else {
        echo "Tindakan Terima gagal!";
    }
    $stmt->close();
}

// Proses tolak perform
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_perform'])) {
    $id_kejuaraam = $_POST['id_perform'];
    $query = "UPDATE tabel_perform_smk2 SET valid = 'ditolak' WHERE id_perform = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_perform);

    if ($stmt->execute()) {
        echo "Tindakan Tolak berhasil!";
    } else {
        echo "Tindakan Tolak gagal!";
    }
    $stmt->close();
}

// Proses terima perform
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_perform'])) {
    $id_kejuaraan = $_POST['id_perform'];
    $query = "UPDATE tabel_perform_smk2 SET valid = 'diterima' WHERE id_perform = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_perform);

    if ($stmt->execute()) {
        echo "Tindakan Terima berhasil!";
    } else {
        echo "Tindakan Terima gagal!";
    }
    $stmt->close();
}

// Proses tolak kegiatan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_perform'])) {
    $id_kejuaraam = $_POST['id_perform'];
    $query = "UPDATE tabel_perform_smk2 SET valid = 'ditolak' WHERE id_perform = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_perform);

    if ($stmt->execute()) {
        echo "Tindakan Tolak berhasil!";
    } else {
        echo "Tindakan Tolak gagal!";
    }
    $stmt->close();
}

// Proses terima kegiatan hehe
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_perform'])) {
    $id_kejuaraan = $_POST['id_perform'];
    $query = "UPDATE tabel_perform_smk2 SET valid = 'diterima' WHERE id_perform = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id_perform);

    if ($stmt->execute()) {
        echo "Tindakan Terima berhasil!";
    } else {
        echo "Tindakan Terima gagal!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="shortcut icon" href="image/logonusput.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sarah Tania</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 80px;
            padding: 50px;
            background: linear-gradient(to bottom, #007bff, #ffffff);
            margin-top: 40px;
        }

        .container {
            background: white;
            height: auto;
            /* Set height to auto to accommodate the content inside the table */
            border: 1px solid #ddd;
            border-radius: 5px;
            padding-left: 10px;
            padding-right: 10px;
            padding-top: 10px;
        }

         .header {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            margin-left: 20px;
            margin-right: 20px;
        }

        .logo {
            justify-content: flex-start;
            margin-right: auto;
        }

        .header-text {
            display: flex;
            align-items: center;
            margin-left: 650px;
        }

        .header-text p {
            margin-right: 20px;
            padding: 20px;
        }

        .logo img {
            width: 50px;
            height: auto;
        }

        .header-text img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }

        .table-container {
            width: 95%;
            /* Set the width to 100% to fit the container */
            margin: 0 auto;
            overflow-x: auto;
            /* Add horizontal scroll if needed */
        }

        table {
            width: 95%;
            /* Set the width to 100% to fit the container */
            border-collapse: collapse;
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

        .button-container {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .halaman {
            margin-left: 30px;
        }

        .profil {
            border-radius: 50%;
        }

        .terima {
            background-color: deepskyblue;
        }

        .tolak {
            background-color: red;
            margin-right: 5px;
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            echo '<div class="logo">';
            echo '<img src="image/logonusput.png">';
            echo '</div>';
            echo '<div class="header-text">';
            echo $row['nama_lengkap'];
            echo '&nbsp';
            echo '<img src="' . $row['foto'] . '">';
            echo '</div>';
            echo '</div>';
        }
        $stmt->close();
        ?>
        
       <h3 class="halaman">A. Akademik</h3>
        <table class="halaman">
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

                        // Query untuk mengambil data akademik berdasarkan nisn
                        $query_akademik = "SELECT * FROM tabel_akademik_smk2 WHERE username = concat(?,6)";
                        $stmt_akademik = $koneksi->prepare($query_akademik);
                        $stmt_akademik->bind_param("s", $nisn);

                        if ($stmt_akademik->execute()) {
                            $result_akademik = $stmt_akademik->get_result();

                            $counter = 1;

                            // Loop dan tampilkan data akademik jika ada
                            while ($row_akademik = $result_akademik->fetch_assoc()) {
                                if ($row_akademik['valid'] === NULL) {
                                echo '<tr>';
                                echo '<td>' . $counter . '</td>';
                                echo '<td>' . $row_akademik['peringkat'] . '</td>';
                                echo '<td>' . $row_akademik['kelas'] . '</td>';
                                echo '<td>' . $row_akademik['semester'] . '</td>';
                                echo '<td><a href="' . $row_akademik['berkas'] . '">Berkas Pendukung</a></td>';
                                echo '<td>';
                                echo '<div class="button-container">';
                                // Jika Anda ingin menambahkan tindakan Tolak dan Terima di sini, Anda dapat melakukannya
                                // Gantilah "tindakanAkademik" dengan fungsi yang sesuai
                                echo '<button type="button" class="tolak" onclick="tindakanAkademik(' . $row_akademik['id_akademik'] . ', \'ditolak\')">Tolak</button>';
                                echo '<button type="button" class="terima" onclick="tindakanAkademik(' . $row_akademik['id_akademik'] . ', \'diterima\')">Terima</button>';
                                echo '</div>';
                                echo '</tr>';
                                $counter++;
                                }
                            }
                        }
                    }
                }
                // Tutup koneksi hanya satu kali, di akhir kode
                ?>
            </tbody>
        </table>

        <h3 class="halaman">B. Non Akademik</h3>
        <table class="halaman">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kegiatan</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Juara</th>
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

                        // Query untuk mengambil data akademik berdasarkan nisn
                        $query_kejuaraan = "SELECT * FROM tabel_kejuaraan_smk2 WHERE username = concat(?,6)";
                        $stmt_kejuaraan = $koneksi->prepare($query_kejuaraan);
                        $stmt_kejuaraan->bind_param("s", $nisn);

                        if ($stmt_kejuaraan->execute()) {
                            $result_kejuaraan = $stmt_kejuaraan->get_result();

                            $counter = 1;

                            // Loop dan tampilkan data kejuaraan jika ada
                            while ($row_kejuaraan = $result_kejuaraan->fetch_assoc()) {
                                if ($row_kejuaraan['valid'] === NULL) {
                                echo '<tr>';
                                echo '<td>' . $counter . '</td>';
                                echo '<td>' . $row_kejuaraan['judul'] . '</td>';
                                echo '<td>' . $row_kejuaraan['jenis'] . '</td>';
                                echo '<td>' . $row_kejuaraan['lokasi'] . '</td>';
                                echo '<td>' . $row_kejuaraan['juara'] . '</td>';
                                echo '<td>' . $row_kejuaraan['lingkup'] . '</td>';
                                echo '<td><a href="' . $row_kejuaraan['berkas'] . '">Berkas Pendukung</a></td>';
                                echo '<td>';
                                echo '<div class="button-container">';
                                // Jika Anda ingin menambahkan tindakan Tolak dan Terima di sini, Anda dapat melakukannya
                                // Gantilah "tindakankejuaraan" dengan fungsi yang sesuai
                                echo '<button type="button" class="tolak" onclick="tindakanKejuaraan(' . $row_kejuaraan['id_kejuaraan'] . ', \'ditolak\')">Tolak</button>';
                                echo '<button type="button" class="terima" onclick="tindakanKejuaraan(' . $row_kejuaraan['id_kejuaraan'] . ', \'diterima\')">Terima</button>';
                                echo '</div>';
                                echo '</tr>';
                                $counter++;
                                }
                            }
                        }
                    }
                }
                // Tutup koneksi hanya satu kali, di akhir kode
                ?>
            </tbody>
        </table>

        <h3 class="halaman">C. Perform</h3>
        <table class="halaman">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kegiatan</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Lingkup</th>
                    <th>Waktu Mulai</th>
                    <th>Waktu Selesai</th>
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

                        // Query untuk mengambil data akademik berdasarkan nisn
                        $query_perform = "SELECT * FROM tabel_perform_smk2 WHERE username = concat(?,6)";
                        $stmt_perform = $koneksi->prepare($query_perform);
                        $stmt_perform->bind_param("s", $nisn);

                        if ($stmt_perform->execute()) {
                            $result_perform = $stmt_perform->get_result();

                            $counter = 1;

                            // Loop dan tampilkan data perform jika ada
                            while ($row_perform = $result_perform->fetch_assoc()) {
                                if ($row_perform['valid'] === NULL) {
                                echo '<tr>';
                                echo '<td>' . $counter . '</td>';
                                echo '<td>' . $row_perform['judul'] . '</td>';
                                echo '<td>' . $row_perform['jenis'] . '</td>';
                                echo '<td>' . $row_perform['lokasi'] . '</td>';
                                echo '<td>' . $row_perform['lingkup'] . '</td>';
                                echo '<td>' . $row_perform['waktu_m'] . '</td>';
                                echo '<td>' . $row_perform['waktu_s'] . '</td>';
                                echo '<td><a href="' . $row_perform['berkas'] . '">Berkas Pendukung</a></td>';
                                echo '<td>';
                                echo '<div class="button-container">';
                                // Jika Anda ingin menambahkan tindakan Tolak dan Terima di sini, Anda dapat melakukannya
                                // Gantilah "tindakanperform" dengan fungsi yang sesuai
                                echo '<button type="button" class="tolak" onclick="tindakanPerform(' . $row_perform['id_perform'] . ', \'ditolak\')">Tolak</button>';
                                echo '<button type="button" class="terima" onclick="tindakanPerform(' . $row_perform['id_perform'] . ', \'diterima\')">Terima</button>';
                                echo '</div>';
                                echo '</tr>';
                                $counter++;
                                }
                            }
                        }
                    }
                }
                // Tutup koneksi hanya satu kali, di akhir kode
                ?>
            </tbody>
        </table>

        <h3 class="halaman">D. Organisasi</h3>
        <table class="halaman">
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

                        // Query untuk mengambil data akademik berdasarkan nisn
                        $query_organisasi = "SELECT * FROM tabel_organisasi_smk2 WHERE username = concat(?,6)";
                        $stmt_organisasi = $koneksi->prepare($query_organisasi);
                        $stmt_organisasi->bind_param("s", $nisn);

                        if ($stmt_organisasi->execute()) {
                            $result_organisasi = $stmt_organisasi->get_result();

                            $counter = 1;


                            // Loop dan tampilkan data organisasi jika ada
                            while ($row_organisasi = $result_organisasi->fetch_assoc()) {
                                if ($row_organisasi['valid'] === NULL) {
                                echo '<tr>';
                                echo '<td>' . $counter . '</td>';
                                echo '<td>' . $row_organisasi['nama_organisasi'] . '</td>';
                                echo '<td>' . $row_organisasi['lokasi'] . '</td>';
                                echo '<td>' . $row_organisasi['jabatan'] . '</td>';
                                echo '<td>' . $row_organisasi['periode'] . '</td>';
                                echo '<td>' . $row_organisasi['lingkup'] . '</td>';
                                echo '<td><a href="' . $row_organisasi['berkas'] . '">Berkas Pendukung</a></td>';
                                echo '<td>';
                                echo '<div class="button-container">';
                                echo '<button type="button" class="tolak" onclick="tindakanOrganisasi(' . $row_organisasi['id_organisasi'] . ', \'ditolak\')">Tolak</button>';
                                echo '<button type="button" class="terima" onclick="tindakanOrganisasi(' . $row_organisasi['id_organisasi'] . ', \'diterima\')">Terima</button>';
                                echo '</div>';
                                echo '</tr>';
                                $counter++;
                                }
                            }
                        }
                    }
                }

                // Tutup koneksi hanya satu kali, di akhir kode
                ?>
            </tbody>
        </table>

        <h3 class="halaman">E. Kegiatan</h3>
        <table class="halaman">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kegiatan</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Lingkup</th>
                    <th>Waktu Mulai</th>
                    <th>Waktu Selesai</th>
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

                        // Query untuk mengambil data akademik berdasarkan nisn
                        $query_kegiatan = "SELECT * FROM tabel_kegiatan_smk2 WHERE username = concat(?,6)";
                        $stmt_kegiatan = $koneksi->prepare($query_kegiatan);
                        $stmt_kegiatan->bind_param("s", $nisn);

                        if ($stmt_kegiatan->execute()) {
                            $result_kegiatan = $stmt_kegiatan->get_result();

                            $counter = 1;

                            // Loop dan tampilkan data kegiatan jika ada
                            while ($row_kegiatan = $result_kegiatan->fetch_assoc()) {
                                if ($row_kegiatan['valid'] === NULL) {
                                    echo '<tr>';
                                    echo '<td>' . $counter . '</td>';
                                    echo '<td>' . $row_kegiatan['judul_kegiatan'] . '</td>';
                                    echo '<td>' . $row_kegiatan['jenis_kegiatan'] . '</td>';
                                    echo '<td>' . $row_kegiatan['lokasi'] . '</td>';
                                    echo '<td>' . $row_kegiatan['lingkup'] . '</td>';
                                    echo '<td>' . $row_kegiatan['waktu_m'] . '</td>';
                                    echo '<td>' . $row_kegiatan['waktu_s'] . '</td>';
                                    echo '<td><a href="' . $row_kegiatan['berkas'] . '">Berkas Pendukung</a></td>';
                                    echo '<td>';
                                    echo '<div class="button-container">';
                                    // Jika Anda ingin menambahkan tindakan Tolak dan Terima di sini, Anda dapat melakukannya
                                    // Gantilah "tindakankegiatan" dengan fungsi yang sesuai
                                    echo '<button type="button" class="tolak" onclick="tindakanKegiatan(' . $row_kegiatan['id_kegiatan'] . ', \'ditolak\')">Tolak</button>';
                                    echo '<button type="button" class="terima" onclick="tindakanKegiatan(' . $row_kegiatan['id_kegiatan'] . ', \'diterima\')">Terima</button>';
                                    echo '</div>';
                                    echo '</tr>';
                                    $counter++;
                                }
                            }
                        }
                    }
                }
                // Tutup koneksi hanya satu kali, di akhir kode
                ?>

            </tbody>
        </table>
        <div>
            <button type="button" style="background-color: grey; text-decoration:none; margin-top: 10px;margin-right: 10px; float: right;" class="button-back">
                <a style="text-decoration:none; color: white;" href="nama.php">Kembali</a>
            </button>
        </div>

    </div>
</body>
<script>
            function tindakanOrganisasi(idOrganisasi, tindakan) {
            var xhr = new XMLHttpRequest();
            var data = "id_organisasi=" + idOrganisasi + "&tindakan=" + tindakan;
            
            xhr.open("POST", "tindakanorganisasi.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    // Mengambil respons dari server
                    var response = xhr.responseText;

            // Menampilkan pesan alert berdasarkan respons dari server
            if (response.trim() === "Tindakan berhasil dilakukan") {
                alert("Tindakan berhasil dilakukan!");
                // Memperbarui halaman jika diperlukan
                location.reload();
            } else {
                alert("Gagal melakukan tindakan. Silakan coba lagi.");
            }
        }
    };
    
    xhr.send(data);
        }

            function tindakanAkademik(idAkademik, tindakan) {
            var xhr = new XMLHttpRequest();
            var data = "id_akademik=" + idAkademik + "&tindakan=" + tindakan;
            
            xhr.open("POST", "tindakanakademik.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    // Mengambil respons dari server
                    var response = xhr.responseText;

            // Menampilkan pesan alert berdasarkan respons dari server
            if (response.trim() === "Tindakan berhasil dilakukan") {
                alert("Tindakan berhasil dilakukan!");
                // Memperbarui halaman jika diperlukan
                location.reload();
            } else {
                alert("Gagal melakukan tindakan. Silakan coba lagi.");
            }
        }
    };
    
    xhr.send(data);
        }

            function tindakanKejuaraan(idKejuaraan, tindakan) {
            var xhr = new XMLHttpRequest();
            var data = "id_kejuaraan=" + idKejuaraan + "&tindakan=" + tindakan;
            
            xhr.open("POST", "tindakannonakademik.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    // Mengambil respons dari server
                    var response = xhr.responseText;

            // Menampilkan pesan alert berdasarkan respons dari server
            if (response.trim() === "Tindakan berhasil dilakukan") {
                alert("Tindakan berhasil dilakukan!");
                // Memperbarui halaman jika diperlukan
                location.reload();
            } else {
                alert("Gagal melakukan tindakan. Silakan coba lagi.");
            }
        }
    };
    
    xhr.send(data);
        }

            function tindakanPerform(idPerform, tindakan) {
            var xhr = new XMLHttpRequest();
            var data = "id_perform=" + idPerform + "&tindakan=" + tindakan;
            
            xhr.open("POST", "tindakanperform.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    // Mengambil respons dari server
                    var response = xhr.responseText;

            // Menampilkan pesan alert berdasarkan respons dari server
            if (response.trim() === "Tindakan berhasil dilakukan") {
                alert("Tindakan berhasil dilakukan!");
                // Memperbarui halaman jika diperlukan
                location.reload();
            } else {
                alert("Gagal melakukan tindakan. Silakan coba lagi.");
            }
        }
    };
    
    xhr.send(data);
        }

            
        function tindakanKegiatan(idKegiatan, tindakan) {
    var xhr = new XMLHttpRequest();
    var data = "id_kegiatan=" + idKegiatan + "&tindakan=" + tindakan;
    
    xhr.open("POST", "tindakankegiatan.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            // Mengambil respons dari server
            var response = xhr.responseText;

            // Menampilkan pesan alert berdasarkan respons dari server
            if (response.trim() === "Tindakan berhasil dilakukan") {
                alert("Tindakan berhasil dilakukan!");
                // Memperbarui halaman jika diperlukan
                location.reload();
            } else {
                alert("Gagal melakukan tindakan. Silakan coba lagi.");
            }
        }
    };
    
    xhr.send(data);
}

</script>
</html>