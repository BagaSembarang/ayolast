<?php
// Mulai session
session_start();

// Establish a database connection (replace with your connection details)
include "koneksi.php";

// Fetch data from the database
$query = "SELECT nisn, nama_lengkap, nisn FROM tabel_siswa_smk2";
$result = $koneksi->query($query);

$names = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $name = $row['nama_lengkap'];
        $nisn = $row['nisn'];
        $names[] = array( 'name' => $name, 'nisn' => $nisn);
    }
}

// Close the database connection
$koneksi->close();
?>
<!DOCTYPE html>
<html>

<head>
    <link rel="shortcut icon" href="image/logonusput.png" type="image/x-icon">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <title>DAFTAR NAMA SISWA</title>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(to bottom, #007bff, #ffffff);
            /* Latar belakang halaman berwarna biru-putih */
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 1200px;
            height: 519px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 20px;
            padding: 20px;
            text-align: center;
        }

        .judulbox {
            background-color: white;
            /* Latar belakang tabel putih */
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
        }

        .bodytable {
            max-width: 100%;
            height: 300px;
            overflow-y: auto;
        }

        h1 {
            color: #333;
        }

        #search-box {
            width: 100%;
            max-width: 400px;
            margin: 20px auto;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        table {
            width: 100%;
            /* Mengatur lebar tabel menjadi 100% */
            border-collapse: collapse;
            margin-top: 20px;
            /* Menambahkan margin atas untuk tampilan yang lebih baik */
        }

        th,
        td {
            padding: 10px 12px;
            /* Menambahkan padding lebih besar */
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        thead {
            background-color: #f2f2f2;
            /* Latar belakang header tabel abu-abu */
        }

        thead th {
            padding-right: 50px;
        }

        /* Gaya untuk kotak "Scoring" */
        .scoring-box {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            width: 80px;
            background-color: #0074D9;
            /* Biru */
            border: 1px solid #ddd;
            border-radius: 5px;
            color: white;
        }

        .scoring-box a {
            text-decoration: none;
            color: white;
        }

        /* Gaya untuk kotak "Verifikasi" */
        .verification-box {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            width: 80px;
            background-color: #2ECC40;
            /* Hijau */
            border: 1px solid #ddd;
            border-radius: 5px;
            color: white;
        }

        .verification-box a {
            text-decoration: none;
            color: white;
        }

        .kepribadian-box {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            width: 80px;
            background-color: sandybrown;
            /* Hijau */
            border: 1px solid #ddd;
            border-radius: 5px;
            color: white;
        }

        .kepribadian-box a {
            text-decoration: none;
            color: white;
        }


        .action-cell {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .tabelnamasiswa {
            max-width: 100%;
            height: auto;
            overflow-y: auto;
        }

        td a {
            text-decoration: none;
        }

        .judultabelaksi {
            text-align: center;
        }

        .judultabelnamasiswa {
            text-align: center;
        }

        .tambah-button {
            display: inline-block;
            padding: 10px 20px;
            margin: 0 10px;
            background-color: #0074D9;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .report-button {
            background-color: #2ECC40;
            display: inline-block;
            padding: 10px 20px;
            margin: 0 10px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .logoutbutton {
            display: inline-block;
            padding: 10px 20px;
            margin: 0 10px;
            background-color: red;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .tombolback {
            display: inline-block;
            padding: 10px 20px;
            margin: 0 0px;
            background-color: #0074D9;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
            left:0px;
            margin-right:1150px;
        }

        .tambah-button:hover,
        .logoutbutton:hover,
        .tombolback:hover,
        .report-button:hover {
            background-color: #0056b3;
        }

        .buttonbox {
            padding-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="judulbox">
            <h1>Daftar Nama Siswa</h1>
            <input type="text" id="search-box" placeholder="Cari Nama Siswa...">
            <div class="buttonbox">
                <a href="tambah.php" class="tambah-button">Tambah Siswa</a>
                <a href="report.php" class="report-button">Report</a>
                <a href="logout.php" class="logoutbutton">Log Out</a>
            </div>
        </div>

        <div class="bodytable">
            <table>
                <thead>
                    <tr>
                        <th class="judultabelnamasiswa">Nama Siswa</th>
                        <th class="judultabelaksi">Aksi</th>
                    </tr>
                </thead>
                <tbody class="tabeldatasiswa">
                <?php
                    foreach ($names as $entry) {
                        $nisn = $entry['nisn'];
                        $name = $entry['name'];

                        $link = 'data.php?nisn=' . $nisn;

                        echo '<tr>';
                        echo '<td><a href="' . $link . '">' . $name . '</a></td>';
                        echo '<td class="action-cell">';
                        echo '<button class="scoring-box"><a href="hasil.php?nisn=' . $nisn . '">Scoring</a></button>';
                        echo '<button class="verification-box"><a href="validasi.php?nisn=' . $nisn . '">Validasi</a></button>';
                        echo '<button class="kepribadian-box"><a href="kepribadian.php?nisn=' . $nisn . '">Kepribadian</a></button>';
                        echo '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        // Ambil elemen input pencarian
        var searchBox = document.getElementById("search-box");

        // Ambil elemen tbody tabel
        var tableBody = document.querySelector(".tabeldatasiswa");

        // Tambahkan event listener untuk input pencarian
        searchBox.addEventListener("input", function() {
            var searchText = searchBox.value.toLowerCase();
            var rows = tableBody.getElementsByTagName("tr");

            // Loop melalui baris tabel
            for (var i = 0; i < rows.length; i++) {
                var row = rows[i];
                var namaSiswa = row.getElementsByTagName("td")[0];

                if (namaSiswa) {
                    var text = namaSiswa.textContent.toLowerCase();
                    if (text.indexOf(searchText) > -1) {
                        // Tampilkan baris jika nama siswa cocok dengan pencarian
                        row.style.display = "";
                    } else {
                        // Sembunyikan baris jika nama siswa tidak cocok dengan pencarian
                        row.style.display = "none";
                    }
                }
            }
        });
    </script>

</body>

</html>