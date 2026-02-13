<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon" href="image/logonusput.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <title>PRESTASI</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #FFF;
        }

        .container {
            width: 100%;
            height: 100%;
            margin: 0;
            position: relative;
        }

        /**/

        .select-container {
            display: flex;
            align-items: center;
            margin-left: 120px;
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
            height: 600px;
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
            width: 260px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: none;
            /* Menghapus garis pinggir tombol jika ada */
            font-size: 30px;
        }

        .rectangle-button:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        .rectangle-button-Prestasi {
            width: 260px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: 1px solid #000;
            /* Menghapus garis pinggir tombol jika ada */
            font-size: 30px;
        }

        .rectangle-button-Prestasi:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        .rectangle-meti-Akademik {
            width: 260px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: 1px solid #000;
            /* Menghapus garis pinggir tombol jika ada */
            font-size: 20px;
        }

        .rectangle-meti-Akademik:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        .rectangle-meti-Ikutserta {
            width: 260px;
            height: 78px;
            flex-shrink: 0;
            background: #D9D9D9;
            border: none;
            /* Menghapus garis pinggir tombol jika ada */
            margin-right: 10px;
            /* Untuk memberi jarak antara tombol-tombol */
            font-size: 20px;
        }

        .rectangle-meti-Ikutserta:hover {
            background-color: aliceblue;
            cursor: pointer;
            transition: 0.5s;
        }

        .meti {
            border: 1px solid #000;
        }

        /* */

        .button-container {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .button {
            padding: 10px 15px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 10px;
        }

        .button-selected {
            background-color: #3498db;
            color: #fff;
        }

        .category-section {
            max-width: 1200px;
            margin-bottom: 20px;
            margin-left: 50px;
            display: flex;
            flex-direction: column;
        }

        .inputcontainer {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .inputcontainer label {
            width: 200px;
            /* Adjust the width as needed */
            margin-right: 10px;
            /* Add spacing between label and input */
        }

        .inputcontainer input,
        .inputcontainer select {
            flex: 1;
            padding: 5px;
            margin-bottom: 10px;
        }

        .inputcontainer select {
            margin-top: 5px;
        }

        .category-section .file-input-label {
            display: block;
            margin-top: 5px;
        }

        .category-section .file-input {
            margin-top: 5px;
            border: 1px solid black;
        }


        .update-delete-buttons {
            display: flex;
            justify-content: flex-end;
            margin-top: 10px;
            margin: 0 auto;
            margin-right: 90px;
        }

        .update-button {
            width: 100px;
            height: 50px;
            flex-shrink: 0;
            border-radius: 30px;
            padding: 10px 15px;
            font-size: 15px;
            cursor: pointer;
            background-color: #3498db;
            color: white;
            border: 2px;
            color: black;
            color: #FFF;
            text-align: center;
            font-family: Inter;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            letter-spacing: 0.513px;
            margin-right: 10px;
        }

        .delete-button {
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
            color: black;
            color: #FFF;
            text-align: center;
            font-family: Inter;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            letter-spacing: 0.513px;
        }

        /* */

        .outtcontainer {
            display: flex;
            align-items: center;
            margin-right: 50px;
            margin-bottom: 20px;
        }

        .buttonkelas {
            width: 100px;
            height: 37px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 70px;
            margin-left: 175px;
        }

        .outtcontainer2 {
            display: flex;
            align-items: center;
            margin-right: 50px;
            margin-bottom: 20px;
        }

        .buttonsemester2 {
            width: 100px;
            height: 37px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 10px;
            margin-left: 152px;
        }
    </style>
</head>

<body>
    <figure>
        <img src="image/logonusput.png" width="90" />
    </figure>

    <div class="select-container">
        <h1>Tahun Akademik</h1>
        <select id="Tahunakademik" class="buttontahunakademik" onchange="selectAcademicYear(this.value)">
        </select>

        <h1>Semester</h1>
        <select id="selectSemester" class="buttonsemester2" onchange="selectSemester(this.value)">
            <option value="Ganjil">Ganjil</option>
            <option value="Genap">Genap</option>
        </select>
    </div>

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
                <button class="rectangle-button-Kegiatan">Kegiatan</button>
                <a href="laporan.php">
                    <button class="rectangle-button">Laporan</button>
                </a>
            </div>

            <div class="bottom-rectangle">

                <div class="meti">
                    <button class="rectangle-meti-Akademik">Akademik</button>
                    <button class="rectangle-meti-x">Keikutsertaan Lomba</button>
                </div>

                <div class="button-container">
                </div>

                <div class="category-section">
                    <br><br>

                    <div class="inputcontainer">
                        <label>Peringkat Siswa</label>
                        <div class="radio-container">
                            <input type="radio" id="1" name="peringkatsiswa" value="1">
                            <label for="1">1</label>
                            <input type="radio" id="2" name="peringkatsiswa" value="2">
                            <label for="2">2</label>
                            <input type="radio" id="3" name="peringkatsiswa" value="3">
                            <label for="3">3</label>
                            <input type="radio" id="4/5" name="peringkatsiswa" value="4/5">
                            <label for="4/5">4/5</label>
                        </div>
                    </div>

                    <div class="outtcontainer">
                        <br>Kelas<br>
                        <select id="kelas" class="buttonkelas" onchange="selectclas(this.value)">
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                        </select>
                    </div>

                    <div class="outtcontainer2" Semester</br>
                        <select id="selectSemester2" class="buttonsemester2" onchange="selectSemester2(this.value)">
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>


                    <div class="inputcontainer">
                        <label class="file-input-label" for="berkasPendukung">Scan Berkas Pendukung</label>
                        <input class="file-input" type="file" id="berkasPendukung">
                    </div>

                </div>
                <div class="update-delete-buttons">
                    <button class="button-back"><a href="organisasi.php">Back</a></button>
                    <button class="update-button" type="submit" name="submit">Update</button>
                    <button class="delete-button" onclick="deleteData()">Delete</button>
                </div>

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