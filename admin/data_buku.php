<?php
require_once '../koneksi.php';
?>

<div class="content-box">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            <i class="fa fa-book"></i> Data Buku
        </h4>

        <a href="?halaman=input_buku" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Tambah Buku
        </a>
    </div>

    <hr>

    <table id="tabelku" class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th width="50">No</th>
                <th>Judul</th>
                <th>Penerbit</th>
                <th width="80">Stok</th>
                <th width="100">Tersedia</th>
                <th width="120">Status</th>
                <th width="170">Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $no = 1;

        $query = mysqli_query($koneksi, "SELECT * FROM buku");

        if (!$query) {
            die("Query error: " . mysqli_error($koneksi));
        }

        while ($row = mysqli_fetch_assoc($query)) {
        ?>

        <tr>
            <td><?= $no++ ?></td>

            <td><?= $row['judul_buku'] ?></td>
            <td><?= $row['penerbit'] ?></td>

            <td><?= $row['stok']; ?></td>
            <td><?= $row['stok_tersedia']; ?></td>

            <td>
                <?php if ($row['stok_tersedia'] > 0) { ?>
                    <span class="badge bg-success">Tersedia</span>
                <?php } else { ?>
                    <span class="badge bg-danger">Habis</span>
                <?php } ?>
            </td>

            <td>
                <a href="?halaman=edit_buku&id=<?= $row['id_buku'] ?>" 
                   class="btn btn-warning btn-sm">
                   <i class="fa fa-edit"></i>
                </a>

                <a href="?halaman=hapus_buku&id=<?= $row['id_buku'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus buku ini?')">
                   <i class="fa fa-trash"></i>
                </a>

                <a href="?halaman=tambah_stok&id=<?= $row['id_buku'] ?>" 
                   class="btn btn-success btn-sm">
                   +1
                </a>

                <!-- TAMBAHAN: KOSONGKAN STOK -->
                <a href="?halaman=reset_stok&id=<?= $row['id_buku'] ?>" 
                   class="btn btn-secondary btn-sm"
                   onclick="return confirm('Yakin ingin mengosongkan stok buku ini?')">
                   0
                </a>
            </td>
        </tr>

        <?php } ?>

        </tbody>
    </table>

</div>

<style>
.table {
    border-radius: 10px;
    overflow: hidden;
}

.dataTables_filter {
    text-align: right;
    margin-bottom: 10px;
}

.dataTables_filter input {
    border-radius: 20px;
    border: 1px solid #ddd;
    padding: 6px 12px;
    outline: none;
}

.dataTables_length select {
    border-radius: 10px;
    padding: 5px;
}

.dark-mode .table {
    color: white;
}

.dark-mode .dataTables_filter input {
    background: #1e293b;
    color: white;
    border: 1px solid #475569;
}
</style>