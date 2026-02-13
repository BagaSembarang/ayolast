<?php
// Mendefinisikan koneksi ke database
$host = "localhost"; // Ganti sesuai dengan host database Anda
$username = "nusg7898_punyapendidikan657"; // Ganti sesuai dengan username database Anda
$password = "punyapendidikan657"; // Ganti sesuai dengan password database Anda
$database = "nusg7898_portofolio"; // Ganti sesuai dengan nama database Anda

// Membuat koneksi
$koneksi = mysqli_connect($host, $username, $password, $database);

// Memeriksa koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
