<?php
session_start();

// cek login (biar aman)
if (empty($_SESSION['id_admin'])) {
    header("Location: ../login-admin.php");
    exit;
}

// koneksi
include '../koneksi.php';

// cek apakah ada id
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // query hapus
    $query = mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota='$id'");

    if ($query) {
        // sukses
        header("Location: dashboard.php?halaman=data_anggota&pesan=hapus_berhasil");
        exit;
    } else {
        echo "❌ Gagal menghapus data: " . mysqli_error($koneksi);
    }

} else {
    echo "❌ ID tidak ditemukan!";
}
?>