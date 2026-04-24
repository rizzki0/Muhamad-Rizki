<?php
include '../koneksi.php';

// MATIKAN ERROR AGAR TIDAK MASUK KE FILE CSV
ini_set('display_errors', 0);

// TAMBAHAN: BOM agar Excel membaca UTF-8 dengan benar
echo "\xEF\xBB\xBF";

// HEADER DOWNLOAD
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=laporan_peminjaman.csv");

// BUKA OUTPUT
$output = fopen("php://output", "w");

// HEADER KOLOM (pakai delimiter ;)
fputcsv($output, array(
    "ID Transaksi",
    "NIS",
    "Nama Anggota",
    "Judul Buku",
    "Tanggal Pinjam",
    "Tanggal Kembali",
    "Status"
), ';');

// QUERY DATA (SUDAH FIX)
$query = mysqli_query($koneksi, "
    SELECT 
        t.id_transaksi,
        a.nis,
        a.nama_anggota,
        b.judul_buku,
        t.tgl_pinjam,
        t.tgl_kembali,
        t.status_transaksi
    FROM transaksi t
    JOIN anggota a ON t.id_anggota = a.id_anggota
    JOIN buku b ON t.id_buku = b.id_buku
    ORDER BY t.id_transaksi DESC
");

// LOOP DATA
while ($row = mysqli_fetch_assoc($query)) {
    fputcsv($output, array(
        $row['id_transaksi'],
        $row['nis'],
        $row['nama_anggota'],
        $row['judul_buku'],
        $row['tgl_pinjam'],
        $row['tgl_kembali'],
        $row['status_transaksi']
    ), ';'); // WAJIB pakai ;
}

// TUTUP
fclose($output);
exit;
?>