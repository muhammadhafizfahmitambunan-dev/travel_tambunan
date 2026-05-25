<?php
// Pastikan file koneksi.php ada di folder yang sama
include 'koneksi.php';

// Cek apakah variabel $koneksi benar-benar ada dari file koneksi.php
if (!isset($koneksi)) {
    die("Error: Variabel koneksi tidak ditemukan. Periksa file koneksi.php Anda.");
}

if (isset($_POST['cari'])) {
    $tujuan = $_POST['tujuan'];
    $tgl_checkin = $_POST['tgl_checkin'];
    $tgl_checkout = $_POST['tgl_checkout'];
    $jumlah_tamu = $_POST['jumlah_tamu'];
    
    // Gunakan mysqli_real_escape_string untuk keamanan data
    $tujuan = mysqli_real_escape_string($koneksi, $tujuan);

    $query = "INSERT INTO tbl_pemesanan (tujuan, tgl_checkin, tgl_checkout, jumlah_tamu, id_user) 
              VALUES ('$tujuan', '$tgl_checkin', '$tgl_checkout', '$jumlah_tamu', '1')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Pencarian berhasil disimpan!'); window.location='index.php';</script>";
    } else {
        echo "Error Query: " . mysqli_error($koneksi);
    }
}
?>