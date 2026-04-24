<?php
require_once '../koneksi.php';

$id = $_GET['id'];

// set stok dan stok_tersedia jadi 0
mysqli_query($koneksi, "UPDATE buku SET stok = 0, stok_tersedia = 0 WHERE id_buku = '$id'");

header("location:?halaman=data_buku");
?>