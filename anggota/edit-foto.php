<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_anggota'])) {
    header("Location: ../login-anggota.php");
    exit;
}

$id = (int) $_SESSION['id_anggota'];

$query = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota=$id");
$user = mysqli_fetch_assoc($query);

if (isset($_POST['upload'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);

    // VALIDASI USERNAME
    $cek = mysqli_query($koneksi,
        "SELECT * FROM anggota WHERE username='$username' AND id_anggota != $id"
    );

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {

        $updatePassword = "";

        // PASSWORD
        if (!empty($_POST['password_lama'])) {

            if ($_POST['password_lama'] != $user['password']) {
                echo "<script>alert('Password lama salah!');</script>";
                exit;
            }

            if ($_POST['password_baru'] != $_POST['konfirmasi']) {
                echo "<script>alert('Konfirmasi tidak cocok!');</script>";
                exit;
            }

            $updatePassword = ", password='" . $_POST['password_baru'] . "'";
        }

        // =====================
        // CROPPED IMAGE
        // =====================
        $namaBaru = "";

        if (!empty($_POST['foto_crop'])) {

            $data = $_POST['foto_crop'];

            if (strpos($data, 'data:image') !== 0) {
                die("Format gambar tidak valid");
            }

            $folder = "../upload/";
            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            $namaBaru = time() . ".png";

            $data = explode(',', $data);
            $image = base64_decode($data[1]);

            file_put_contents($folder . $namaBaru, $image);

            $_SESSION['foto'] = $namaBaru;
        }

        if ($namaBaru != "") {
            $sql = "UPDATE anggota SET 
                    username='$username',
                    foto='$namaBaru'
                    $updatePassword
                    WHERE id_anggota=$id";
        } else {
            $sql = "UPDATE anggota SET 
                    username='$username'
                    $updatePassword
                    WHERE id_anggota=$id";
        }

        mysqli_query($koneksi, $sql);

        echo "<script>alert('Profil berhasil diperbarui');window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profil</title>

<link href="../css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg, #74b9ff, #a29bfe);
}

.profile-card{
    width: 400px;
    margin: 80px auto;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    overflow: hidden;
    text-align: center;
}

.header-bg{
    height: 120px;
    background: linear-gradient(135deg, #0984e3, #6c5ce7);
}

.profile-img{
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid white;
    margin-top: -60px;
}

.content{
    padding: 20px;
}

#crop-container{
    width: 100%;
    max-height: 300px;
    margin-top: 15px;
    overflow: hidden;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="profile-card">

    <div class="header-bg"></div>

    <img src="../upload/<?= $user['foto'] ?? 'default.png' ?>" class="profile-img">

    <div class="content">

        <h5><?= $user['username'] ?></h5>

        <form method="post">

            <input type="text" name="username" value="<?= $user['username'] ?>" class="form-control mb-3" required>

            <input type="file" id="fotoInput" class="form-control mb-3">

            <input type="hidden" name="foto_crop" id="foto_crop">

            <!-- CROPPER BOX -->
            <div id="crop-container" style="display:none;">
                <img id="preview" style="max-width:100%;">
            </div>

            <hr>

            <h6 class="text-start">Ganti Password</h6>

            <input type="password" name="password_lama" class="form-control mb-2" placeholder="Password Lama">
            <input type="password" name="password_baru" class="form-control mb-2" placeholder="Password Baru">
            <input type="password" name="konfirmasi" class="form-control mb-3" placeholder="Konfirmasi Password">

            <button name="upload" class="btn btn-primary w-100">Simpan Perubahan</button>

        </form>

        <br>
        <a href="dashboard.php">⬅ Kembali</a>

    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<script>
let cropper;
const input = document.getElementById('fotoInput');
const preview = document.getElementById('preview');
const cropContainer = document.getElementById('crop-container');
const fotoCrop = document.getElementById('foto_crop');

input.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();

    reader.onload = function(event) {
        cropContainer.style.display = "block";
        preview.src = event.target.result;

        if (cropper) cropper.destroy();

        cropper = new Cropper(preview, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 1,
        });
    };

    reader.readAsDataURL(file);
});

document.querySelector('form').addEventListener('submit', function(e) {
    if (cropper) {
        const canvas = cropper.getCroppedCanvas({
            width: 300,
            height: 300
        });

        fotoCrop.value = canvas.toDataURL('image/png');
    }
});
</script>

</body>
</html>