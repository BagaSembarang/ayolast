<?php

include 'koneksi.php';

// Memeriksa apakah data yang diperlukan telah diterima dari permintaan POST
if (isset($_POST['id_organisasi']) && isset($_POST['tindakan'])) {
    // Memperoleh informasi tindakan dari permintaan
    $id_organisasi = $_POST['id_organisasi'];
    $tindakan = $_POST['tindakan'];

    // Menyiapkan dan mengeksekusi query SQL untuk mengupdate kolom 'valid' berdasarkan tindakan yang diberikan
    $query_update = "UPDATE tabel_organisasi_smk2 SET valid = ? WHERE id_organisasi = ?";
    $stmt = $koneksi->prepare($query_update);
    $stmt->bind_param("si", $tindakan, $id_organisasi);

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