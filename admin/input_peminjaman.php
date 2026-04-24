<?php
include '../koneksi.php';

$anggota = mysqli_query($koneksi, "SELECT * FROM anggota");

// ambil buku yang masih ada stok
$buku = mysqli_query($koneksi, "SELECT * FROM buku WHERE stok_tersedia > 0");
?>

<div class="container mt-4">
<form method="post" class="mt-3">

    <select name="id_anggota" class="form-control mb-2" required>
        <option value="">-- Pilih Anggota --</option>
        <?php while($data = mysqli_fetch_assoc($anggota)){ ?>
            <option value="<?= $data['id_anggota']; ?>">
                <?= $data['nama_anggota']; ?>
            </option>
        <?php } ?>
    </select>

    <select name="id_buku" class="form-control mb-2" required>
        <option value="">-- Pilih Buku --</option>
        <?php while($data = mysqli_fetch_assoc($buku)){ ?>
            <option value="<?= $data['id_buku']; ?>">
                <?= $data['judul_buku']; ?> (Stok: <?= $data['stok_tersedia']; ?>)
            </option>
        <?php } ?>
    </select>

    <input name="tgl_pinjam" type="datetime-local" class="form-control mb-2" required>

    <button name="tombol" type="submit" class="btn btn-primary">SIMPAN</button>
</form>
</div>

<?php
if(isset($_POST['tombol'])){

    // 🔥 PAKSA INTEGER BIAR AMAN
    $id_anggota = (int) $_POST['id_anggota'];
    $id_buku    = (int) $_POST['id_buku'];
    $tgl_pinjam = $_POST['tgl_pinjam'];

    // =========================
    // CEK STOK
    // =========================
    $cek = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT stok_tersedia FROM buku WHERE id_buku='$id_buku'
    "));

    if(!$cek){
        die("❌ Buku tidak ditemukan! ID: ".$id_buku);
    }

    if($cek['stok_tersedia'] <= 0){
        echo "<script>alert('Stok buku habis!');history.back();</script>";
        exit;
    }

    // =========================
    // TRANSAKSI (AMAN)
    // =========================
    mysqli_begin_transaction($koneksi);

    try {

        // ✅ SIMPAN TRANSAKSI
        $insert = mysqli_query($koneksi, "
            INSERT INTO transaksi(id_anggota,id_buku,tgl_pinjam,status_transaksi) 
            VALUES('$id_anggota','$id_buku','$tgl_pinjam','Peminjaman')
        ");

        if(!$insert){
            throw new Exception("Insert gagal: " . mysqli_error($koneksi));
        }

        // ✅ KURANGI STOK (FIX UTAMA)
        $update = mysqli_query($koneksi, "
            UPDATE buku 
            SET stok_tersedia = stok_tersedia - 1 
            WHERE id_buku='$id_buku' AND stok_tersedia > 0
        ");

        // 🔥 VALIDASI WAJIB (INI YANG SEBELUMNYA KURANG)
        if(mysqli_affected_rows($koneksi) == 0){
            throw new Exception("❌ Stok tidak berkurang! ID tidak cocok / stok sudah habis");
        }

        // ✅ COMMIT
        mysqli_commit($koneksi);

        echo "<script>
            alert('Peminjaman berhasil & stok berkurang');
            window.location='?halaman=data_peminjaman';
        </script>";

    } catch (Exception $e) {

        // ❌ ROLLBACK
        mysqli_rollback($koneksi);

        die("ERROR: " . $e->getMessage());
    }
}
?>