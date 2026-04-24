<?php
session_start();
include '../koneksi.php';

$id = $_SESSION['id_anggota'];

if (isset($_POST['upload'])) {

    $file = $_FILES['foto'];
    $namaFile = $file['name'];
    $tmp = $file['tmp_name'];

    // ambil ekstensi
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    // validasi ekstensi
    $allowed = ['jpg', 'jpeg', 'png'];

    if (!in_array($ext, $allowed)) {
        echo "<script>alert('Format harus JPG/JPEG/PNG');</script>";
        exit;
    }

    // buat nama baru biar tidak bentrok
    $namaBaru = 'user_' . time() . '.' . $ext;

    // folder upload (SAMAKAN dengan dashboard)
   $folder = "../uploads/";

    // pindahkan file
    move_uploaded_file($tmp, $folder . $namaBaru);

    // simpan ke database
    mysqli_query($koneksi,
        "UPDATE anggota SET foto='$namaBaru' WHERE id_anggota='$id'"
    );

    echo "<script>
        alert('Foto berhasil diupload!');
        location.href='dashboard.php';
    </script>";
}
?>

<h3>Upload Foto Profil</h3>

<form method="POST" enctype="multipart/form-data">

    <input type="file" name="foto" required class="form-control"><br>

    <button type="submit" name="upload" class="btn btn-primary">
        Upload
    </button>

</form>