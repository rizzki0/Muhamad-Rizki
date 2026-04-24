<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../koneksi.php';

$id = (int) $_SESSION['id_anggota'];
?>

<h4>📚 History Peminjaman</h4>

<table class="table table-bordered mt-3">
<tr class="table-dark">
    <th>No</th>
    <th>Judul</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
</tr>

<?php
$no = 1;

$query = "SELECT * FROM transaksi 
JOIN buku ON buku.id_buku = transaksi.id_buku
WHERE transaksi.id_anggota = $id
ORDER BY transaksi.id_transaksi DESC";

$data = mysqli_query($koneksi, $query);

if (mysqli_num_rows($data) > 0) {
    while ($row = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['judul_buku'] ?></td>
    <td><?= $row['tgl_pinjam'] ?></td>
    <td><?= $row['tgl_kembali'] ?></td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='4' class='text-center'>Tidak ada data</td></tr>";
}
?>
</table>