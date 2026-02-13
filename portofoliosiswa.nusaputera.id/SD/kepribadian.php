<?php
include('koneksi.php');

session_start();

// Fetch data from the database
$query = "SELECT nama_lengkap, nisn FROM tabel_siswa_sd";
$result = $koneksi->query($query);

$names = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $nisn = $row['nisn'];
        $name = $row['nama_lengkap'];
        $names[] = array( 'nisn' => $nisn, 'name' => $name);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari formulir
    $nisn = $_POST['nisn'];
    $sifat = $_POST['sifat']; // Ambil nilai dari tombol yang diklik
    $skor = 0; // Inisialisasi skor

    // Validasi nilai sifat
    if ($sifat === "Baik Sekali" || $sifat === "Baik") {
        // Tentukan skor sesuai dengan tombol yang diklik
        if ($sifat === "Baik Sekali") {
            $skor = 6;
        } elseif ($sifat === "Baik") {
            $skor = 3;
        }

        // Lakukan validasi atau tindakan lain yang dibutuhkan

        // Periksa apakah data dengan nisn yang sama sudah ada di tabel_kepribadian_sd
        $query_check = "SELECT id_kepribadian FROM tabel_kepribadian_sd WHERE nisn = ?";
        $stmt_check = $koneksi->prepare($query_check);
        $stmt_check->bind_param("s", $nisn);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        // Jika data sudah ada, lakukan UPDATE
        if ($result_check->num_rows > 0) {
            $query_update = "UPDATE tabel_kepribadian_sd SET sifat = ?, skor = ? WHERE nisn = ?";
            $stmt_update = $koneksi->prepare($query_update);
            $stmt_update->bind_param("sis", $sifat, $skor, $nisn);
            if ($stmt_update->execute()) {
                echo "Data telah diperbarui.";
            } else {
                echo "Gagal mengupdate data: " . $stmt_update->error;
            }
        } else {
            // Jika data belum ada, lakukan INSERT
            $query_insert = "INSERT INTO tabel_kepribadian_sd (nisn, sifat, skor) VALUES (?, ?, ?)";
            $stmt_insert = $koneksi->prepare($query_insert);
            $stmt_insert->bind_param("ssi", $nisn, $sifat, $skor);

            if ($stmt_insert->execute()) {
                echo "Data telah disimpan.";
            } else {
                echo "Gagal menyimpan data: " . $stmt_insert->error;
            }
        }
    } else {
        // Tampilkan pesan kesalahan jika sifat tidak valid
        echo "Pilihan sifat tidak valid.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon" href="image/logonusput.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KEPRIBADIAN SISWA</title>
    <style>
        /* Style untuk latar belakang */
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(to bottom, #007bff, #ffffff);
            /* Kombinasi warna biru dan putih */
            margin: 0;
            /* Hapus margin bawaan browser */
            flex-direction: column;
            /* Mengatur tata letak kolom untuk teks dan kotak */
        }

        /* Style untuk rectangle pertama (background kuning) */
        .rectangle-1 {
            background-color: yellow;
            width: 200px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px;
        }

        /* Style untuk rectangle kedua (background hijau) */
        .rectangle-2 {
            background-color: green;
            width: 200px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px;
        }
        .button-back {
            width: 100px;
            height: 50px;
            flex-shrink: 0;
            border-radius: 30px;
            padding: 10px 15px;
            font-size: 15px;
            background-color: grey;
            color: white;
            border: 2px;
            text-align: center;
            font-family: Inter;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            letter-spacing: 0.513px;
           margin-left: 10px;  /* Change margin-right to margin-left */
           margin-right: 0; 
        }
    </style>
</head>

<body>
    <div class="bgkepribadian">
        <h1>Kepribadian Siswa</h1>
        <!-- Tampilkan pesan kesalahan jika ada -->
        <?php
        // Mendapatkan nisn dari URL
        $nisn = $_GET['nisn'];

        $query_siswa = "SELECT * FROM tabel_siswa_sd WHERE nisn = ?";
        $stmt_siswa = $koneksi->prepare($query_siswa);
        $stmt_siswa->bind_param("s", $nisn);

        if ($stmt_siswa->execute()) {
            $result_siswa = $stmt_siswa->get_result();

            // Jika data siswa ditemukan
            if ($result_siswa->num_rows > 0) {
                $row_siswa = $result_siswa->fetch_assoc();

                // Tambahkan formulir untuk mengirim tindakan ke server
                echo '<form action="kepribadian.php?nisn=' . $nisn . '" method="post">'; // Ganti "submit.php" dengan nama file yang sesuai
                echo '<input type="hidden" name="nisn" value="' . $row_siswa['nisn'] . '">'; // Mengirim nisn
                echo '<button type="submit" class="rectangle-1" name="sifat" value="Baik Sekali">Baik Sekali</button>';
                echo '<button type="submit" class="rectangle-2" name="sifat" value="Baik">Baik</button>';
                echo '</form>';
            }
        }
        // Tutup koneksi hanya satu kali, di akhir kode
        ?>
    </div>
 <button class="button-back">
        <a href="nama.php">Kembali</a>
    </button>
</body>
</html>
