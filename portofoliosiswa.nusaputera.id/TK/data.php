<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon" href="image/logonusput.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROFIL SISWA</title>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(to bottom, #007bff, #ffffff);
            text-align: center;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 450px;
            height: 500px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 20px;
            padding: 20px;
            text-align: center;
        }

        .profile-img {
            width: 150px;
            height: 170px;
            border-radius: 50%;
            margin: 0 auto;
            display: block;
            background-color: white;
        }

        .rectangle {
            width: 430px;
            background-color: white;
            border: 1px solid #000;
            color: #fff;
            color: black;
            padding: 10px;
            margin-top: 10px;
            border-radius: 10px;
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
            /* Menambahkan garis batas */
            text-align: center;
            font-family: Inter;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            letter-spacing: 0.513px;
            margin-right: 10px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
    <?php
        
        include 'koneksi.php';
        
        // Check connection
        if ($koneksi->connect_error) {
            die("Connection failed: " . $koneksi->connect_error);
        }

        // Get the student ID from the URL
        if (isset($_GET['id'])) {
            $student_id = $_GET['id'];

            // Fetch data for the specified student
            $query = "SELECT * FROM tabel_siswa_tk WHERE id_siswa = $student_id";
            $result = $koneksi->query($query);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                echo '<img src="' . $row['foto'] . '" alt="Foto Siswa" class="profile-img">';
                echo '<div class="rectangle">Nama: ' . $row['nama_lengkap'] . '</div>';
                echo '<div class="rectangle">NISN: ' . $row['nisn'] . '</div>';
                echo '<div class="rectangle">Tahun Masuk: ' . $row['tahun_masuk'] . '</div>';
                echo '<div class="rectangle">Kelas: ' . $row['kelas'] . '</div>';
                echo '<div>';
                echo '<button type="button" style="background-color: grey; text-decoration:none; margin-top: 75px;margin-right: 10px; float: right;" class="button-back">';
                echo '<a style="text-decoration:none; color: white;" href="nama.php">Kembali</a>';
                echo '</button>';
                echo '</div>';
            } else {
                echo "No data found for the specified student ID.";
            }
        } else {
            echo "No student ID specified in the URL.";
        }

        // Close the database connection
        $koneksi->close();
        ?>

    </div>
</body>

</html>