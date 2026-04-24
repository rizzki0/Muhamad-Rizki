<?php
include '../koneksi.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) die("ID tidak valid");

// ambil id_buku
$cek = mysqli_query($koneksi, "SELECT id_buku FROM transaksi WHERE id_transaksi='$id'");
if(mysqli_num_rows($cek)==0) die("Data tidak ditemukan");
$d = mysqli_fetch_assoc($cek);

// update jadi selesai
$u = mysqli_query($koneksi, "
    UPDATE transaksi 
    SET status_transaksi='selesai',
        status_konfirmasi='selesai',
        tgl_kembali = NOW()
    WHERE id_transaksi='$id'
");
if(!$u) die(mysqli_error($koneksi));

// kembalikan stok
$s = mysqli_query($koneksi, "
    UPDATE buku SET stok_tersedia = stok_tersedia + 1
    WHERE id_buku='{$d['id_buku']}'
");
if(!$s) die(mysqli_error($koneksi));

header("Location: dashboard.php?halaman=data_peminjaman");
exit;