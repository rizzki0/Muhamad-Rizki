<?php
include '../koneksi.php';

if (!isset($_GET['id'])) {
    die("ID transaksi tidak dikirim!");
}

$id = (int) $_GET['id'];

$query = mysqli_query($koneksi,
    "SELECT id_buku, status_transaksi 
     FROM transaksi 
     WHERE id_transaksi=$id"
);

if (!$query || mysqli_num_rows($query) == 0) {
    die("Transaksi tidak ditemukan!");
}

$data = mysqli_fetch_assoc($query);
$status = $data['status_transaksi'];

// jangan dobel ajukan
if ($status == 'pending') {
    die("Pengajuan sudah dikirim, tunggu konfirmasi admin!");
}

// 🔥 FIX: update DUA kolom
$update = mysqli_query($koneksi,
    "UPDATE transaksi 
     SET 
        status_transaksi='pending',
        status_konfirmasi='pending'
     WHERE id_transaksi=$id"
);

if (!$update) {
    die("Gagal update: " . mysqli_error($koneksi));
}

header("Location: dashboard.php");
exit;
?>