<?php
include '../koneksi.php';

$id = intval($_GET['id_transaksi'] ?? 0);
if (!$id) die("ID tidak valid");

// jadi pengembalian + pending
$q = mysqli_query($koneksi, "
    UPDATE transaksi 
    SET status_transaksi='pengembalian',
        status_konfirmasi='pending'
    WHERE id_transaksi='$id'
");

if(!$q) die(mysqli_error($koneksi));

header("Location: dashboard.php?halaman=data_peminjaman");
exit;