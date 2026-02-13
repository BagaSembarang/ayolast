<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #007bff, #ffffff);
            padding-bottom: 110px;
            height: 100vh;
        }

        .navbar {
            overflow: hidden;
        }

        .navbar img {
            float: left;
            margin: 10px;
            height: 60px;
        }

        .navbar h1 {
            color: white;
            text-align: center;
            margin: 0;
            font-size: 30px;
            line-height: 100px;
        }

        .gallery {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            padding: 20px;
        }

        .gallery-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            width: 100%;
        }

        .gallery-item {
            text-align: center;
            margin-bottom: 20px;
            flex-basis: calc(33.33% - 20px);
        }

        .gallery-item a {
            text-decoration: none;
            color: #0e0d0d;
        }

        .gallery-item img {
            max-width: 100%;
            height: auto;
            max-height: 150px;
        }

        .caption {
            color: #0e0d0d;
            font-weight: bold;
            margin-top: 5px;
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

    <div class="navbar">
        <img src="logonusput.png" alt="Logo">
        <h1>Laporan</h1>
    </div>

    <div class="gallery">
        <div class="gallery-row">
            <div class="gallery-item">
            <a href="rekap_kelas.php">
                <img src="kelas.png" alt="Image 1">
                <div class="caption">
                  Kelas</a>
                </div>
            </div>
            <div class="gallery-item">
             <a href="rekap_org.php">
                    <img src="organisasi.png" alt="Image 2">
                    <div class="caption">
                       Organisasi</a>
                    </div>

            </div>
            <div class="gallery-item">
             <a href="rekap_akd.php">
                    <img src="akademik .png" alt="Image 3">
                    <div class="caption">
                       Prestasi Akademik</a>
                    </div>

            </div>
        </div>
        <div class="gallery-row">
            <div class="gallery-item">
             <a href="rekap_nonakd.php">
                    <img src="nonakademik.png" alt="Image 4">
                    <div class="caption">
                       Prestasi Nonakademik</a>
                    </div>

            </div>
            <div class="gallery-item">
             <a href="rekap_perform.php">
                <img src="perform.png" alt="Image 5">
                <div class="caption">
                   Perform</a>
                </div>
                
            </div>
            <div class="gallery-item">
            <a href="rekap_keg.php">
                <img src="kegiatan.png" alt="Image 6">
                <div class="caption">
                    Kegiatan</a>
                </div>

            </div>
        </div>
 <button class="button-back">
        <a href="nama.php">Kembali</a>
    </button>
</body>

</html>