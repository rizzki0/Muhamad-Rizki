<?php
include "../koneksi.php";

$data = mysqli_query($koneksi, "SELECT * FROM anggota");
?>

<div class="content-box">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="fa fa-users"></i> Data Anggota</h4>

        <a href="?halaman=input_anggota" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Tambah Data
        </a>
    </div>

    <!-- SEARCH -->
    <input type="text" id="searchInput" 
           class="form-control mb-4 w-25" 
           placeholder="🔍 Cari anggota...">

    <div class="row g-4" id="containerAnggota">

    <?php while($row = mysqli_fetch_assoc($data)) { ?>

        <div class="col-md-6 anggota-item">
            <div class="card-anggota d-flex">

                <!-- FOTO -->
                <div class="foto">
                    <?php if (!empty($row['foto'])) { ?>
                        <img src="../upload/<?= $row['foto']; ?>" alt="">
                    <?php } else { ?>
                        <img src="https://via.placeholder.com/120" alt="">
                    <?php } ?>
                </div>

                <!-- DATA -->
                <div class="info ms-3">
                    <p><strong>Nama</strong> : <?= $row['nama_anggota']; ?></p>
                    <p><strong>NIS</strong> : <?= $row['nis']; ?></p>
                    <p><strong>Username</strong> : <?= $row['username']; ?></p>
                    <p><strong>Kelas</strong> : <?= $row['kelas']; ?></p>

                    <div class="mt-2">
                        <a href="?halaman=edit_anggota&id=<?= $row['id_anggota']; ?>" 
                           class="btn btn-warning btn-sm">
                           <i class="fa fa-edit"></i>
                        </a>

                       <a href="hapus_anggota.php?id=<?= $row['id_anggota']; ?>" 
                          class="btn btn-danger btn-sm"
                          onclick="return confirm('Yakin hapus data ini?')">
                          <i class="fa fa-trash"></i>
                       </a>
                    </div>
                </div>

            </div>
        </div>

    <?php } ?>

    </div>

</div>

<style>
.card-anggota {
    background: #f8fafc;
    border-radius: 15px;
    padding: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.card-anggota:hover {
    transform: translateY(-5px);
}

.foto img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 10px;
    background: #ddd;
}

.info p {
    margin: 5px 0;
    font-size: 14px;
}

/* SEARCH */
#searchInput {
    border-radius: 20px;
    padding: 8px 12px;
}

/* DARK MODE */
.dark-mode .card-anggota {
    background: #1e293b;
    color: white;
}
</style>

<script>
// SEARCH LIVE
document.getElementById("searchInput").addEventListener("keyup", function() {
    let keyword = this.value.toLowerCase();
    let items = document.querySelectorAll(".anggota-item");

    items.forEach(item => {
        let text = item.innerText.toLowerCase();
        item.style.display = text.includes(keyword) ? "" : "none";
    });
});
</script>