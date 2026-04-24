<?php
require_once __DIR__ . '/../koneksi.php';
?>

<h4>📚 Tambah Data Buku</h4>
<hr>

<form method="post">

    <input name="judul_buku" class="form-control mb-2" placeholder="Judul Buku" required>

    <input name="pengarang" class="form-control mb-2" placeholder="Pengarang" required>

    <input name="penerbit" class="form-control mb-2" placeholder="Penerbit" required>

    <input name="tahun_terbit" type="number" class="form-control mb-2" placeholder="Tahun Terbit" required>

    <button name="simpan" class="btn btn-primary">💾 SIMPAN</button>

</form>

<?php
if (isset($_POST['simpan'])) {

    $judul_buku   = $_POST['judul_buku'];
    $pengarang    = $_POST['pengarang'];
    $penerbit     = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $status       = 'tersedia';

    $query = mysqli_query($koneksi,
        "INSERT INTO buku (judul_buku, pengarang, penerbit, tahun_terbit, status)
         VALUES ('$judul_buku','$pengarang','$penerbit','$tahun_terbit','$status')"
    );

    if ($query) {
        echo "<script>
            alert('Berhasil disimpan');
            window.location='dashboard.php?halaman=data_buku';
        </script>";
    } else {
        echo mysqli_error($koneksi);
    }
}
?>