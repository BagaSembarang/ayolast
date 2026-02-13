<?php
include('koneksi.php');

session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon" href="logonusput.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REKAP KELAS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: auto;
            padding: 110px;
            background: linear-gradient(to bottom, #007bff, #ffffff);
            height: 100vh;
        }

        .container {
            background: white;
            height: auto;
            /* Set height to auto to accommodate the content inside the table */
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
        <div class="header">
            <img src="logonusput.png">
        </div>
        <div class="name">
            KELAS
        </div>

        <div class="score">

        </div>

        <div class="select-container">
        <h3>Tahun Akademik</h3>
            <select id="Tahunakademik" class="buttontahunakademik">
            </select>

            <h3>Semester</h3>
            <select id="selectSemester" class="buttonsemester">
                <option value="Ganjil">Ganjil</option>
                <option value="Genap">Genap</option>
            </select>
            &nbsp&nbsp&nbsp
            <h3>Kelas</h3>
            <select id="selectClass" class="buttonsemester" onchange="selectClass(this.value)">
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

        <div id="kegiatan-section" class="category-section">
            <table id="kegiatan-table" class="org">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Skor</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $semester = isset($_GET['semester']) ? $_GET['semester'] : null;
                    $tahun = isset($_GET['tahun']) ? $_GET['tahun'] : null;
                    $kelas = isset($_GET['kelas']) ? $_GET['kelas'] : null;
                
                    // Query untuk mendapatkan NISN siswa
                    $query_nisn = "SELECT nisn FROM tabel_siswa_smk2";
                    $stmt_nisn = $koneksi->prepare($query_nisn);
                    $stmt_nisn->execute();
                    $result_nisn = $stmt_nisn->get_result();
                
                    if ($result_nisn->num_rows > 0) {
                        $data_siswa = array();
                
                        // Loop melalui setiap NISN siswa
                        while ($row_nisn = $result_nisn->fetch_assoc()) {
                            $nisn = $row_nisn['nisn'];
                
                            // Query untuk mendapatkan total skor kejuaraan siswa
                            $query_total = "SELECT total_organisasi.total_skor as total_organisasi,
                                                    total_akademik.total_skor as total_akademik,
                                                    total_perform.total_skor as total_perform,
                                                    total_kejuaraan.total_skor as total_kejuaraan,
                                                    total_kepribadian.total_skor as total_kepribadian,
                                                    total_kegiatan.total_skor as total_kegiatan
                                            FROM
                                                (SELECT COALESCE(SUM(skor), 0) as total_skor FROM tabel_organisasi_smk2
                                                WHERE username = concat(?, 6) AND valid = 'diterima' AND semester = ? AND tahun = ?) as total_organisasi,
                                                
                                                (SELECT COALESCE(SUM(skor), 0) as total_skor FROM tabel_akademik_smk2
                                                WHERE username = concat(?, 6) AND valid = 'diterima' AND semester = ? AND tahun = ?) as total_akademik,
                                                
                                                (SELECT COALESCE(SUM(skor), 0) as total_skor FROM tabel_perform_smk2
                                                WHERE username = concat(?, 6) AND valid = 'diterima' AND semester = ? AND tahun = ?) as total_perform,
                                                
                                                (SELECT COALESCE(SUM(skor), 0) as total_skor FROM tabel_kejuaraan_smk2
                                                WHERE username = concat(?, 6) AND valid = 'diterima' AND semester = ? AND tahun = ?) as total_kejuaraan,
                                                
                                                (SELECT COALESCE(SUM(skor), 0) as total_skor FROM tabel_kepribadian_smk2
                                                WHERE nisn = ?) as total_kepribadian,
                                                
                                                (SELECT COALESCE(SUM(skor), 0) as total_skor FROM tabel_kegiatan_smk2
                                                WHERE username = concat(?, 6) AND valid = 'diterima' AND semester = ? AND tahun = ?) as total_kegiatan;                     
                                            ";
                            $stmt_total = $koneksi->prepare($query_total);
                            $stmt_total->bind_param("ssssssssssssssss", $nisn, $semester, $tahun, $nisn, $semester, $tahun, $nisn, $semester, $tahun, $nisn, $semester, $tahun, $nisn, $nisn, $semester, $tahun);
                            $stmt_total->execute();
                            $result_total = $stmt_total->get_result();
                
                            if ($result_total->num_rows > 0) {
                                $row_total = $result_total->fetch_assoc();
                                $total_skor = $row_total['total_organisasi'] + $row_total['total_akademik'] + $row_total['total_perform'] + $row_total['total_kejuaraan'] + $row_total['total_kepribadian'] + $row_total['total_kegiatan'] ;
                
                                // Hanya menambahkan siswa yang memenuhi persyaratan ke dalam array data siswa
                                if ($total_skor > 0) {
                                    // Query untuk mendapatkan nama siswa dan kelasnya
                                    $query_nama = "SELECT nama_lengkap FROM tabel_siswa_smk2 WHERE nisn = ? AND kelas = ?";
                                    $stmt_nama = $koneksi->prepare($query_nama);
                                    $stmt_nama->bind_param("ss", $nisn, $kelas);
                                    $stmt_nama->execute();
                                    $result_nama = $stmt_nama->get_result();
                                    if ($row_nama = $result_nama->fetch_assoc()) {
                                        $nama_siswa = $row_nama['nama_lengkap'];
                    
                                        // Menambahkan data siswa ke dalam array
                                        $data_siswa[] = array('nama' => $nama_siswa, 'skor' => $total_skor);
                                    }
                                }
                            } else {
                                echo "Siswa tidak ditemukan.";
                            }
                        }
                
                        // Menampilkan data siswa yang memenuhi persyaratan dalam tabel
                        $no = 1;
                        foreach ($data_siswa as $siswa) {
                            echo '<tr><td>' . $no++ . '</td><td>' . $siswa['nama'] . '</td><td>' . $siswa['skor'] . '</td></tr>';
                        }
                    } else {
                        echo "Tidak ada NISN yang ditemukan.";
                    }
                    ?>

                </tbody>
            </table>
        </div>
    </div>
    <button class="button-back">
        <a href="report.php">Kembali</a>
    </button>

</body>

<script>
    var currentYear = new Date().getFullYear();
    var currentMonth = new Date().getMonth() + 1; // Bulan dimulai dari 0
    var urlParams = new URLSearchParams(window.location.search);

    // Mengambil nilai parameter dari URL atau menetapkan default
    var selectedYearParam = urlParams.get('tahun');
    // Pastikan untuk melakukan konversi balik dari '_' ke '/' untuk pencocokan dengan opsi dropdown
    var selectedYear = selectedYearParam ? selectedYearParam.replace('_', '/') : currentYear + '/' + (currentYear + 1);

    // Variabel untuk menyimpan semester dan kelas yang terakhir dipilih
    var selectedSemester = urlParams.get('semester') || (currentMonth <= 6 ? "Ganjil" : "Genap");
    var selectedClass = urlParams.get('kelas') || "IA";

    // Mengisi opsi Tahun Akademik secara dinamis dan menetapkan nilai yang dipilih
    var startYear = currentYear - 3;
    var endYear = currentYear + 1;
    for (var year = startYear; year <= endYear; year++) {
        var nextYear = year + 1;
        var academicYearDisplay = year + '/' + nextYear; // Untuk tampilan dan pencocokan
        var academicYearValue = year + '_' + nextYear; // Untuk nilai dalam parameter URL
        var option = document.createElement('option');
        option.value = academicYearValue;
        option.text = academicYearDisplay;
        // Menetapkan opsi yang dipilih berdasarkan URL atau nilai default
        if (academicYearDisplay === selectedYear) {
            option.selected = true;
        }
        document.getElementById('Tahunakademik').appendChild(option);
    }

    // Mengatur opsi yang dipilih untuk Semester dan Kelas setelah halaman dimuat
    document.getElementById('selectSemester').value = selectedSemester;
    document.getElementById('selectClass').value = selectedClass;

    // Fungsi untuk memperbarui URL berdasarkan pilihan filter
    function updateUrlParams() {
        var selectedYear = document.getElementById('Tahunakademik').value.replace('/', '_'); // Mengganti "/" dengan "_" untuk URL
        var selectedSemester = document.getElementById('selectSemester').value;
        var selectedClass = document.getElementById('selectClass').value;

        var newUrlParams = new URLSearchParams();
        newUrlParams.set('tahun', selectedYear);
        newUrlParams.set('semester', selectedSemester);
        newUrlParams.set('kelas', selectedClass);

        window.location.search = newUrlParams.toString();
    }

    // Event listener untuk pembaruan saat pilihan berubah
    document.getElementById('Tahunakademik').addEventListener('change', updateUrlParams);
    document.getElementById('selectSemester').addEventListener('change', updateUrlParams);
    document.getElementById('selectClass').addEventListener('change', updateUrlParams);
</script>
</html>