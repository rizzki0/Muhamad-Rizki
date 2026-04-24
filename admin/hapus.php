<?php
include '../koneksi.php';

$id   = $_GET['id_transaksi'];
$buku = $_GET['id_buku'];

$data = mysqli_query($koneksi, 
    "DELETE FROM transaksi WHERE id_transaksi='$id'"
);

if($data){
    mysqli_query($koneksi, 
        "UPDATE buku SET status='tersedia' WHERE id_buku='$buku'"
    );

    echo "<script>alert('Buku Sukses Dihapus'); window.location.assign('?halaman=data_peminjaman');</script>";
}
?>