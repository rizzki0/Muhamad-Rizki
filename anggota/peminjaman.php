<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../koneksi.php';

if (!isset($_SESSION['id_anggota'])) {
    header("Location: ../login-anggota.php");
    exit;
}

$id_anggota = $_SESSION['id_anggota'];
date_default_timezone_set("Asia/Jakarta");

// ======================
// SEARCH
// ======================
$keyword = isset($_GET['keyword']) 
    ? mysqli_real_escape_string($koneksi, $_GET['keyword']) 
    : '';


// =====================================================
// PROSES PINJAM
// =====================================================
if (isset($_GET['id'])) {

    $id_buku = (int) $_GET['id'];

    $cek = mysqli_query($koneksi,
        "SELECT * FROM buku 
         WHERE id_buku=$id_buku AND stok_tersedia > 0"
    );

    if (mysqli_num_rows($cek) == 0) {
        echo "<script>
            alert('Buku tidak tersedia');
            location.href='?halaman=peminjaman';
        </script>";
        exit;
    }

    $cekPinjam = mysqli_query($koneksi,
        "SELECT COUNT(*) as total 
         FROM transaksi 
         WHERE id_anggota=$id_anggota 
         AND status_transaksi='peminjaman'"
    );

    $total = mysqli_fetch_assoc($cekPinjam)['total'];

    if ($total >= 3) {
        echo "<script>
            alert('Maksimal peminjaman 3 buku');
            location.href='?halaman=peminjaman';
        </script>";
        exit;
    }

    $tgl_pinjam = date('Y-m-d H:i:s');
    $tgl_kembali = date('Y-m-d H:i:s', strtotime('+7 days'));

    mysqli_query($koneksi,
        "INSERT INTO transaksi
        (id_anggota, id_buku, tgl_pinjam, tgl_kembali, status_transaksi)
        VALUES
        ('$id_anggota', '$id_buku', '$tgl_pinjam', '$tgl_kembali', 'peminjaman')"
    );

    mysqli_query($koneksi,
        "UPDATE buku 
         SET stok = stok - 1,
             stok_tersedia = stok_tersedia - 1,
             status = IF(stok_tersedia - 1 <= 0, 'tidak', 'tersedia')
         WHERE id_buku = '$id_buku'"
    );

    echo "<script>
        alert('Buku berhasil dipinjam');
        location.href='?halaman=peminjaman';
    </script>";
    exit;
}
?>

<!-- STYLE -->
<style>
.komiku-grid{
    display:grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap:12px;
    align-items: stretch;
}

.book-card{
    background:#fff;
    border-radius:12px;
    padding:10px;
    box-shadow:0 3px 10px rgba(0,0,0,0.08);
    display:flex;
    flex-direction:column;
    height:100%;
    transition: all 0.25s ease;
}

.book-card:hover{
    transform: translateY(-6px);
    box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

.book-img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:10px;
    margin-bottom:8px;
    transition: transform 0.3s ease;
}

.book-card:hover .book-img{
    transform: scale(1.05);
}

.book-card h6{
    font-size:14px;
    margin:5px 0;
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
    overflow:hidden;
}

.book-card .btn,
.book-card button{
    margin-top:auto;
    width:100%;
}
</style>

<!-- TITLE -->
<h3>📚 Peminjaman Buku</h3>
<hr>

<!-- ===================== -->
<!-- 🔍 SEARCH BAR -->
<!-- ===================== -->
<form method="GET" class="mb-3">
    <input type="hidden" name="halaman" value="peminjaman">

    <div style="display:flex; gap:10px;">
        <input type="text" name="keyword" class="form-control"
               placeholder="Cari judul / penerbit..."
               value="<?= $keyword ?>">

        <button type="submit" class="btn btn-primary">Cari</button>
    </div>
</form>

<?php if (!empty($keyword)) { ?>
    <p>Hasil pencarian: <b><?= $keyword ?></b></p>
<?php } ?>

<!-- ===================== -->
<!-- GRID BUKU -->
<!-- ===================== -->

<div class="komiku-grid">

<?php
if (!empty($keyword)) {
    $buku = mysqli_query($koneksi, "
        SELECT * FROM buku 
        WHERE 
            judul_buku LIKE '%$keyword%' OR
            penerbit LIKE '%$keyword%'
    ");
} else {
    $buku = mysqli_query($koneksi, "SELECT * FROM buku");
}

if (mysqli_num_rows($buku) == 0) {
    echo "<p style='color:red;'>Buku tidak ditemukan 😢</p>";
}

while ($row = mysqli_fetch_assoc($buku)) {
?>

<div class="book-card">

    <img class="book-img"
         src="../img/buku/<?= $row['gambar'] ? $row['gambar'] : 'default-book.jpg' ?>">

    <h6><?= $row['judul_buku'] ?></h6>
    <small><?= $row['penerbit'] ?></small>

    <small class="<?= $row['stok_tersedia'] < 3 ? 'text-danger' : 'text-success' ?>">
        Stok: <?= $row['stok_tersedia']; ?>
    </small>

    <?php if ($row['stok_tersedia'] > 0) { ?>
        <a href="?halaman=peminjaman&id=<?= $row['id_buku'] ?>"
           class="btn btn-primary btn-sm mt-2">
           Pinjam
        </a>
    <?php } else { ?>
        <button class="btn btn-secondary btn-sm mt-2" disabled>
            Habis
        </button>
    <?php } ?>

</div>

<?php } ?>

</div>

<hr>

<!-- ===================== -->
<!-- STATUS PEMINJAMAN -->
<!-- ===================== -->

<h4>📌 Status Peminjaman Saya</h4>

<table class="table table-bordered">
<tr class="table-dark">
    <th>No</th>
    <th>Judul Buku</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
    <th>Status</th>
</tr>

<?php
$no = 1;

$data = mysqli_query($koneksi,
"SELECT b.judul_buku, t.tgl_pinjam, t.tgl_kembali, t.status_transaksi
 FROM transaksi t
 JOIN buku b ON b.id_buku = t.id_buku
 WHERE t.id_anggota=$id_anggota
 ORDER BY t.id_transaksi DESC"
);

while ($row = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['judul_buku'] ?></td>
    <td><?= $row['tgl_pinjam'] ?></td>
    <td><?= $row['tgl_kembali'] ?></td>
    <td><?= ucfirst($row['status_transaksi']) ?></td>
</tr>
<?php } ?>

</table>