<h4>Tambah Data Anggota</h4>

<form method="post" action="" enctype="multipart/form-data" class="mt-3">
    <input name="nis" type="text" class="form-control mb-2" placeholder="NIS" required>
    <input name="nama_anggota" type="text" class="form-control mb-2" placeholder="Nama Anggota" required>
    <input name="username" type="text" class="form-control mb-2" placeholder="Username" required>
    <input name="password" type="text" class="form-control mb-2" placeholder="Password" required>
    <input name="kelas" type="text" class="form-control mb-2" placeholder="Kelas" required>

    <!-- FOTO -->
    <div class="mb-2">
        <label>Foto</label>
        <input type="file" name="foto" class="form-control">
    </div>

    <button name="tombol" type="submit" class="btn btn-primary">SIMPAN</button>
</form>

<?php
if(isset($_POST['tombol'])){
    $nis            = $_POST['nis'];
    $nama_anggota   = $_POST['nama_anggota'];
    $username       = $_POST['username'];
    $pass           = $_POST['password'];
    $kelas          = $_POST['kelas'];

    include '../koneksi.php';

    // ========================
    // UPLOAD FOTO
    // ========================
    $fotoName = $_FILES['foto']['name'];
    $tmp      = $_FILES['foto']['tmp_name'];

    // bikin nama unik
    $namaBaru = time() . "_" . $fotoName;

    $folder   = "../upload/";
    $path     = $folder . $namaBaru;

    // cek apakah user upload file
    if(!empty($fotoName)){
        move_uploaded_file($tmp, $path);
    } else {
        $namaBaru = NULL;
    }

    // ========================
    // SIMPAN DATABASE
    // ========================
    $query = "INSERT INTO anggota(nis,nama_anggota,username,password,kelas,foto) 
              VALUES('$nis','$nama_anggota','$username','$pass','$kelas','$namaBaru')";
    
    $data = mysqli_query($koneksi, $query);

    if($data){
        echo "<script>alert('Data tersimpan'); window.location.assign('?halaman=data_anggota');</script>";
    } else {
        echo "<script>alert('Data gagal tersimpan'); window.location.assign('?halaman=input_anggota');</script>";
    }
}
?>