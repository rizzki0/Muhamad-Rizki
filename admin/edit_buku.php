<?php
include '../koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$query_buku = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id'");
$data_buku = mysqli_fetch_array($query_buku);

if (!$data_buku) {
    die("Data tidak ditemukan");
}
?>

<h4>📚 Edit Data Buku</h4>

<form method="post" class="mt-3">
    <input value="<?= $data_buku['judul_buku'] ?>" name="judul_buku" type="text" class="form-control mb-2" required>
    <input value="<?= $data_buku['pengarang'] ?>" name="pengarang" type="text" class="form-control mb-2" required>
    <input value="<?= $data_buku['penerbit'] ?>" name="penerbit" type="text" class="form-control mb-2" required>
    <input value="<?= $data_buku['tahun_terbit'] ?>" name="tahun_terbit" type="number" class="form-control mb-2" required>

    <!-- ✅ TAMBAH STOK -->
    <input value="<?= $data_buku['stok'] ?>" name="stok" type="number" class="form-control mb-2" placeholder="Stok Buku" required>

    <button name="tombol" type="submit" class="btn btn-primary">💾 SIMPAN</button>
</form>

<?php
if (isset($_POST['tombol'])) {

    $judul_buku   = $_POST['judul_buku'];
    $pengarang    = $_POST['pengarang'];
    $penerbit     = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $stok_baru    = $_POST['stok'];

    // stok lama dari database
    $stok_lama = $data_buku['stok'];

    // hitung selisih
    $selisih = $stok_baru - $stok_lama;

    // update data
    $query = "UPDATE buku SET 
                judul_buku='$judul_buku',
                pengarang='$pengarang',
                penerbit='$penerbit',
                tahun_terbit='$tahun_terbit',
                stok='$stok_baru',
                stok_tersedia = stok_tersedia + $selisih
              WHERE id_buku='$id'";

    $data = mysqli_query($koneksi, $query);

    if ($data) {
        echo "<script>
            alert('😊 data tersimpan');
            window.location='dashboard.php?halaman=data_buku';
        </script>";
    } else {
        echo "<script>
            alert('😢 data gagal tersimpan');
        </script>";
    }
}
?>