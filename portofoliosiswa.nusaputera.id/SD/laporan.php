<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon" href="image/logonusput.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BAGIAN LAPORAN</title>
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
            margin-left: 140px;
            margin-right: 140px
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
            border: 1px solid black;
            border-right: 2px solid black;
            border-left: 2px solid black;
            font-size: 20px;
            padding: 0px 0px;
        }

        .meti {
            display: flex;
            /* Display the buttons in a row */
            border: 1px solid #000;
        }

        .rectangle-meti-Organisasi,
        .rectangle-meti-Akademik,
        .rectangle-meti-Ikutserta,
        .rectangle-meti-Kegiatan,
        .rectangle-meti-Perform {
            width: 204.8px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: none;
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
                    <button class="rectangle-button">Organisasi</button>
                </a>
                <a href="kegiatan.php">
                    <button class="rectangle-button">Kegiatan</button>
                </a>
                <a href="laporan.php">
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
            </div>
            <div class="d-flex bd-highlight mb-3">
            <div class="me-auto p-2 bd-highlight update-delete-buttons">
                <button class="button-back"><a href="logout.php">Logout</a></button>
            </div>
        </div>
        </div>
        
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
        var academicYear = year + '/' + nextYear;
        var option = document.createElement('option');
        option.value = academicYear;
        option.text = academicYear;
        document.getElementById('Tahunakademik').appendChild(option);
    }
</script>

</html>