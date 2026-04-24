<?php
if(isset($_POST['tombol'])){
    include 'koneksi.php';

    $nis          = $_POST['nis'];
    $nama_anggota = $_POST['nama_anggota'];
    $username     = $_POST['username'];
    $password     = $_POST['password'];
    $kelas        = $_POST['kelas'];

    // 🔥 ambil data foto
    $foto   = $_FILES['foto']['name'];
    $tmp    = $_FILES['foto']['tmp_name'];
    $ukuran = $_FILES['foto']['size'];

    // 🔥 validasi ekstensi
    $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png'];

    if(!in_array($ext, $allowed)){
        echo "<script>alert('Format foto harus JPG/JPEG/PNG');</script>";
    } elseif($ukuran > 2000000){
        echo "<script>alert('Ukuran foto maksimal 2MB');</script>";
    } else {

        // 🔥 nama file unik
        $nama_foto = time() . '_' . $foto;

        // 🔥 folder upload (SESUAIKAN DENGAN PUNYA KAMU)
        $folder = __DIR__ . "/upload/";

        // 🔥 cek folder (biar aman)
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        if(move_uploaded_file($tmp, $folder . $nama_foto)){

            $query = "INSERT INTO anggota(nis,nama_anggota,username,password,kelas,foto) 
                      VALUES('$nis','$nama_anggota','$username','$password','$kelas','$nama_foto')";
            
            $data = mysqli_query($koneksi, $query);

            if($data){
                session_start();
                $_SESSION['id_anggota']   = mysqli_insert_id($koneksi);
                $_SESSION['username']     = $username;
                $_SESSION['nama_anggota'] = $nama_anggota;

                header("Location: http://localhost/perpustakaan/anggota/dashboard.php");
                exit;
            } else {
                echo "<script>alert('Pendaftaran Gagal');</script>";
            }

        } else {
            echo "<script>alert('Upload foto gagal');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pendaftaran Anggota</title>

<link href="css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    overflow: hidden;
}

.bg-sky {
    position: fixed;
    width: 100%;
    height: 100%;
    background: linear-gradient(to top, #a1c4fd, #c2e9fb);
    overflow: hidden;
    z-index: -1;
}

.cloud {
    position: absolute;
    background: rgba(255,255,255,0.85);
    border-radius: 50%;
    filter: blur(25px);
    opacity: 0.7;
}

.cloud.small { width: 120px; height: 60px; }
.cloud.medium { width: 200px; height: 100px; }
.cloud.large { width: 300px; height: 150px; }

@keyframes cloudMove {
    0% { transform: translateX(-300px); }
    100% { transform: translateX(120vw); }
}

.form-box {
    width: 350px;
    padding: 30px;
    border-radius: 20px;
    background: rgba(255,255,255,0.25);
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
}

.form-control {
    border-radius: 10px;
    border: none;
    padding: 10px;
}

.btn-daftar {
    background: linear-gradient(135deg, #00c9a7, #00b894);
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: bold;
}

.btn-daftar:hover {
    background: linear-gradient(135deg, #00b894, #00997a);
}

a {
    color: #0f172a;
    font-size: 14px;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
</style>

</head>

<body>

<div class="bg-sky" id="sky"></div>

<div class="vh-100 d-flex justify-content-center align-items-center">

<form method="post" action="" class="form-box text-center" enctype="multipart/form-data">

    <h4>Pendaftaran Anggota</h4>
    <p>Aplikasi Perpustakaan Digital</p>

    <input name="nis" type="number" class="form-control mb-2" placeholder="NIS" required>
    <input name="nama_anggota" type="text" class="form-control mb-2" placeholder="Nama Anggota" required>
    <input name="username" type="text" class="form-control mb-2" placeholder="Username" required>
    <input name="password" type="password" class="form-control mb-2" placeholder="Password" required>
    <input name="kelas" type="text" class="form-control mb-2" placeholder="Kelas" required>

    <!-- 🔥 INPUT FOTO -->
    <input type="file" name="foto" class="form-control mb-3" accept="image/*" required>

    <button type="submit" name="tombol" class="btn btn-daftar w-100 mb-2">Daftar</button>

    <a href="login-admin.php">Login admin?</a><br>
    <a href="login-anggota.php">Login anggota?</a>

</form>

</div>

<script>
const sky = document.getElementById("sky");

function createCloud(size, top, speed) {
    let cloud = document.createElement("div");
    cloud.className = "cloud " + size;
    cloud.style.top = top + "px";
    cloud.style.animation = `cloudMove ${speed}s linear infinite`;

    sky.appendChild(cloud);
}

createCloud("small", 40, 60);
createCloud("medium", 120, 80);
createCloud("large", 200, 100);
createCloud("medium", 300, 70);
createCloud("small", 400, 90);
createCloud("large", 100, 120);
</script>

</body>
</html>