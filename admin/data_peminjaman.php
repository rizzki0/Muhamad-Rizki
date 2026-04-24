<?php
include '../koneksi.php';
?>

<style>
/* ===== PEMBATAS TAMPILAN ===== */
.container-custom {
    max-width: 1200px;
    margin: auto;
}

.card-box {
    background: #fff;
    padding: 15px;
    margin-top: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.table-wrapper {
    max-height: 300px;
    overflow-y: auto;
}

.table {
    margin-bottom: 0;
}

.table tbody tr:hover {
    background-color: #f5f5f5;
}

h5 {
    margin-bottom: 10px;
}
</style>

<div class="container-custom">

<h4>📖 Data Peminjaman</h4>

<!-- 🔥 TOMBOL EXPORT -->
<a href="export_laporan.php?range=minggu" class="btn btn-primary btn-sm">
    📅 Export 1 Minggu
</a>

<a href="export_laporan.php?range=bulan" class="btn btn-success btn-sm">
    📅 Export 1 Bulan
</a>

<hr>

<!-- ===================== DIPINJAM ===================== -->
<div class="card-box">
<h5>📚 Sedang Dipinjam</h5>
<div class="table-wrapper">
<table class="table table-bordered mt-3">
<tr>
    <td>No</td>
    <td>NIS</td>
    <td>Nama</td>
    <td>Buku</td>
    <td>Tanggal</td>
    <td>Status</td>
    <td>Kelola</td>
</tr>

<?php
$no = 1;
$q = mysqli_query($koneksi, "
    SELECT t.*, b.judul_buku, a.nis, a.nama_anggota
    FROM transaksi t
    LEFT JOIN buku b ON b.id_buku = t.id_buku
    LEFT JOIN anggota a ON a.id_anggota = t.id_anggota
    WHERE LOWER(t.status_transaksi)='peminjaman'
    ORDER BY t.id_transaksi DESC
");

while($d = mysqli_fetch_assoc($q)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nis'] ?? '-' ?></td>
    <td><?= $d['nama_anggota'] ?? '-' ?></td>
    <td><?= $d['judul_buku'] ?? 'Buku tidak ditemukan' ?></td>
    <td><?= $d['tgl_pinjam'] ?></td>
    <td><span class="badge bg-primary">Dipinjam</span></td>
    <td>
        <a onclick="return confirm('Ajukan pengembalian?')"
           href="dashboard.php?halaman=proses_pengembalian&id_transaksi=<?= $d['id_transaksi']; ?>"
           class="btn btn-warning btn-sm">
           Ajukan Kembali
        </a>
    </td>
</tr>
<?php } ?>
</table>
</div>
</div>

<!-- ===================== MENUNGGU ===================== -->
<div class="card-box">
<h5 class="mt-2">📦 Menunggu Konfirmasi</h5>
<div class="table-wrapper">
<table class="table table-bordered mt-3">
<tr>
    <td>No</td>
    <td>NIS</td>
    <td>Nama</td>
    <td>Buku</td>
    <td>Tgl Pinjam</td>
    <td>Status</td>
    <td>Kelola</td>
</tr>

<?php
$no = 1;
$q = mysqli_query($koneksi, "
    SELECT t.*, b.judul_buku, a.nis, a.nama_anggota
    FROM transaksi t
    LEFT JOIN buku b ON b.id_buku = t.id_buku
    LEFT JOIN anggota a ON a.id_anggota = t.id_anggota
    WHERE LOWER(t.status_konfirmasi)='pending'
    ORDER BY t.id_transaksi DESC
");

while($d = mysqli_fetch_assoc($q)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nis'] ?? '-' ?></td>
    <td><?= $d['nama_anggota'] ?? '-' ?></td>
    <td><?= $d['judul_buku'] ?? 'Buku tidak ditemukan' ?></td>
    <td><?= $d['tgl_pinjam'] ?></td>
    <td><span class="badge bg-warning text-dark">Menunggu</span></td>
    <td>
        <a onclick="return confirm('Konfirmasi pengembalian?')"
           href="dashboard.php?halaman=konfirmasi_kembali&id=<?= $d['id_transaksi']; ?>"
           class="btn btn-success btn-sm">
           ✔ Konfirmasi
        </a>
    </td>
</tr>
<?php } ?>
</table>
</div>
</div>

<!-- ===================== SELESAI ===================== -->
<div class="card-box">
<h5 class="mt-2">✅ Selesai</h5>
<div class="table-wrapper">
<table class="table table-bordered mt-3">
<tr>
    <td>No</td>
    <td>NIS</td>
    <td>Nama</td>
    <td>Buku</td>
    <td>Tgl Pinjam</td>
    <td>Tgl Kembali</td>
    <td>Status</td>
</tr>

<?php
$no = 1;
$q = mysqli_query($koneksi, "
    SELECT t.*, b.judul_buku, a.nis, a.nama_anggota
    FROM transaksi t
    LEFT JOIN buku b ON b.id_buku = t.id_buku
    LEFT JOIN anggota a ON a.id_anggota = t.id_anggota
    WHERE LOWER(t.status_konfirmasi)='selesai'
    ORDER BY t.id_transaksi DESC
");

while($d = mysqli_fetch_assoc($q)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nis'] ?? '-' ?></td>
    <td><?= $d['nama_anggota'] ?? '-' ?></td>
    <td><?= $d['judul_buku'] ?? 'Buku tidak ditemukan' ?></td>
    <td><?= $d['tgl_pinjam'] ?></td>
    <td><?= $d['tgl_kembali'] ?? '-' ?></td>
    <td><span class="badge bg-success">Selesai</span></td>
</tr>
<?php } ?>
</table>
</div>
</div>

</div>