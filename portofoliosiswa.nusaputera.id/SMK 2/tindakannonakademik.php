<?php

include 'koneksi.php';

// Memeriksa apakah data yang diperlukan telah diterima dari permintaan POST
if (isset($_POST['id_kejuaraan']) && isset($_POST['tindakan'])) {
    // Memperoleh informasi tindakan dari permintaan
    $id_kejuaraan = $_POST['id_kejuaraan'];
    $tindakan = $_POST['tindakan'];

    // Menyiapkan dan mengeksekusi query SQL untuk mengupdate kolom 'valid' berdasarkan tindakan yang diberikan
    $query_update = "UPDATE tabel_kejuaraan_smk2 SET valid = ? WHERE id_kejuaraan = ?";
    $stmt = $koneksi->prepare($query_update);
    $stmt->bind_param("si", $tindakan, $id_kejuaraan);

    if ($stmt->execute()) {
        // Jika update berhasil, kembalikan pesan sukses ke JavaScript
        echo "Tindakan berhasil dilakukan";
    } else {
        // Jika terjadi kesalahan saat mengeksekusi query, kembalikan pesan kesalahan ke JavaScript
        echo "Gagal melakukan tindakan. Silakan coba lagi.";
    }

    // Tutup statement dan koneksi database
    $stmt->close();
    $koneksi->close();
} else {
    // Jika data tidak diterima dengan benar, kembalikan pesan kesalahan ke JavaScript
    echo "Data tidak lengkap. Silakan coba lagi.";
}
?>